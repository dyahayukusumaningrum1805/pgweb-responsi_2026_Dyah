<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_fasilitas']);
    $kat    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kec    = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $lat    = $_POST['latitude'];
    $lng    = $_POST['longitude'];

    mysqli_query($conn, "INSERT INTO fasilitas_publik (nama_fasilitas, kategori, kecamatan, alamat, latitude, longitude) VALUES ('$nama', '$kat', '$kec', '$alamat', '$lat', '$lng')");
    header("Location: data.php");
    exit;
}

if (isset($_POST['update'])) {
    $id     = intval($_POST['id']);
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_fasilitas']);
    $kat    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $kec    = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $lat    = $_POST['latitude'];
    $lng    = $_POST['longitude'];

    mysqli_query($conn, "UPDATE fasilitas_publik SET nama_fasilitas='$nama', kategori='$kat', kecamatan='$kec', alamat='$alamat', latitude='$lat', longitude='$lng' WHERE id='$id'");
    header("Location: data.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM fasilitas_publik ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Fasilitas - FaPub Kota Blitar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #2563eb;
            --bs-primary-rgb: 37, 99, 235;
        }
        body {
            background-color: #f1f5f9 !important;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }
        .navbar.bg-primary {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .btn-primary {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }
        .btn-warning {
            background-color: #e0f2fe !important;
            border-color: #bae6fd !important;
            color: #0369a1 !important;
            border-radius: 6px;
            font-weight: 500;
        }
        .btn-warning:hover {
            background-color: #bae6fd !important;
            color: #0c4a6e !important;
        }
        .card {
            border-radius: 12px !important;
            border: 1px solid #e2e8f0 !important;
        }
        .table thead.table-primary th {
            background-color: #0f172a !important;
            color: #ffffff !important;
            border-color: #1e293b !important;
            font-weight: 600;
            padding: 12px 14px;
        }
        .badge.bg-info {
            background-color: #dbeafe !important;
            color: #1e40af !important;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 6px;
        }
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.15);
        }
        .modal-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-geo-alt-fill"></i> FaPub Kota Blitar</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="peta.php">Peta Interaktif</a></li>
            <li class="nav-item"><a class="nav-link active" href="data.php">Data Fasilitas</a></li>
        </ul>
    </div>
</nav>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0" style="color: #0f172a;">Data Fasilitas Publik Kota Blitar</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-circle"></i> Tambah Data</button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Fasilitas</th>
                        <th>Kategori</th>
                        <th>Kecamatan</th>
                        <th>Alamat</th>
                        <th>Koordinat (Lat, Lng)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama_fasilitas']); ?></td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($row['kategori']); ?></span></td>
                        <td><?= htmlspecialchars($row['kecamatan']); ?></td>
                        <td><?= htmlspecialchars($row['alamat']); ?></td>
                        <td><small class="text-muted"><?= $row['latitude']; ?>, <?= $row['longitude']; ?></small></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning btn-edit"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEdit"
                                data-id="<?= $row['id']; ?>"
                                data-nama="<?= htmlspecialchars($row['nama_fasilitas']); ?>"
                                data-kategori="<?= htmlspecialchars($row['kategori']); ?>"
                                data-kecamatan="<?= htmlspecialchars($row['kecamatan']); ?>"
                                data-alamat="<?= htmlspecialchars($row['alamat']); ?>"
                                data-lat="<?= $row['latitude']; ?>"
                                data-lng="<?= $row['longitude']; ?>">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Fasilitas Publik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit-id">
                <div class="mb-2">
                    <label class="form-label">Nama Fasilitas</label>
                    <input type="text" name="nama_fasilitas" id="edit-nama" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" id="edit-kategori" class="form-select" required>
                        <option value="Kesehatan">Kesehatan</option>
                        <option value="Pemerintahan">Pemerintahan</option>
                        <option value="Pendidikan">Pendidikan</option>
                        <option value="Transportasi">Transportasi</option>
                        <option value="Ruang Publik">Ruang Publik</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Kecamatan</label>
                    <select name="kecamatan" id="edit-kecamatan" class="form-select" required>
                        <option value="Kepanjenkidul">Kepanjenkidul</option>
                        <option value="Sananwetan">Sananwetan</option>
                        <option value="Sukorejo">Sukorejo</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" id="edit-alamat" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-2">
                        <label class="form-label">Latitude</label>
                        <input type="number" step="any" name="latitude" id="edit-lat" class="form-control" required>
                    </div>
                    <div class="col-6 mb-2">
                        <label class="form-label">Longitude</label>
                        <input type="number" step="any" name="longitude" id="edit-lng" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Fasilitas Publik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Nama Fasilitas</label>
                    <input type="text" name="nama_fasilitas" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="Kesehatan">Kesehatan</option>
                        <option value="Pemerintahan">Pemerintahan</option>
                        <option value="Pendidikan">Pendidikan</option>
                        <option value="Transportasi">Transportasi</option>
                        <option value="Ruang Publik">Ruang Publik</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Kecamatan</label>
                    <select name="kecamatan" class="form-select" required>
                        <option value="Kepanjenkidul">Kepanjenkidul</option>
                        <option value="Sananwetan">Sananwetan</option>
                        <option value="Sukorejo">Sukorejo</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-2">
                        <label class="form-label">Latitude</label>
                        <input type="number" step="any" name="latitude" class="form-control" placeholder="-8.0983" required>
                    </div>
                    <div class="col-6 mb-2">
                        <label class="form-label">Longitude</label>
                        <input type="number" step="any" name="longitude" class="form-control" placeholder="112.1681" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.btn-edit').forEach(function(button) {
        button.addEventListener('click', function() {
            document.getElementById('edit-id').value = this.dataset.id;
            document.getElementById('edit-nama').value = this.dataset.nama;
            document.getElementById('edit-kategori').value = this.dataset.kategori;
            document.getElementById('edit-kecamatan').value = this.dataset.kecamatan;
            document.getElementById('edit-alamat').value = this.dataset.alamat;
            document.getElementById('edit-lat').value = this.dataset.lat;
            document.getElementById('edit-lng').value = this.dataset.lng;
        });
    });
</script>
</body>
</html>