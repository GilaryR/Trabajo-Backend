<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramaController
{
    private $archivo = 'programas.json';

    private function datosIniciales()
    {
        return [
            [
                "id"=>1,
                "nombre"=>"Ingenieria Sistemas",
                "codigo"=>"IS01",
                "duracion"=>"10 semestres",
                "director"=>"Lina"
            ]
        ];
    }

    private function getProgramas()
    {
        if(!Storage::exists($this->archivo)){
            Storage::put($this->archivo,
                json_encode($this->datosIniciales(),JSON_PRETTY_PRINT)
            );
            return $this->datosIniciales();
        }

        return json_decode(Storage::get($this->archivo),true);
    }

    private function guardar($programas)
    {
        Storage::put($this->archivo,
            json_encode($programas,JSON_PRETTY_PRINT)
        );
    }

    // LISTAR
    public function listar()
    {
        return response()->json($this->getProgramas());
    }

    // CREAR
    public function crear(Request $request)
    {
        $request->validate([
            "nombre"=>"required",
            "codigo"=>"required",
            "duracion"=>"required",
            "director"=>"required"
        ]);

        $programas=$this->getProgramas();

        $nuevo=[
            "id"=>count($programas)>0
                ? max(array_column($programas,'id'))+1 :1,
            "nombre"=>$request->nombre,
            "codigo"=>$request->codigo,
            "duracion"=>$request->duracion,
            "director"=>$request->director
        ];

        $programas[]=$nuevo;
        $this->guardar($programas);

        return response()->json($nuevo,201);
    }

    // CONSULTAR
    public function consultar($id)
    {
        foreach($this->getProgramas() as $p){
            if($p["id"]==$id){
                return response()->json($p);
            }
        }
        return response()->json(["message"=>"No encontrado"],404);
    }

    // ACTUALIZAR
    public function actualizar(Request $request,$id)
    {
        $programas=$this->getProgramas();

        foreach($programas as $i=>$p){
            if($p["id"]==$id){

                $programas[$i]=[
                    "id"=>$id,
                    "nombre"=>$request->nombre,
                    "codigo"=>$request->codigo,
                    "duracion"=>$request->duracion,
                    "director"=>$request->director
                ];

                $this->guardar($programas);
                return response()->json($programas[$i]);
            }
        }

        return response()->json(["message"=>"No encontrado"],404);
    }

    // ELIMINAR
    public function eliminar($id)
    {
        $programas=$this->getProgramas();

        foreach($programas as $i=>$p){
            if($p["id"]==$id){

                unset($programas[$i]);
                $this->guardar(array_values($programas));

                return response()->json(["message"=>"Eliminado"]);
            }
        }

        return response()->json(["message"=>"No encontrado"],404);
    }
}
