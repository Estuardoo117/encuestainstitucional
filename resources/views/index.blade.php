<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Encuesta de satisfacción | CECyTE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fb; color: #243247; }
        .hero { background: linear-gradient(135deg, #102b4e, #1769aa); }
        .hero .container { max-width: 1100px; }
        .survey-card { border: 0; border-radius: 1.25rem; box-shadow: 0 1rem 2.5rem rgba(20, 45, 75, .12); }
        .question-number { width: 2.5rem; height: 2.5rem; flex: 0 0 2.5rem; display: inline-flex; align-items: center; justify-content: center; border-radius: .75rem; background: #e8f1ff; color: #0d6efd; font-weight: 700; }
        .btn-survey { background: #0d6efd; border-color: #0d6efd; color: #fff; }
        .btn-survey:hover { background: #0a58ca; border-color: #0a58ca; color: #fff; }
        .form-select { min-height: 48px; }
        @media (max-width: 575.98px) {
            .hero { padding-top: 2.5rem !important; padding-bottom: 3.5rem !important; }
            .hero h1 { font-size: 2rem; }
            .survey-card .card-body { padding: 1.25rem !important; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a href="{{ url('/') }}" class="navbar-brand fw-bold text-primary">CECyTE</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="{{ url('/') }}" class="nav-link active">Inicio</a></li>
                @guest
                    <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Iniciar sesión</a></li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<header class="hero text-white py-5">
    <div class="container py-lg-4 text-center">
        <span class="badge rounded-pill bg-light text-primary px-3 py-2 mb-3">Participación estudiantil</span>
        <h1 class="display-5 fw-bold mb-3">Tu opinión transforma</h1>
        <p class="lead text-white-50 mx-auto mb-0" style="max-width: 760px">
            Ayúdanos a conocer tu experiencia dentro de nuestra institución. Tus respuestas nos permitirán identificar áreas de oportunidad y mejorar la calidad educativa y los servicios del CECyTE.
        </p>
    </div>
</header>

<main class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-9">
            <section class="card survey-card">
                <div class="card-body p-4 p-md-5">
                    <h2 class="h3 fw-bold mb-2">Encuesta de satisfacción</h2>
                    <p class="text-secondary mb-4">Selecciona la respuesta que mejor represente tu opinión. Todas las preguntas son obligatorias.</p>

                    @if (session('error'))
                        <div class="alert alert-warning" role="alert">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <strong>Revisa tus respuestas:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (isset($encuesta) && $encuesta)
                        <form action="{{ route('encuesta.store') }}" method="POST">
                            @csrf

                            <div class="py-4 border-bottom">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <span class="question-number">01</span>
                                    <label for="p1" class="fw-semibold pt-2">¿Qué tan satisfecho estás con la calidad educativa?</label>
                                </div>
                                <select id="p1" name="p1" class="form-select" required>
                                    <option value="">Selecciona una respuesta</option>
                                    @foreach (['Excelente', 'Buena', 'Regular', 'Mala'] as $opcion)
                                        <option value="{{ $opcion }}" @selected(old('p1') === $opcion)>{{ $opcion }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="py-4 border-bottom">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <span class="question-number">02</span>
                                    <label for="p2" class="fw-semibold pt-2">¿Cómo calificas el desempeño de los docentes?</label>
                                </div>
                                <select id="p2" name="p2" class="form-select" required>
                                    <option value="">Selecciona una respuesta</option>
                                    @foreach (['Excelente', 'Buena', 'Regular', 'Mala'] as $opcion)
                                        <option value="{{ $opcion }}" @selected(old('p2') === $opcion)>{{ $opcion }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="py-4 border-bottom">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <span class="question-number">03</span>
                                    <label for="p3" class="fw-semibold pt-2">¿Cómo calificas las instalaciones?</label>
                                </div>
                                <select id="p3" name="p3" class="form-select" required>
                                    <option value="">Selecciona una respuesta</option>
                                    @foreach (['Excelente', 'Buena', 'Regular', 'Mala'] as $opcion)
                                        <option value="{{ $opcion }}" @selected(old('p3') === $opcion)>{{ $opcion }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="py-4 border-bottom">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <span class="question-number">04</span>
                                    <label for="p4" class="fw-semibold pt-2">¿Qué tan satisfecho estás con los laboratorios?</label>
                                </div>
                                <select id="p4" name="p4" class="form-select" required>
                                    <option value="">Selecciona una respuesta</option>
                                    @foreach (['Muy satisfecho', 'Satisfecho', 'Poco satisfecho', 'Insatisfecho'] as $opcion)
                                        <option value="{{ $opcion }}" @selected(old('p4') === $opcion)>{{ $opcion }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="py-4 border-bottom">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <span class="question-number">05</span>
                                    <label for="p5" class="fw-semibold pt-2">¿La atención administrativa es adecuada?</label>
                                </div>
                                <select id="p5" name="p5" class="form-select" required>
                                    <option value="">Selecciona una respuesta</option>
                                    @foreach (['Si', 'Parcialmente', 'No'] as $opcion)
                                        <option value="{{ $opcion }}" @selected(old('p5') === $opcion)>{{ $opcion }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="py-4 border-bottom">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <span class="question-number">06</span>
                                    <label for="p6" class="fw-semibold pt-2">¿Te sientes seguro dentro de la institución?</label>
                                </div>
                                <select id="p6" name="p6" class="form-select" required>
                                    <option value="">Selecciona una respuesta</option>
                                    @foreach (['Si', 'No'] as $opcion)
                                        <option value="{{ $opcion }}" @selected(old('p6') === $opcion)>{{ $opcion }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="py-4 border-bottom">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <span class="question-number">07</span>
                                    <label for="p7" class="fw-semibold pt-2">¿Recomendarías estudiar en el CECyTE?</label>
                                </div>
                                <select id="p7" name="p7" class="form-select" required>
                                    <option value="">Selecciona una respuesta</option>
                                    @foreach (['Definitivamente si', 'Probablemente si', 'Probablemente no', 'Definitivamente no'] as $opcion)
                                        <option value="{{ $opcion }}" @selected(old('p7') === $opcion)>{{ $opcion }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="py-4">
                                <div class="d-flex gap-3 align-items-start mb-3">
                                    <span class="question-number">08</span>
                                    <label for="p8" class="fw-semibold pt-2">¿Las actividades extracurriculares son suficientes?</label>
                                </div>
                                <select id="p8" name="p8" class="form-select" required>
                                    <option value="">Selecciona una respuesta</option>
                                    @foreach (['Si', 'No', 'No estoy seguro'] as $opcion)
                                        <option value="{{ $opcion }}" @selected(old('p8') === $opcion)>{{ $opcion }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="text-center pt-3">
                                <button type="submit" class="btn btn-survey btn-lg rounded-3 px-5 fw-semibold w-100 w-sm-auto">Enviar mis respuestas</button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-info mb-0" role="status">
                            En este momento no hay una encuesta activa. Vuelve a intentarlo más tarde.
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</main>

<footer class="text-center text-secondary py-4">
    <small>CECyTE · Encuesta de satisfacción institucional</small>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>