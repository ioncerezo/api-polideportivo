<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Utils\ApiResponse;

class ProfesorGatewayController extends Controller
{
    // URL del microservicio
    private $apiUrl = 'http://localhost:8080/api/profesores';

    // GET /api/profesores
    public function index()
    {
        try {
            $response = Http::timeout(5)->get($this->apiUrl);

            if ($response->successful()) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Listado de profesores obtenido desde el microservicio",
                    $response->json()
                );
                return response()->json($respuesta, 200);
            }

            $respuesta = new ApiResponse("error", $response->status(), "Error del microservicio", null);
            return response()->json($respuesta, $response->status());

        } catch (\Exception $e) {
            $respuesta = new ApiResponse("error", 500, "Error de conexión con el microservicio", ["debug" => $e->getMessage()]);
            return response()->json($respuesta, 500);
        }
    }

    // GET /api/profesores/{id}
    public function show($id)
    {
        try {
            $response = Http::timeout(5)->get($this->apiUrl . '/' . $id);

            if ($response->successful()) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Profesor obtenido correctamente",
                    $response->json()
                );
                return response()->json($respuesta, 200);
            }

            $respuesta = new ApiResponse("error", $response->status(), "Profesor con id $id no existe en Java", null);
            return response()->json($respuesta, $response->status());

        } catch (\Exception $e) {
            $respuesta = new ApiResponse("error", 500, "Error de conexión con Java", ["debug" => $e->getMessage()]);
            return response()->json($respuesta, 500);
        }
    }

    // POST /api/profesores
    public function store(Request $request)
    {
        try {
            $response = Http::timeout(5)->post($this->apiUrl, $request->all());

            if ($response->successful()) {
                $respuesta = new ApiResponse(
                    "success",
                    201,
                    "Profesor creado correctamente a través del microservicio",
                    $response->json()
                );
                return response()->json($respuesta, 201);
            }

            $respuesta = new ApiResponse("error", $response->status(), "Error al crear profesor", $response->json());
            return response()->json($respuesta, $response->status());

        } catch (\Exception $e) {
            $respuesta = new ApiResponse("error", 500, "Error de conexión con el microservicio", ["debug" => $e->getMessage()]);
            return response()->json($respuesta, 500);
        }
    }

    // PUT /api/profesores/{id}
    public function update(Request $request, $id)
    {
        try {
            $datos = $request->all();
            $datos['id'] = $id;


            $urlUpdate = 'http://localhost:8080/api/updateprofesores';

            $response = Http::timeout(5)->put($urlUpdate, $datos);

            if ($response->successful()) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Profesor actualizado correctamente a través del microservicio",
                    $response->json()
                );
                return response()->json($respuesta, 200);
            }

            $respuesta = new ApiResponse("error", $response->status(), "Error al actualizar profesor", $response->json());
            return response()->json($respuesta, $response->status());

        } catch (\Exception $e) {
            $respuesta = new ApiResponse("error", 500, "Error de conexión con el microservicio", ["debug" => $e->getMessage()]);
            return response()->json($respuesta, 500);
        }
    }

    // DELETE /api/profesores/{id}
    public function destroy($id)
    {
        try {
            $response = Http::timeout(5)->delete($this->apiUrl . '/' . $id);

            if ($response->successful()) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Profesor con id $id eliminado correctamente",
                    null
                );
                return response()->json($respuesta, 200);
            }

            $respuesta = new ApiResponse("error", $response->status(), "No se pudo eliminar el profesor", null);
            return response()->json($respuesta, $response->status());

        } catch (\Exception $e) {
            $respuesta = new ApiResponse("error", 500, "Error de conexión con el microservicio", ["debug" => $e->getMessage()]);
            return response()->json($respuesta, 500);
        }
    }
}