<?php
declare(strict_types=1);

namespace App\Models\Entities;
class ActivityEntity implements \JsonSerializable
{
    private int $id;
    private string $nombre;
    private string $tipoDeActividad;
    private string $complejo;
    private string $profesorId;
    private array $diasDeLaSemana;
    private string $horaInicio;
    private int $plazas;
    private int $minutosDuracion;



    public function __construct(
        int $id,
        string $nombre,
        string $tipoDeActividad,
        string $complejo,
        string $profesorId,
        array $diasDeLaSemana,
        string $horaInicio,
        int $plazas,
        int $minutosDuracion
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->tipoDeActividad = $tipoDeActividad;
        $this->complejo = $complejo;
        $this->profesorId = $profesorId;
        $this->diasDeLaSemana = $diasDeLaSemana;
        $this->horaInicio = $horaInicio;
        $this->plazas = $plazas;
        $this->minutosDuracion = $minutosDuracion;
    }

    //Herencia
    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }


    // Getters y Setters 
    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getTipoDeActividad(): string
    {
        return $this->tipoDeActividad;
    }

    public function setTipoDeActividad(string $tipoDeActividad): void
    {
        $this->tipoDeActividad = $tipoDeActividad;
    }

    public function getComplejo(): string
    {
        return $this->complejo;
    }

    public function setComplejo(string $complejo): void
    {
        $this->complejo = $complejo;
    }

    public function getProfesorId(): string
    {
        return $this->profesorId;
    }

    public function setProfesorId(string $profesorId): void
    {
        $this->profesorId = $profesorId;
    }

    public function getDiasDeLaSemana(): array
    {
        return $this->diasDeLaSemana;
    }

    public function setDiasDeLaSemana(array $diasDeLaSemana): void
    {
        $this->diasDeLaSemana = $diasDeLaSemana;
    }

    public function getHoraInicio(): string
    {
        return $this->horaInicio;
    }

    public function setHoraInicio(string $horaInicio): void
    {
        $this->horaInicio = $horaInicio;
    }

    public function getPlazas(): int
    {
        return $this->plazas;
    }

    public function setPlazas(int $plazas): void
    {
        $this->plazas = $plazas;
    }

    public function getDuracion(): int
    {
        return $this->minutosDuracion;
    }

    public function setMinutosDuracion(int $minutosDuracion): void
    {
        $this->minutosDuracion = $minutosDuracion;
    }

    public function toArray(): array
    {
        return [
            $this->id,
            $this->nombre,
            $this->tipoDeActividad,
            $this->complejo,
            $this->profesorId,
            implode(',', $this->diasDeLaSemana),
            $this->horaInicio,
            $this->plazas,
            $this->minutosDuracion
        ];
    }
}