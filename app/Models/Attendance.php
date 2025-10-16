<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'fecha',
        'hora_entrada',
        'hora_salida',
        'estado',
        'observaciones'
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    // Relación: Una asistencia pertenece a un estudiante
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}