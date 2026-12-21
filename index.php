<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FaPub Kota Blitar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #4a6fa5;
            --bs-primary-rgb: 74, 111, 165;
        }
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            background-color: #f1f5f9 !important;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .navbar.bg-primary {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .hero-section {
            flex: 1;
            background: linear-gradient(rgba(15, 23, 42, 0.55), rgba(15, 23, 42, 0.55)), 
                        url('bg-blitar.jpg') no-repeat center center;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 20px;
        }
        .btn-primary {
            background-color: #4a6fa5 !important;
            border-color: #4a6fa5 !important;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #3a5a8a !important;
            border-color: #3a5a8a !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(74, 111, 165, 0.35);
        }
        .btn-light {
            border-radius: 8px;
            font-weight: 500;
            color: #0f172a !important;
            transition: all 0.2s ease;
        }
        .btn-light:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.25);
        }
        footer {
            background-color: #0f172a !important;
            color: #94a3b8 !important;
            border-top: none !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-geo-alt-fill"></i> FaPub Kota Blitar</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="peta.php">Peta Interaktif</a></li>
            <li class="nav-item"><a class="nav-link" href="data.php">Data Fasilitas</a></li>
        </ul>
    </div>
</nav>

<section class="hero-section">
    <div>
        <h1 class="display-4 fw-bold mb-3">WEBGIS Sebaran Fasilitas Publik Kota Blitar</h1>
        <p class="lead mb-4">Peta interaktif dan informasi sebaran fasilitas publik di Kota Blitar</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="peta.php" class="btn btn-light btn-lg px-4"><i class="bi bi-map"></i> Buka Peta</a>
            <a href="data.php" class="btn btn-primary btn-lg px-4 border-white"><i class="bi bi-table"></i> Lihat Data</a>
        </div>
    </div>
</section>

<footer class="text-center py-2">
    <small>&copy; 2026 FaPub Kota Blitar</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>