<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class NotaController
{
    private $archivo = 'notas.json';

    private function datosIniciales()
    {
        return [
            [
                "id" => 1,
                "estudiante_id" => 1,
                "curso_id" => 1,
                "nota" => 4.5
            ]
        ];
    }

    private function getNotas()
    {
        if (!Storage::exists($this->archivo)) {
            Storage::put($this->archivo, json_encode($this->datosIniciales(), JSON_PRETTY_PRINT));
            return $this->datosIniciales();
        }
        return json_decode(Storage::get($this->archivo), true);
    }

    private function guardar($notas)
    {
        Storage::put($this->archivo, json_encode($notas, JSON_PRETTY_PRINT));
    }

    // LISTAR
    public function listar()
    {
        return response()->json($this->getNotas());
    }

    // CREAR
    public function crear(Request $request)
    {
        $request->validate([
            "estudiante_id" => "required|integer",
            "curso_id" => "required|integer",
            "nota" => "required|numeric|min:0|max:5"
        ]);

        $notas = $this->getNotas();

        $nuevo = [
            "id" => count($notas) > 0 ? max(array_column($notas, 'id')) + 1 : 1,
            "estudiante_id" => $request->estudiante_id,
            "curso_id" => $request->curso_id,
            "nota" => $request->nota
        ];

        $notas[] = $nuevo;
        $this->guardar($notas);

        return response()->json($nuevo, 201);
    }

    // CONSULTAR POR ID
    public function consultar($id)
    {
        foreach ($this->getNotas() as $n) {
            if ($n["id"] == $id) return response()->json($n);
        }
        return response()->json(["message" => "No encontrado"], 404);
    }

    // ACTUALIZAR
    public function actualizar(Request $request, $id)
    {
        $notas = $this->getNotas();

        foreach ($notas as $i => $n) {
            if ($n["id"] == $id) {
                $notas[$i] = [
                    "id" => (int)$id,
                    "estudiante_id" => $request->estudiante_id,
                    "curso_id" => $request->curso_id,
                    "nota" => $request->nota
                ];
                $this->guardar($notas);
                return response()->json($notas[$i]);
            }
        }
        return response()->json(["message" => "No encontrado"], 404);
    }

    // ELIMINAR
    public function eliminar($id)
    {
        $notas = $this->getNotas();

        foreach ($notas as $i => $n) {
            if ($n["id"] == $id) {
                unset($notas[$i]);
                $this->guardar(array_values($notas));
                return response()->json(["message" => "Eliminado"]);
            }
        }
        return response()->json(["message" => "No encontrado"], 404);
    }
}
