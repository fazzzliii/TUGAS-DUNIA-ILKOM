<?php
// Produk sama seperti di detail.php
$produk = [
    1 => ["nama" => "Casual Dress", "harga" => "250000"],
    2 => ["nama" => "T-Shirt Basic", "harga" => "120000"],
    3 => ["nama" => "Kemeja Pria", "harga" => "180000"],
    4 => ["nama" => "Hijab Instan", "harga" => "75000"]
];

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!isset($produk[$id])) {
    echo "<h2>Produk tidak ditemukan!</h2>";
    exit;
}

$data = $produk[$id];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beli <?= $data['nama']; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .card-header {
      background: #4e73df;
      color: white;
      border-radius: 20px 20px 0 0;
      text-align: center;
      padding: 25px;
    }
    .form-control {
      border-radius: 12px;
      padding-left: 40px;
    }
    .input-icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #6c757d;
    }
    .btn-success {
      border-radius: 30px;
      font-size: 1.1rem;
      padding: 12px;
    }
    .btn-secondary {
      border-radius: 30px;
      padding: 12px;
    }
    .produk-info {
      font-size: 1.1rem;
      background: #f8f9fa;
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 20px;
      text-align: center;
    }
    .produk-info span {
      font-weight: bold;
      color: #4e73df;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="card w-100" style="max-width: 600px;">
    <div class="card-header">
      <h2 class="mb-0"><i class="bi bi-bag-check"></i> Pesan Sekarang</h2>
    </div>
    <div class="card-body p-4">
      <div class="produk-info">
        Produk: <span><?= $data['nama']; ?></span> <br>
        Harga: <span>Rp <?= number_format($data['harga'], 0, ',', '.'); ?></span>
      </div>
      
      <form>
        <!-- Nama -->
        <div class="mb-3 position-relative">
          <i class="bi bi-person input-icon"></i>
          <input type="text" class="form-control" id="nama" placeholder="Nama Lengkap" required>
        </div>
        <!-- Alamat -->
        <div class="mb-3 position-relative">
          <i class="bi bi-geo-alt input-icon"></i>
          <textarea class="form-control" id="alamat" rows="3" placeholder="Alamat Lengkap" required></textarea>
        </div>
        <!-- Telepon -->
        <div class="mb-3 position-relative">
          <i class="bi bi-telephone input-icon"></i>
          <input type="text" class="form-control" id="telepon" placeholder="No. Telepon" required>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <button type="submit" class="btn btn-success w-50 me-2">
            <i class="bi bi-cart-check"></i> Pesan Sekarang
          </button>
          <a href="shop.html" class="btn btn-secondary w-50">
            <i class="bi bi-x-circle"></i> Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>