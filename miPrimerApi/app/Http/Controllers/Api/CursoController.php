<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class CursoController
{
    private $archivoCursos = 'cursos.json';

    private function getDatosIniciales()
    {
        return [
            [
                'id' => 1,
                'nombre' => 'Backend',
                'codigo' => 'BACK101',
                'creditos' => 3,
                'docente' => 'Harold'
            ]
        ];
    }

    private function getCursos()
    {
        if (!Storage::exists($this->archivoCursos)) {
            $this->guardarCursos($this->getDatosIniciales());
            return $this->getDatosIniciales();
        }

        $contenido = Storage::get($this->archivoCursos);
        return json_decode($contenido, true);
    }

    private function guardarCursos($cursos)
    {
        Storage::put($this->archivoCursos, json_encode($cursos, JSON_PRETTY_PRINT));
    }

    // LISTAR
    public function listarCursos()
    {
        return response()->json($this->getCursos(), 200);
    }

    // CREAR
    public function crearCurso(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'codigo' => 'required|string',
            'creditos' => 'required|integer|min:1',
            'docente' => 'required|string'
        ]);

        $cursos = $this->getCursos();

        $nuevo = [
            'id' => count($cursos) > 0 ? max(array_column($cursos, 'id')) + 1 : 1,
            'nombre' => $request->nombre,
            'codigo' => $request->codigo,
            'creditos' => $request->creditos,
            'docente' => $request->docente
        ];

        $cursos[] = $nuevo;
        $this->guardarCursos($cursos);

        return response()->json($nuevo, 201);
    }

    // CONSULTAR POR ID
    public function consultarCurso($id)
    {
        $cursos = $this->getCursos();

        foreach ($cursos as $curso) {
            if ($curso['id'] == $id) {
                return response()->json($curso, 200);
            }
        }

        return response()->json(['message' => 'Curso no encontrado'], 404);
    }

    // ACTUALIZAR
    public function actualizarCurso(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string',
            'codigo' => 'required|string',
            'creditos' => 'required|integer|min:1',
            'docente' => 'required|string'
        ]);

        $cursos = $this->getCursos();

        foreach ($cursos as $index => $curso) {
            if ($curso['id'] == $id) {

                $cursos[$index] = [
                    'id' => (int)$id,
                    'nombre' => $request->nombre,
                    'codigo' => $request->codigo,
                    'creditos' => $request->creditos,
                    'docente' => $request->docente
                ];

                $this->guardarCursos($cursos);

                return response()->json($cursos[$index], 200);
            }
        }

        return response()->json(['message' => 'Curso no encontrado'], 404);
    }

    // ELIMINAR
    public function eliminarCurso($id)
    {
        $cursos = $this->getCursos();

        foreach ($cursos as $index => $curso) {
            if ($curso['id'] == $id) {

                $cursoEliminado = $curso;
                unset($cursos[$index]);
                $cursos = array_values($cursos);

                $this->guardarCursos($cursos);

                return response()->json($cursoEliminado, 200);
            }
        }

        return response()->json(['message' => 'Curso no encontrado'], 404);
    }
}
