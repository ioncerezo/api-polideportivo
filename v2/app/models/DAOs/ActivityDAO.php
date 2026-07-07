<?php
namespace App\Models\DAOs;

use Core\Database;
use App\Models\DTOs\ActivityDTO;

class ActivityDAO
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function obtenerActividades()
    {
        $connection = $this->db->getConnection();

        $query = "  SELECT actividades.*, profesores.nombre as nombre_profesor
                    FROM actividades LEFT JOIN profesores
                        ON actividades.profesorid = profesores.id";

        $statement = $connection->query($query);
        $result = $statement->fetchAll(\PDO::FETCH_ASSOC);
        $actividadesDTO = array();


        foreach ($result as $fila) {
            $actividadesDTO[] = new ActivityDTO(
                (int) $fila['id'],
                $fila['nombre'],
                $fila['tipoDeActividad'],
                $fila['complejo'],
                (int) $fila['profesorId'],
                $fila['nombre_profesor'] ?? 'No asignado',
                explode(",", $fila['diasDeLaSemana']),
                $fila['horaInicio'],
                (int) $fila['plazas'],
                (int) $fila['minutosDuracion']
            );
        }
        return $actividadesDTO;
    }

    public function obtenerActividadesPorId(int $id): ActivityDTO|null
    {
        $connection = $this->db->getConnection();

        $query = "  SELECT actividades.*, profesores.nombre as nombre_profesor
                    FROM actividades JOIN profesores
                        ON actividades.profesorid = profesores.id
                    WHERE actividades.id = ?";
        $stmt = $connection->prepare($query);
        $stmt->execute([$id]);

        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($result) {
            return new ActivityDTO(
                (int) $result['id'],
                $result['nombre'],
                $result['tipoDeActividad'],
                $result['complejo'],
                (int) $result['profesorId'],
                $result['nombre_profesor'],
                explode(",", $result['diasDeLaSemana']),
                $result['horaInicio'],
                (int) $result['plazas'],
                (int) $result['minutosDuracion']
            );
        }
        return null;
    }

    public function crearActividad(array $data)
    {
        $connection = $this->db->getConnection();

        $query = "INSERT INTO actividades (nombre, tipoDeActividad, complejo, profesorId, diasDeLaSemana, horaInicio, plazas, minutosDuracion) 
                    VALUES (:nombre, :tipoDeActividad, :complejo, :profesorId, :diasDeLaSemana, :horaInicio, :plazas, :minutosDuracion)";

        $stmt = $connection->prepare($query);

        $stmt->bindValue(':nombre', $data['nombre']);
        $stmt->bindValue(':tipoDeActividad', $data['tipoDeActividad']);
        $stmt->bindValue(':complejo', $data['complejo']);
        $stmt->bindValue(':profesorId', $data['profesorId'], \PDO::PARAM_INT);
        $stmt->bindValue(':horaInicio', $data['horaInicio']);
        $stmt->bindValue(':diasDeLaSemana', $this->diasDeLaSemanaToString($data['diasDeLaSemana'] ?? []));
        $stmt->bindValue(':plazas', $data['plazas'] ?? 0, \PDO::PARAM_INT);

        $stmt->bindValue(':minutosDuracion', $data['minutosDuracion'] ?? 0, \PDO::PARAM_INT);

        try {
            if ($stmt->execute()) {
                $idGenerado = $connection->lastInsertId();
                return $this->obtenerActividadesPorId($idGenerado);
            }
        } catch (\PDOException $e) {
            if ($e->getCode() == '23000') {
                throw new \Exception("El profesor con id: " . $data['profesorId'] . " no existe.");
            }
            throw $e;
        }

        return null;
    }

    private function diasDeLaSemanaToString(array $diasInput)
    {
        if (is_string($diasInput)) {
            $diasInput = explode(',', $diasInput);
        }
        $diasLimpios = array_map(function ($dia) {
            return ucfirst(strtolower(trim($dia)));
        }, $diasInput);

        return implode(',', $diasLimpios);
    }
    public function actualizarActividad(int $id, array $data): ActivityDTO|null
    {
        $actividadAntigua = $this->obtenerActividadesPorId($id);

        if (!$actividadAntigua) {
            return null;
        }

        $connection = $this->db->getConnection();

        $query = "  UPDATE actividades
                    SET nombre = ?,
                    tipoDeActividad = ?,
                    complejo = ?,
                    profesorId = ?,
                    diasDeLaSemana = ?,
                    horaInicio = ?,
                    plazas = ?,
                    minutosDuracion = ?
                    WHERE id = ?;";

        $params = [
            $data['nombre'] ?? $actividadAntigua->getNombre(),
            $data['tipoDeActividad'] ?? $actividadAntigua->getTipoDeActividad(),
            $data['complejo'] ?? $actividadAntigua->getComplejo(),
            $data['profesorId'] ?? $actividadAntigua->getProfesorId(),
            isset($data['diasDeLaSemana'])
            ? $this->diasDeLaSemanaToString($data['diasDeLaSemana'])
            : $this->diasDeLaSemanaToString($actividadAntigua->getDiasDeLaSemana()),
            $data['horaInicio'] ?? $actividadAntigua->getHoraInicio(),
            $data['plazas'] ?? $actividadAntigua->getPlazas(),
            $data['minutosDuracion'] ?? $actividadAntigua->getDuracion(),
            (int) $id
        ];

        try {
            $stmt = $connection->prepare($query);
            $stmt->execute($params);
            return $this->obtenerActividadesPorId($id);
        } catch (\PDOException $e) {
            return null;
        }
    }

    public function eliminarActividad(int $id): int
    {
        $connection = $this->db->getConnection();

        $query = "  DELETE FROM actividades
                    WHERE id = ?;";

        $stmt = $connection->prepare($query);
        $stmt->execute([$id]);

        return $stmt->rowCount();
    }
}