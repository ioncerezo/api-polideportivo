<?php
declare(strict_types=1);

namespace App\Models\DTOs;
class ActivityDTO implements \JsonSerializable
{
    private int $id;
    private string $nombre;
    private string $tipoDeActividad;
    private string $complejo;
    private int $profesorId;
    private string $profesor;
    private array $diasDeLaSemana;
    private string $horaInicio;
    private int $plazas;
    private int $minutosDuracion;



    public function __construct(
        int $id,
        string $nombre,
        string $tipoDeActividad,
        string $complejo,
        int $profesorId,
        string $profesor,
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
        $this->profesor = $profesor;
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

    // 2. Getters y Setters 
    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }



    public function getTipoDeActividad(): string
    {
        return $this->tipoDeActividad;
    }



    public function getComplejo(): string
    {
        return $this->complejo;
    }

    public function getProfesor(): string
    {
        return $this->profesor;
    }

    public function getProfesorId(): int
    {
        return $this->profesorId;
    }

    public function getDiasDeLaSemana(): array
    {
        return $this->diasDeLaSemana;
    }


    public function getHoraInicio(): string
    {
        return $this->horaInicio;
    }



    public function getPlazas(): int
    {
        return $this->plazas;
    }



    public function getDuracion(): int
    {
        return $this->minutosDuracion;
    }



}