<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalle de encuesta | CECyTE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .detail-card { border: 0; border-radius: 1rem; }
    </style>
</head>
<body>
<nav class="navbar bg-white border-bottom shadow-sm">
    <div class="container">
        <a href="{{ route('admin.encuestas.index') }}" class="navbar-brand fw-bold text-primary">CECyTE</a>
        <a href="{{ route('admin.encuestas.index') }}" class="btn btn-outline-secondary btn-sm">Volver al panel</a>
    </div>
</nav>
<main class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <section class="card detail-card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 fw-bold mb-1">Información de la encuesta</h1>
                    <p class="text-secondary mb-4">Detalles del registro institucional</p>
                    <dl class="row mb-0">
                        <dt class="col-sm-4 py-2">Identificador</dt>
                        <dd class="col-sm-8 py-2">{{ $encuesta->id }}</dd>
                        <dt class="col-sm-4 py-2">Año</dt>
                        <dd class="col-sm-8 py-2">{{ $encuesta->anio }}</dd>
                        <dt class="col-sm-4 py-2">Estado</dt>
                        <dd class="col-sm-8 py-2">
                            @if ($encuesta->estado)
                                <span class="badge text-bg-success">Activa</span>
                            @else
                                <span class="badge text-bg-secondary">Cerrada</span>
                            @endif
                        </dd>
                        <dt class="col-sm-4 py-2">Fecha de registro</dt>
                        <dd class="col-sm-8 py-2">{{ optional($encuesta->created_at)->format('d/m/Y H:i') ?? 'No disponible' }}</dd>
                        <dt class="col-sm-4 py-2">Respuestas recibidas</dt>
                        <dd class="col-sm-8 py-2">{{ $encuesta->respuestas()->count() }}</dd>
                    </dl>
                    <div class="mt-4">
                        <a href="{{ route('admin.encuestas.index') }}" class="btn btn-primary">Regresar al panel</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>