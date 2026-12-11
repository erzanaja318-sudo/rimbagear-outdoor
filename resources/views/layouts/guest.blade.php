<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'RimbaGear Outdoor') }} - Autentikasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1B4332 0%, #2D6A4F 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .auth-card {
            width: 100%;
            max-width: 460px;
            border: none;
            border-radius: 1rem;
        }
        .btn-rimba {
            background-color: #2D6A4F;
            border-color: #2D6A4F;
            color: #fff;
        }
        .btn-rimba:hover {
            background-color: #1B4332;
            border-color: #1B4332;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="card auth-card shadow-lg">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <a href="{{ route('katalog.index') }}" class="text-decoration-none">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success mb-2" style="width: 56px; height: 56px;">
                        <i class="bi bi-tree-fill fs-3"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-0">RimbaGear Outdoor</h4>
                </a>
                <p class="text-muted small mb-0">Toko Peralatan Camping &amp; Petualangan</p>
            </div>

            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
