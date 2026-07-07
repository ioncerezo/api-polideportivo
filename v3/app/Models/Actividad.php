<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    protected $table = 'actividades';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'tipoDeActividad',
        'complejo',
        'profesorId',
        'diasDeLaSemana',
        'horaInicio',
        'plazas',
        'minutosDuracion'
    ];

    public function setDiasDeLaSemanaAttribute($value)
    {
        // Si lo que llega es un array, lo unimos con comas. Si es texto, lo dejo igual.
        $this->attributes['diasDeLaSemana'] = is_array($value) ? implode(', ', $value) : $value;
    }
}