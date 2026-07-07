<?php
declare(strict_types=1);

namespace App\Models\DTOs;

class ProfesorDTO implements \JsonSerializable
{
    private int $id;
    private string $nombre;
    private string $especialidad;
    private string $email;

    public function __construct(
        int $id,
        string $nombre,
        string $especialidad,
        string $email
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->especialidad = $especialidad;
        $this->email = $email;
    }

    // --- GETTERS ---

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEspecialidad(): string
    {
        return $this->especialidad;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }
}