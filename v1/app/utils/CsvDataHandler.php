<?php

namespace App\Utils;

use App\Models\Activity;

abstract class CsvDataHandler
{

    public static function readActivities(): array
    {
        $path = self::getActivityCsvFile();

        $archivo = fopen($path, "r");

        if ($archivo === false) {
            throw new \Exception('Fallo al abrir el archivo CSV en: ' . $path);
        }

        fgetcsv($archivo); // Saltar cabecera

        $actividades = array();

        while (!feof($archivo)) {
            $csvRow = fgetcsv($archivo);

            if (is_array($csvRow)) {

                if ($csvRow === [null]) {
                    continue;
                }

                if (count($csvRow) < 9) {
                    continue;
                }

                $actividades[] = self::convertirLineaCsvAObjeto($csvRow);
            }
        }

        fclose($archivo);
        return $actividades;
    }

    public static function writeActivities(Activity $activity)
    {
        $path = self::getActivityCsvFile();

        $archivo = fopen($path, "a");

        if ($archivo === false) {
            throw new \Exception('Fallo al abrir el archivo CSV en: ' . $path);
        }

        fputcsv($archivo, $activity->toArray());
        fclose($archivo);
    }

    private static function convertirLineaCsvAObjeto(array $array): Activity
    {
        $id = (int) $array[0];
        $nombre = $array[1];
        $tipoDeActividad = $array[2];
        $complejo = $array[3];
        $profesor = $array[4];
        $diasDeLaSemana = explode(',', $array[5]);
        $horaInicio = $array[6];
        $plazas = (int) $array[7];
        $minutosDuracion = (int) $array[8];

        return new Activity($id, $nombre, $tipoDeActividad, $complejo, $profesor, $diasDeLaSemana, $horaInicio, $plazas, $minutosDuracion);
    }

    public static function updateCsvFile(int $id, Activity $newActivity): bool
    {
        $path = self::getActivityCsvFile();
        $tempPath = $path . '.tmp';

        $origen = fopen($path, "r");
        $destino = fopen($tempPath, "w");

        if ($origen === false || $destino === false) {
            throw new \Exception("Fallo al abrir los archivos para actualizar." . $path);
        }

        $cabecera = fgetcsv($origen);
        fputcsv($destino, $cabecera);

        $actualizado = false;

        while (($csvRow = fgetcsv($origen)) !== false) {

            if (!is_array($csvRow) || count($csvRow) < 2) {
                continue;
            }

            $idFilaActual = (int) $csvRow[0];

            if ($idFilaActual === $id) {
                fputcsv($destino, $newActivity->toArray());
                $actualizado = true;
            } else {
                fputcsv($destino, $csvRow);
            }
        }

        fclose($origen);
        fclose($destino);

        if (file_exists($path)) {
            unlink($path);
        }
        rename($tempPath, $path);

        return $actualizado;
    }


    public static function deleteCsvLineById(int $id): bool
    {
        $eliminado = false;

        $path = self::getActivityCsvFile();
        $tempPath = $path . '.tmp';

        $origen = fopen($path, "r");
        $destino = fopen($tempPath, "w");

        if ($origen === false || $destino === false) {
            throw new \Exception("Fallo al abrir los archivos para actualizar." . $path);
        }

        $cabecera = fgetcsv($origen);
        fputcsv($destino, $cabecera);

        while (($csvRow = fgetcsv($origen)) !== false) {

            if (!is_array($csvRow) || count($csvRow) < 2) {
                continue;
            }

            $idFilaActual = (int) $csvRow[0];

            if ($idFilaActual === $id) {
                $eliminado = true;
            } else {
                fputcsv($destino, $csvRow);
            }
        }

        fclose($origen);
        fclose($destino);

        if (file_exists($path)) {
            unlink($path);
        }
        rename($tempPath, $path);

        return $eliminado;

    }
    private static function getActivityCsvFile(): string
    {
        $configPath = __DIR__ . '/../../config/config.json';

        if (!file_exists($configPath)) {
            throw new \Exception("El archivo de configuración no existe en $configPath");
        }

        $jsonContent = file_get_contents($configPath);
        $config = json_decode($jsonContent, true);

        return __DIR__ . '/../../' . $config['activities_data_dir'];
    }




}