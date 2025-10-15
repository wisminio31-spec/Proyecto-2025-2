<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Mostrar lista de estudiantes para registrar asistencia
    public function index()
    {
        $students = Student::all();
        $fecha = Carbon::now()->format('Y-m-d');
        
        // Obtener asistencias del día
        $attendances = Attendance::whereDate('fecha', $fecha)->get()->keyBy('student_id');
        
        return view('attendance.index', compact('students', 'fecha', 'attendances'));
    }

    // Registrar asistencia
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'fecha' => 'required|date',
            'hora_entrada' => 'required',
            'estado' => 'required|in:presente,ausente,tardanza,justificado'
        ]);

        Attendance::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'fecha' => $request->fecha
            ],
            [
                'hora_entrada' => $request->hora_entrada,
                'estado' => $request->estado,
                'observaciones' => $request->observaciones
            ]
        );

        return redirect()->back()->with('success', 'Asistencia registrada correctamente');
    }

    // Registrar hora de salida
    public function registrarSalida(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->update([
            'hora_salida' => $request->hora_salida
        ]);

        return redirect()->back()->with('success', 'Hora de salida registrada');
    }

    // Ver historial de asistencias
    public function historial()
    {
        $attendances = Attendance::with('student')
            ->orderBy('fecha', 'desc')
            ->paginate(20);
        
        return view('attendance.historial', compact('attendances'));
    }

    // Ver asistencias de un estudiante específico
    public function estudianteHistorial($id)
    {
        $student = Student::findOrFail($id);
        $attendances = Attendance::where('student_id', $id)
            ->orderBy('fecha', 'desc')
            ->paginate(15);
        
        return view('attendance.estudiante-historial', compact('student', 'attendances'));
    }
}