<?php
declare(strict_types=1);

namespace App\Models\Entities;

class ProfesorEntity implements \JsonSerializable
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

    // --- SETTERS ---

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function setEspecialidad(string $especialidad): void
    {
        $this->especialidad = $especialidad;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    // --- JSON SERIALIZE ---

    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'especialidad' => $this->especialidad,
            'email' => $this->email
        ];
    }
}