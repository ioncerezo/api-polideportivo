<?php
namespace App\Http\Controllers;

use App\Models\Actividad;
use Illuminate\Http\Request;
use App\Utils\ApiResponse;

class ActividadController extends Controller
{
    // LEER TODO (GET /actividad)
    public function index()
    {
        try {
            $actividades = Actividad::all();

            $respuesta = new ApiResponse(
                "success",
                200,
                "Listado de actividades obtenido correctamente",
                $actividades
            );
            return response()->json($respuesta, 200);

        } catch (\Exception $e) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno del servidor",
                ["debug" => $e->getMessage()]
            );
            return response()->json($respuesta, 500);
        }
    }

    // LEER UNO (GET /actividad/{id})
    public function show($id)
    {
        try {
            $actividad = Actividad::find($id);

            if ($actividad) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Actividad con id: $id obtenida correctamente",
                    $actividad
                );
                return response()->json($respuesta, 200);
            } else {
                $respuesta = new ApiResponse(
                    "error",
                    404,
                    "Actividad con id: $id no existe",
                    null
                );
                return response()->json($respuesta, 404);
            }

        } catch (\Exception $e) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno del servidor",
                ["debug" => $e->getMessage()]
            );
            return response()->json($respuesta, 500);
        }
    }

    // CREAR (POST /actividad)
    public function store(Request $request)
    {
        try {
            $actividad = Actividad::create($request->all());

            $respuesta = new ApiResponse(
                "success",
                201,
                "Actividad creada correctamente",
                $actividad
            );
            return response()->json($respuesta, 201);

        } catch (\Exception $e) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error al crear la actividad",
                ["debug" => $e->getMessage()]
            );
            return response()->json($respuesta, 500);
        }
    }

    // ACTUALIZAR (PUT /actividad/{id})
    public function update(Request $request, $id)
    {
        try {
            $actividad = Actividad::find($id);

            if ($actividad) {
                // Actualiza con los datos recibidos
                $actividad->update($request->all());

                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Actividad actualizada correctamente",
                    $actividad
                );
                return response()->json($respuesta, 200);
            } else {
                $respuesta = new ApiResponse(
                    "error",
                    404,
                    "No se puede actualizar. La actividad con id $id no existe",
                    null
                );
                return response()->json($respuesta, 404);
            }

        } catch (\Exception $e) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno al actualizar",
                ["debug" => $e->getMessage()]
            );
            return response()->json($respuesta, 500);
        }
    }

    // ELIMINAR (DELETE /actividad/{id})
    public function destroy($id)
    {
        try {
            $actividad = Actividad::find($id);

            if ($actividad) {
                $actividad->delete();

                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Actividad con id $id eliminada correctamente",
                    null
                );
                return response()->json($respuesta, 200);
            } else {
                $respuesta = new ApiResponse(
                    "error",
                    404,
                    "No se pudo eliminar. La actividad con id $id no existe",
                    null
                );
                return response()->json($respuesta, 404);
            }

        } catch (\Exception $e) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno al eliminar",
                ["debug" => $e->getMessage()]
            );
            return response()->json($respuesta, 500);
        }
    }
}