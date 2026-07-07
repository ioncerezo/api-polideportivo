<?php

namespace App\Controllers;

use App\Utils\ApiResponse;
use App\Models\DAOs\ActivityDAO;

class ActivityController
{
    private $activityDAO;
    public function __construct()
    {
        try {
            $this->activityDAO = new ActivityDAO();
        } catch (\Throwable $th) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno del servidor",
                ["debug" => $th->getMessage()]
            );
        }
    }
    public function getAllActivities()
    {
        try {
            $actividades = $this->activityDAO->obtenerActividades();
            $respuesta = new ApiResponse(
                "success",
                200,
                "Listado de actividades obtenido correctamente",
                $actividades
            );
        } catch (\Throwable $th) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno del servidor",
                ["debug" => $th->getMessage()]
            );
        }

        echo json_encode($respuesta);
    }


    public function getActivityById($id)
    {

        try {
            $actividades = $this->activityDAO->obtenerActividadesPorId($id);
            if (!empty($actividades)) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Actividad con id: $id obtenida correctamente",
                    $actividades
                );
            } else {
                $respuesta = new ApiResponse(
                    "error",
                    404,
                    "Actividad con id: $id no existe",
                    null
                );
            }

        } catch (\Throwable $th) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno del servidor",
                ["debug" => $th->getMessage()]
            );
        }

        echo json_encode($respuesta);

    }

    public function createActivity($data)
    {
        try {
            $error = $this->validarArrayData($data);

            if ($error) {
                echo $error;
                return;
            }
            try {
                $actividad = $this->activityDAO->crearActividad($data);
                if ($actividad == null) {
                    $respuesta = new ApiResponse(
                        "error",
                        500,
                        "Error al crear la actividad",
                        null
                    );
                    echo json_encode($respuesta);
                }
            } catch (\Throwable $th) {
                $respuesta = new ApiResponse(
                    "error",
                    500,
                    "Error interno del servidor",
                    ["debug" => $th->getMessage()]
                );
                echo json_encode($respuesta);
                return;
            }
            $respuesta = new ApiResponse(
                "success",
                201,
                "Actividad creada correctamente",
                $actividad
            );
            echo json_encode($respuesta);

        } catch (\Throwable $th) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error al crear la actividad",
                ["debug" => $th->getMessage()]
            );
            echo json_encode($respuesta);
        }
    }

    private function validarArrayData(array $data): string|null
    {
        if (!is_array($data) || empty($data)) {
            $respuesta = new ApiResponse(
                "error",
                400,
                "Faltan datos o formato incorrecto",
                null
            );
            return json_encode($respuesta);
        }

        $camposObligatorios = ['nombre', 'tipoDeActividad', 'complejo', 'profesorId', 'horaInicio'];
        $faltantes = [];

        foreach ($camposObligatorios as $campo) {
            if (empty($data[$campo])) {
                $faltantes[] = $campo;
            }
        }

        if (!empty($faltantes)) {
            $respuesta = new ApiResponse(
                "error",
                400,
                "Faltan campos obligatorios: " . implode(', ', $faltantes),
                null
            );
            return json_encode($respuesta);

        }

        if (!is_numeric($data['profesorId'])) {
            return json_encode(new ApiResponse("error", 400, "El ID del profesor debe ser un número", null));
        }

        if (!preg_match("/^(?:2[0-3]|[01][0-9]):[0-5][0-9](:[0-5][0-9])?$/", $data['horaInicio'])) {
            return json_encode(new ApiResponse("error", 400, "Formato de hora inválido (Use HH:MM)", null));
        }

        if (isset($data['minutosDuracion']) && (int) $data['minutosDuracion'] < 0) {
            return json_encode(new ApiResponse("error", 400, "La duración no puede ser negativa", null));
        }

        return null;
    }


    public function updateActivity($id, $data)
    {
        try {

            $respuesta = $this->activityDAO->actualizarActividad($id, $data);

            if ($respuesta) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Actividad actualizada correctamente",
                    $respuesta
                );
            } else {
                $respuesta = new ApiResponse(
                    "error",
                    404,
                    "No se puede actualizar. La actividad con id $id no existe",
                    null
                );
            }
            echo json_encode($respuesta);

        } catch (\Throwable $th) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno al actualizar",
                ["debug" => $th->getMessage()]
            );
            echo json_encode($respuesta);
        }
    }

    public function deleteActivity($id)
    {
        try {
            $rowCount = $this->activityDAO->eliminarActividad($id);

            if ($rowCount > 0) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Actividad con id $id eliminada correctamente",
                    null
                );
            } else {
                $respuesta = new ApiResponse(
                    "error",
                    404,
                    "No se pudo eliminar. La actividad con id $id no existe",
                    null
                );
            }
            echo json_encode($respuesta);

        } catch (\Throwable $th) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno al eliminar",
                ["debug" => $th->getMessage()]
            );
            echo json_encode($respuesta);
        }
    }


}