@extends('layouts.app')

@section('title', 'Historial de Asistencias')

@section('content')
<div class="mb-4">
    <h2><i class="bi bi-clock-history"></i> Historial de Asistencias</h2>
</div>

<div class="card">
    <div class="card-body">
        @if($attendances->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Fecha</th>
                            <th>Código</th>
                            <th>Estudiante</th>
                            <th>Hora Entrada</th>
                            <th>Hora Salida</th>
                            <th>Estado</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->fecha->format('d/m/Y') }}</td>
                            <td><strong>{{ $attendance->student->codigo }}</strong></td>
                            <td>{{ $attendance->student->nombre_completo }}</td>
                            <td>{{ $attendance->hora_entrada }}</td>
                            <td>{{ $attendance->hora_salida ?? '-' }}</td>
                            <td>
                                @if($attendance->estado == 'presente')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Presente
                                    </span>
                                @elseif($attendance->estado == 'ausente')
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle"></i> Ausente
                                    </span>
                                @elseif($attendance->estado == 'tardanza')
                                    <span class="badge bg-warning">
                                        <i class="bi bi-clock"></i> Tardanza
                                    </span>
                                @else
                                    <span class="badge bg-info">
                                        <i class="bi bi-file-text"></i> Justificado
                                    </span>
                                @endif
                            </td>
                            <td>{{ $attendance->observaciones ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="d-flex justify-content-center mt-3">
                {{ $attendances->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No hay asistencias registradas</p>
                <a href="{{ route('attendance.index') }}" class="btn btn-primary">
                    <i class="bi bi-calendar-check"></i> Registrar Asistencia
                </a>
            </div>
        @endif
    </div>
</div>
@endsection