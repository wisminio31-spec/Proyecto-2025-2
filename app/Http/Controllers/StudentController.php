<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|unique:students',
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:students',
            'telefono' => 'nullable'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Estudiante registrado correctamente');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'codigo' => 'required|unique:students,codigo,' . $student->id,
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'telefono' => 'nullable'
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('success', 'Estudiante actualizado correctamente');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')
            ->with('success', 'Estudiante eliminado correctamente');
    }
}