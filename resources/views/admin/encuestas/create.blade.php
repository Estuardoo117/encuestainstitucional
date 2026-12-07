<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nueva encuesta | CECyTE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar bg-white border-bottom">
    <div class="container">
        <a href="{{ route('admin.encuestas.index') }}" class="navbar-brand fw-bold text-primary">CECyTE</a>
        <a href="{{ route('admin.encuestas.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
    </div>
</nav>
<main class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 fw-bold mb-2">Registrar nueva encuesta</h1>
                    <p class="text-secondary mb-4">Escribe el año al que corresponderá esta encuesta institucional.</p>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.encuestas.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="anio" class="form-label fw-semibold">Año</label>
                            <input type="number" min="2020" max="2100" id="anio" name="anio" value="{{ old('anio') }}" class="form-control form-control-lg" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Guardar encuesta</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>