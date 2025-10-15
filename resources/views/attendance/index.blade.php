@extends('layouts.app')

@section('title', 'Registro de Asistencia')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-calendar-check"></i> Registro de Asistencia
                    <span class="float-end">{{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}</span>
                </h4>
            </div>
            <div class="card-body">
                @if($students->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Estudiante</th>
                                    <th>Estado</th>
                                    <th>Hora Entrada</th>
                                    <th>Hora Salida</th>
                                    <th>Observaciones</th>
                                    <th class="text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                @php
                                    $attendance = $attendances->get($student->id);
                                    $registered = $attendance !== null;
                                @endphp
                                <tr>
                                    <td><strong>{{ $student->codigo }}</strong></td>
                                    <td>{{ $student->nombre_completo }}</td>
                                    <td>
                                        @if($registered)
                                            @php
                                                $badgeClass = match($attendance->estado) {
                                                    'presente' => 'bg-success',
                                                    'ausente' => 'bg-danger',
                                                    'tardanza' => 'bg-warning',
                                                    'justificado' => 'bg-info',
                                                    default => 'bg-secondary'
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">
                                                {{ ucfirst($attendance->estado) }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">Sin registrar</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $registered ? \Carbon\Carbon::parse($attendance->hora_entrada)->format('H:i') : '-' }}
                                    </td>
                                    <td>
                                        @if($registered && $attendance->hora_salida)
                                            {{ \Carbon\Carbon::parse($attendance->hora_salida)->format('H:i') }}
                                        @elseif($registered)
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#salidaModal{{ $student->id }}">
                                                <i class="bi bi-clock"></i> Registrar
                                            </button>

                                            <!-- Modal para registrar salida -->
                                            <div class="modal fade" id="salidaModal{{ $student->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{ route('attendance.salida', $attendance->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Registrar Hora de Salida</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p><strong>Estudiante:</strong> {{ $student->nombre_completo }}</p>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Hora de Salida</label>
                                                                    <input type="time" 
                                                                           class="form-control" 
                                                                           name="hora_salida" 
                                                                           value="{{ now()->format('H:i') }}" 
                                                                           required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                                <button type="submit" class="btn btn-primary">Guardar</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $registered ? ($attendance->observaciones ?? '-') : '-' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-sm {{ $registered ? 'btn-warning' : 'btn-primary' }}" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#attendanceModal{{ $student->id }}">
                                            <i class="bi bi-{{ $registered ? 'pencil' : 'plus-circle' }}"></i>
                                            {{ $registered ? 'Editar' : 'Registrar' }}
                                        </button>

                                        <!-- Modal para registrar/editar asistencia -->
                                        <div class="modal fade" id="attendanceModal{{ $student->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('attendance.store') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                        <input type="hidden" name="fecha" value="{{ $fecha }}">
                                                        
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">
                                                                {{ $registered ? 'Editar' : 'Registrar' }} Asistencia
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p><strong>Estudiante:</strong> {{ $student->nombre_completo }}</p>
                                                            <p><strong>Código:</strong> {{ $student->codigo }}</p>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Estado <span class="text-danger">*</span></label>
                                                                <select class="form-select" name="estado" required>
                                                                    <option value="presente" {{ $registered && $attendance->estado == 'presente' ? 'selected' : '' }}>
                                                                        Presente
                                                                    </option>
                                                                    <option value="ausente" {{ $registered && $attendance->estado == 'ausente' ? 'selected' : '' }}>
                                                                        Ausente
                                                                    </option>
                                                                    <option value="tardanza" {{ $registered && $attendance->estado == 'tardanza' ? 'selected' : '' }}>
                                                                        Tardanza
                                                                    </option>
                                                                    <option value="justificado" {{ $registered && $attendance->estado == 'justificado' ? 'selected' : '' }}>
                                                                        Justificado
                                                                    </option>
                                                                </select>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Hora de Entrada <span class="text-danger">*</span></label>
                                                                <input type="time" 
                                                                       class="form-control" 
                                                                       name="hora_entrada" 
                                                                       value="{{ $registered ? \Carbon\Carbon::parse($attendance->hora_entrada)->format('H:i') : now()->format('H:i') }}" 
                                                                       required>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Observaciones</label>
                                                                <textarea class="form-control" 
                                                                          name="observaciones" 
                                                                          rows="2">{{ $registered ? $attendance->observaciones : '' }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="bi bi-save"></i> Guardar
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h5 class="text-success">{{ $attendances->where('estado', 'presente')->count() }}</h5>
                                        <small>Presentes</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h5 class="text-danger">{{ $attendances->where('estado', 'ausente')->count() }}</h5>
                                        <small>Ausentes</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h5 class="text-warning">{{ $attendances->where('estado', 'tardanza')->count() }}</h5>
                                        <small>Tardanzas</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <h5 class="text-secondary">{{ $students->count() - $attendances->count() }}</h5>
                                        <small>Sin Registrar</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning text-center">
                        <i class="bi bi-exclamation-triangle"></i> 
                        No hay estudiantes registrados. 
                        <a href="{{ route('students.create') }}">Registrar estudiantes primero</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection