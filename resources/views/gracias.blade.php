<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gracias por participar | CECyTE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: grid; place-items: center; background: #f3f6fb; }
        .thanks-card { width: min(100% - 2rem, 620px); border: 0; border-radius: 1.25rem; }
        .success-icon { width: 4.5rem; height: 4.5rem; display: grid; place-items: center; margin: 0 auto 1.25rem; border-radius: 50%; background: #d1e7dd; color: #146c43; font-size: 2rem; }
    </style>
</head>
<body>
<main class="card thanks-card shadow-sm">
    <div class="card-body text-center p-4 p-md-5">
        <div class="success-icon" aria-hidden="true"><i class="bi bi-check-lg"></i></div>
        <h1 class="h3 fw-bold mb-3">¡Gracias por participar!</h1>
        <p class="text-secondary mb-4">Tus respuestas se registraron correctamente. Tu opinión ayuda a mejorar la calidad educativa y los servicios del CECyTE.</p>
        <a href="{{ route('index') }}" class="btn btn-primary px-4">Volver al inicio</a>
    </div>
</main>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>