<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'nombre',
        'apellido',
        'email',
        'telefono'
    ];

    // Relación: Un estudiante tiene muchas asistencias
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Accessor para nombre completo
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }
}