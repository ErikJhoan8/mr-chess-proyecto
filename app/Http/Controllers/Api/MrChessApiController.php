<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aprendizaje;
use App\Models\AsistenciaTarea;
use App\Models\Clase;
use App\Models\Empleado;
use App\Models\Estudiante;
use App\Models\Pago;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Controlador RESTful unificado para los recursos de Mr Chess (/api/v1/*).
 */
class MrChessApiController extends Controller
{
    /**
     * Mapa de recursos: modelo, relaciones y reglas de validación.
     */
    private const RESOURCES = [
        'empleados' => [
            'model' => Empleado::class,
            'with'  => [],
            'rules' => [
                'nombre_completo' => 'required|string|max:150',
                'rol'             => 'required|string|max:100',
                'telefono'        => 'nullable|string|max:30',
            ],
        ],
        'estudiantes' => [
            'model' => Estudiante::class,
            'with'  => [],
            'rules' => [
                'nombre_completo'  => 'required|string|max:150',
                'fecha_nacimiento' => 'nullable|date',
                'usuario_lichess'  => 'nullable|string|max:80',
                'telefono'         => 'nullable|string|max:30',
            ],
        ],
        'clases' => [
            'model' => Clase::class,
            'with'  => ['empleado'],
            'rules' => [
                'numero_clase' => 'required|integer|min:1',
                'fecha_clase'  => 'required|date',
                'hora_inicio'  => 'required|string',
                'hora_fin'     => 'required|string',
                'tema_clase'   => 'required|string|max:200',
                'reposicion'   => 'boolean',
                'id_empleado'  => 'required|integer|exists:empleado,id_empleado',
            ],
        ],
        'aprendizajes' => [
            'model' => Aprendizaje::class,
            'with'  => ['estudiante', 'empleado'],
            'rules' => [
                'modulo'        => 'required|string|max:100',
                'temas'         => 'required|string|max:500',
                'id_estudiante' => 'required|integer|exists:estudiante,id_estudiante',
                'id_empleado'   => 'required|integer|exists:empleado,id_empleado',
            ],
        ],
        'asistencia-tareas' => [
            'model' => AsistenciaTarea::class,
            'with'  => ['estudiante', 'clase'],
            'rules' => [
                'asistencia'    => 'required|boolean',
                'tarea'         => 'required|boolean',
                'id_estudiante' => 'required|integer|exists:estudiante,id_estudiante',
                'id_clase'      => 'required|integer|exists:clase,id_clase',
            ],
        ],
        'pagos' => [
            'model' => Pago::class,
            'with'  => ['estudiante', 'empleado'],
            'rules' => [
                'fecha_pago'    => 'required|date',
                'monto'         => 'required|numeric|min:0',
                'id_estudiante' => 'required|integer|exists:estudiante,id_estudiante',
                'id_empleado'   => 'required|integer|exists:empleado,id_empleado',
            ],
        ],
    ];

    /**
     * Endpoint de salud de la API y conexión a MySQL.
     */
    public function health(): JsonResponse
    {
        try {
            DB::connection()->getPdo();
            $dbStatus = 'connected';
        } catch (\Throwable $e) {
            $dbStatus = 'disconnected';
        }

        return response()->json([
            'status'   => 'ok',
            'service'  => 'Mr Chess API v1',
            'database' => $dbStatus,
            'time'     => now()->toIso8601String(),
        ], 200);
    }

    public function index(string $resource): JsonResponse
    {
        $config = $this->resolveResource($resource);
        if (!$config) {
            return response()->json(['error' => 'Recurso no encontrado'], 404);
        }

        $query = $config['model']::query();
        if (!empty($config['with'])) {
            $query->with($config['with']);
        }

        return response()->json([
            'data' => $query->paginate(20),
        ], 200);
    }

    public function show(string $resource, int $id): JsonResponse
    {
        $config = $this->resolveResource($resource);
        if (!$config) {
            return response()->json(['error' => 'Recurso no encontrado'], 404);
        }

        $query = $config['model']::query();
        if (!empty($config['with'])) {
            $query->with($config['with']);
        }

        $item = $query->find($id);
        if (!$item) {
            return response()->json(['error' => 'Registro no encontrado'], 404);
        }

        return response()->json(['data' => $item], 200);
    }

    public function store(Request $request, string $resource): JsonResponse
    {
        $config = $this->resolveResource($resource);
        if (!$config) {
            return response()->json(['error' => 'Recurso no encontrado'], 404);
        }

        $validator = Validator::make($request->all(), $config['rules']);
        if ($validator->fails()) {
            return response()->json([
                'error'   => 'Datos inválidos',
                'details' => $validator->errors(),
            ], 400);
        }

        $item = $config['model']::create($validator->validated());

        return response()->json(['data' => $item], 201);
    }

    public function update(Request $request, string $resource, int $id): JsonResponse
    {
        $config = $this->resolveResource($resource);
        if (!$config) {
            return response()->json(['error' => 'Recurso no encontrado'], 404);
        }

        $item = $config['model']::find($id);
        if (!$item) {
            return response()->json(['error' => 'Registro no encontrado'], 404);
        }

        $partialRules = array_map(
            fn (string $rule) => str_replace('required|', 'sometimes|', $rule),
            $config['rules']
        );

        $validator = Validator::make($request->all(), $partialRules);
        if ($validator->fails()) {
            return response()->json([
                'error'   => 'Datos inválidos',
                'details' => $validator->errors(),
            ], 400);
        }

        $item->update($validator->validated());

        return response()->json(['data' => $item], 200);
    }

    public function destroy(string $resource, int $id): JsonResponse
    {
        $config = $this->resolveResource($resource);
        if (!$config) {
            return response()->json(['error' => 'Recurso no encontrado'], 404);
        }

        $item = $config['model']::find($id);
        if (!$item) {
            return response()->json(['error' => 'Registro no encontrado'], 404);
        }

        $item->delete();

        return response()->json(null, 204);
    }

    private function resolveResource(string $resource): ?array
    {
        return self::RESOURCES[$resource] ?? null;
    }
}
