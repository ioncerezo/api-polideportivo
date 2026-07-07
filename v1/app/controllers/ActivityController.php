<?php

namespace App\Controllers;

use App\Models\Activity;
use App\Utils\ApiResponse;
use App\Utils\CsvDataHandler;


class ActivityController
{
    public function getAllActivities()
    {
        try {
            $actividades = CsvDataHandler::readActivities();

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
            $actividades = CsvDataHandler::readActivities();

            $actividadEncontrada = null;
            foreach ($actividades as $item) {
                if ($item->getId() == $id) {
                    $actividadEncontrada = $item;
                    break;
                }
            }

            if ($actividadEncontrada) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Actividad con id: $id obtenida correctamente",
                    $actividadEncontrada
                );
            } else {
                $respuesta = new ApiResponse(
                    "error",
                    404,
                    "Actividad con id: $id no existe",
                    null
                );
            }
            echo json_encode($respuesta);

        } catch (\Throwable $th) {
            $respuesta = new ApiResponse(
                "error",
                500,
                "Error interno del servidor",
                ["debug" => $th->getMessage()]
            );

            echo json_encode($respuesta);
        }
    }

    public function createActivity($data)
    {
        try {
            if (!is_array($data) || empty($data)) {
                $respuesta = new ApiResponse(
                    "error",
                    400,
                    "Faltan datos o formato incorrecto",
                    null
                );
                echo json_encode($respuesta);
                return;
            }

            $camposObligatorios = ['nombre', 'tipoDeActividad', 'complejo', 'profesor', 'horaInicio'];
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
                echo json_encode($respuesta);
                return;
            }

            if (isset($data['id'])) {
                unset($data['id']);
            }

            $actividad = $this->crearObjetoActividad($data);

            if ($actividad === null) {
                $respuesta = new ApiResponse(
                    "error",
                    400,
                    "Datos de actividad inválidos",
                    null
                );
                echo json_encode($respuesta);
                return;
            }
            try {
                CsvDataHandler::writeActivities($actividad);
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


    public function updateActivity($id, $data)
    {
        try {
            if (!is_array($data) || empty($data)) {
                $respuesta = new ApiResponse(
                    "error",
                    400,
                    "Faltan datos o formato incorrecto",
                    null
                );
                echo json_encode($respuesta);
                return;
            }

            $data['id'] = (int) $id;
            $actividad = $this->crearObjetoActividad($data);

            if ($actividad === null) {
                $respuesta = new ApiResponse(
                    "error",
                    400,
                    "Datos de actividad inválidos",
                    null
                );
                echo json_encode($respuesta);
                return;
            }

            $fueActualizado = CsvDataHandler::updateCsvFile($id, $actividad);

            if ($fueActualizado) {
                $respuesta = new ApiResponse(
                    "success",
                    200,
                    "Actividad actualizada correctamente",
                    $actividad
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
            $eliminado = CsvDataHandler::deleteCsvLineById((int) $id);

            if ($eliminado) {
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

    private function crearObjetoActividad(array $data): ?Activity
    {
        $actividades = CsvDataHandler::readActivities();
        $idNueva = $this->obtenerIdMasAlto($actividades) + 1;

        $id = $data['id'] ?? $idNueva;
        $nombre = $data['nombre'] ?? 'Sin nombre';

        $tipoDeActividad = $data['tipoDeActividad'] ?? 'General';
        $complejo = $data['complejo'] ?? 'Sin asignar';
        $profesor = $data['profesor'] ?? 'Por determinar';

        $diasDeLaSemana = isset($data['diasDeLaSemana']) && is_array($data['diasDeLaSemana'])
            ? $data['diasDeLaSemana']
            : explode(',', $data['diasDeLaSemana'] ?? '');

        $horaInicio = $data['horaInicio'] ?? '00:00';

        $plazas = isset($data['plazas']) ? (int) $data['plazas'] : 0;
        $minutosDuracion = isset($data['minutosDuracion']) ? (int) $data['minutosDuracion'] : 0;

        try {
            return new Activity($id, $nombre, $tipoDeActividad, $complejo, $profesor, $diasDeLaSemana, $horaInicio, $plazas, $minutosDuracion);
        } catch (\Exception $e) {
            return null;
        }
    }

    private function obtenerIdMasAlto(array $actividades): int
    {
        $idMasAlto = 0;
        foreach ($actividades as $actividad) {
            if ($actividad->getId() > $idMasAlto) {
                $idMasAlto = $actividad->getId();
            }
        }
        return $idMasAlto;
    }
}