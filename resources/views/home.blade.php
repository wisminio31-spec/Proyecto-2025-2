<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Asistencia - Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
            animation: fadeInDown 1s;
        }
        .header h1 {
            font-size: 3.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            margin-bottom: 10px;
        }
        .header p {
            font-size: 1.3rem;
            opacity: 0.9;
        }
        .card-module {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            height: 100%;
            animation: fadeInUp 1s;
            position: relative;
            overflow: hidden;
        }
        .card-module::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: 0.5s;
        }
        .card-module:hover::before {
            left: 100%;
        }
        .card-module:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        .card-module .icon {
            font-size: 4rem;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .card-module h3 {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }
        .card-module p {
            color: #666;
            font-size: 1rem;
            margin-bottom: 25px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .stats-bar {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 40px;
            color: white;
        }
        .stat-item {
            text-align: center;
        }
        .stat-item h4 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .stat-item p {
            opacity: 0.8;
            margin: 0;
        }
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            .card-module {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <!-- Header -->
        <div class="header">
            <h1><i class="bi bi-clipboard-check"></i> Sistema de Asistencia</h1>
            <p>Gestiona la asistencia de estudiantes de manera eficiente</p>
        </div>

        <!-- Estadísticas (Opcional - puedes comentar si no tienes datos) -->
        <!--
        <div class="stats-bar">
            <div class="row">
                <div class="col-md-4 stat-item">
                    <h4><i class="bi bi-people-fill"></i> 0</h4>
                    <p>Estudiantes Registrados</p>
                </div>
                <div class="col-md-4 stat-item">
                    <h4><i class="bi bi-calendar-check"></i> 0</h4>
                    <p>Asistencias Hoy</p>
                </div>
                <div class="col-md-4 stat-item">
                    <h4><i class="bi bi-clock-history"></i> 0</h4>
                    <p>Total Registros</p>
                </div>
            </div>
        </div>
        -->

        <!-- Módulos del Sistema -->
        <div class="row g-4">
            <!-- Gestión de Estudiantes -->
            <div class="col-md-6">
                <div class="card-module">
                    <div class="icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3>Gestión de Estudiantes</h3>
                    <p>Administra la información de todos los estudiantes registrados en el sistema</p>
                    <div class="d-grid gap-2">
                        <a href="{{ url('/students') }}" class="btn-custom">
                            <i class="bi bi-list-ul"></i> Ver Estudiantes
                        </a>
                        <a href="{{ url('/students/create') }}" class="btn-custom" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="bi bi-plus-circle"></i> Nuevo Estudiante
                        </a>
                    </div>
                </div>
            </div>

            <!-- Registro de Asistencia -->
            <div class="col-md-6">
                <div class="card-module">
                    <div class="icon">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <h3>Registro de Asistencia</h3>
                    <p>Registra la asistencia diaria de los estudiantes de forma rápida y sencilla</p>
                    <div class="d-grid gap-2">
                        <a href="{{ url('/attendance') }}" class="btn-custom">
                            <i class="bi bi-pencil-square"></i> Registrar Asistencia
                        </a>
                    </div>
                </div>
            </div>

            <!-- Historial de Asistencias -->
            <div class="col-md-6">
                <div class="card-module">
                    <div class="icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h3>Historial Completo</h3>
                    <p>Consulta el historial de todas las asistencias registradas en el sistema</p>
                    <div class="d-grid gap-2">
                        <a href="{{ url('/attendance/historial') }}" class="btn-custom" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <i class="bi bi-journal-text"></i> Ver Historial
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reportes -->
            <div class="col-md-6">
                <div class="card-module">
                    <div class="icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h3>Reportes y Estadísticas</h3>
                    <p>Genera reportes detallados y visualiza estadísticas de asistencia</p>
                    <div class="d-grid gap-2">
                        <a href="{{ url('/students') }}" class="btn-custom" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                            <i class="bi bi-bar-chart-fill"></i> Ver Reportes
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-5">
            <p style="color: white; opacity: 0.8;">
                <i class="bi bi-info-circle"></i> Sistema de Asistencia v1.0 - {{ date('Y') }}
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>