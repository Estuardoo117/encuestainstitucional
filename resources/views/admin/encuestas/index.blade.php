<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel administrativo | CECyTE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f4f6fa; color: #263445; }
        .navbar-brand { letter-spacing: .02em; }
        .stat-card { border: 0; border-radius: 1rem; }
        .table thead th { white-space: nowrap; }
        .action-buttons { display: flex; justify-content: flex-end; gap: .35rem; flex-wrap: wrap; }
        @media (max-width: 575.98px) {
            .page-heading { align-items: stretch !important; gap: 1rem; }
            .page-heading .btn { width: 100%; }
            .table-responsive { font-size: .875rem; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
    <div class="container">
        <a href="{{ route('admin.encuestas.index') }}" class="navbar-brand fw-bold text-primary">
            <i class="bi bi-bar-chart-fill me-2"></i>CECyTE
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu" aria-controls="adminMenu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a href="{{ route('admin.encuestas.index') }}" class="nav-link active">Encuestas</a></li>
            </ul>
            @auth
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted">{{ Auth::user()->email }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4 py-md-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center page-heading mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Panel administrativo</h1>
            <p class="text-secondary mb-0">Administración de encuestas institucionales</p>
        </div>
        <a href="{{ route('admin.encuestas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Nueva encuesta
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100"><div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div><p class="text-secondary mb-1">Total de encuestas</p><h2 class="h3 fw-bold mb-0">{{ $encuestas->count() }}</h2></div>
                <span class="rounded-circle bg-primary-subtle text-primary p-3"><i class="bi bi-clipboard-data fs-3"></i></span>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100"><div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div><p class="text-secondary mb-1">Encuestas activas</p><h2 class="h3 fw-bold text-success mb-0">{{ $encuestas->where('estado', true)->count() }}</h2></div>
                <span class="rounded-circle bg-success-subtle text-success p-3"><i class="bi bi-check-circle fs-3"></i></span>
            </div></div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100"><div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div><p class="text-secondary mb-1">Encuestas cerradas</p><h2 class="h3 fw-bold text-secondary mb-0">{{ $encuestas->where('estado', false)->count() }}</h2></div>
                <span class="rounded-circle bg-secondary-subtle text-secondary p-3"><i class="bi bi-lock fs-3"></i></span>
            </div></div>
        </div>
    </div>

    <section class="card border-0 shadow-sm">
        <div class="card-header bg-white p-3 p-md-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h2 class="h5 fw-bold mb-1"><i class="bi bi-list-check me-2"></i>Encuestas registradas</h2>
                <small class="text-secondary">Consulta y administra las encuestas institucionales</small>
            </div>
            <span class="badge text-bg-primary align-self-start align-self-sm-center">{{ $encuestas->count() }} registros</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th class="px-3 px-md-4">#</th><th>Año</th><th>Estado</th><th class="text-end px-3 px-md-4">Acciones</th></tr>
                </thead>
                <tbody>
                    @forelse ($encuestas as $encuesta)
                        <tr>
                            <td class="px-3 px-md-4 fw-semibold">{{ $encuesta->id }}</td>
                            <td class="fw-semibold">{{ $encuesta->anio }}</td>
                            <td>
                                @if ($encuesta->estado)
                                    <span class="badge rounded-pill text-bg-success"><i class="bi bi-check-circle me-1"></i>Activa</span>
                                @else
                                    <span class="badge rounded-pill text-bg-secondary"><i class="bi bi-lock me-1"></i>Cerrada</span>
                                @endif
                            </td>
                            <td class="text-end px-3 px-md-4">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.encuestas.show', $encuesta) }}" class="btn btn-sm btn-outline-primary" title="Ver" aria-label="Ver encuesta"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.encuestas.edit', $encuesta) }}" class="btn btn-sm btn-outline-warning" title="Editar" aria-label="Editar encuesta"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.encuestas.destroy', $encuesta) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar esta encuesta?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar" aria-label="Eliminar encuesta"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-5">
                            <i class="bi bi-clipboard-x display-5 text-secondary"></i>
                            <p class="fw-semibold mt-3 mb-1">No existen encuestas registradas</p>
                            <p class="text-secondary small mb-0">Cuando registres una encuesta aparecerá en esta tabla.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>