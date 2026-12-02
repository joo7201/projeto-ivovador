<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'ERP Consultório') }} - {{ $title ?? '' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .sidebar { min-width: 220px; background: #2c3e50; color: #fff; min-height: 100vh; padding-top: 1rem; }
        .sidebar a { color: #bdc3c7; padding: 0.75rem 1.5rem; display: block; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: #34495e; }
        .sidebar a.active i { color: #3498db; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.08); }
        .status-badge { font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="wrapper d-flex">
        <nav class="sidebar">
            <div class="text-center mb-4 fw-bold text-white fs-5 px-3">
                <i class="bi bi-tooth me-2"></i> ERP Odonto
            </div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Pacientes
            </a>
            <a href="{{ route('dentists.index') }}" class="{{ request()->routeIs('dentists.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge me-2"></i> Dentistas
            </a>
            <a href="{{ route('appointments.index') }}" class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check me-2"></i> Agendamentos
            </a>
            <a href="{{ route('procedures.index') }}" class="{{ request()->routeIs('procedures.*') ? 'active' : '' }}">
                <i class="bi bi-tools me-2"></i> Procedimentos
            </a>
            <a href="{{ route('treatments.index') }}" class="{{ request()->routeIs('treatments.*') ? 'active' : '' }}">
                <i class="bi bi-journal-medical me-2"></i> Atendimentos
            </a>
        </nav>

        <div class="flex-grow-1">
            <nav class="navbar navbar-light bg-white border-bottom px-4 py-2">
                <span class="navbar-brand">{{ config('app.name', 'ERP Consultório Odontológico') }}</span>
                <form class="d-none d-md-inline-block">
                    <input type="text" class="form-control form-control-sm" placeholder="Buscar...">
                </form>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm ms-3"><i class="bi bi-house"></i> Início</a>
            </nav>

            <main class="container mt-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Erro:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{ $slot }}
            </main>

            <footer class="bg-white border-top py-3 mt-5">
                <div class="container text-center text-muted small">
                    ERP Consultório Odontológico &mdash; Atividade Prática &bull; Dados fictícios
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
