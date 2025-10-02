<?php
// Daftar produk (contoh, bisa kamu pindah ke database)
$produk = [
    1 => [
        "nama" => "Casual Dress",
        "harga" => "250000",
        "gambar" => "img/baju-1.jpeg",
        "deskripsi" => "Dress casual dengan bahan nyaman dipakai sehari-hari. Cocok untuk hangout, acara santai, maupun kerja."
    ],
    2 => [
        "nama" => "T-Shirt Basic",
        "harga" => "120000",
        "gambar" => "img/baju-2.jpeg",
        "deskripsi" => "Kaos basic berbahan katun, adem dan nyaman dipakai sehari-hari."
    ],
    3 => [
        "nama" => "Kemeja Pria",
        "harga" => "180000",
        "gambar" => "img/baju-3.jpeg",
        "deskripsi" => "Kemeja pria lengan panjang dengan desain formal dan bahan berkualitas."
    ],
    4 => [
        "nama" => "Hijab Instan",
        "harga" => "75000",
        "gambar" => "img/baju-4.jpeg",
        "deskripsi" => "Hijab instan praktis, mudah dipakai, cocok untuk sehari-hari."
    ]
];

// Ambil id dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Cek apakah produk ada
if (!isset($produk[$id])) {
    echo "<h2 class='text-center mt-5'>Produk tidak ditemukan!</h2>";
    exit;
}

$data = $produk[$id];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Produk - <?= $data['nama']; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { background: #f8f9fa; }
    .product-img { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .btn-lg { padding: 10px 25px; border-radius: 30px; }
    .rating i { color: #ffc107; }
    .comment-box { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .comment { border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
  </style>
</head>
<body>

<div class="container py-4">
  <!-- Breadcrumb -->
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.html">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= $data['nama']; ?></li>
    </ol>
  </nav>

  <!-- Card Detail Produk -->
  <div class="card border-0 shadow-lg rounded-4 mb-5">
    <div class="row g-0">
      <div class="col-md-6">
        <img src="<?= $data['gambar']; ?>" class="img-fluid product-img" alt="<?= $data['nama']; ?>">
      </div>
      <div class="col-md-6 p-4">
        <h2 class="fw-bold"><?= $data['nama']; ?></h2>
        <div class="rating mb-2">
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-fill"></i>
          <i class="bi bi-star-half"></i>
          <small class="text-muted">(120 Ulasan)</small>
        </div>
        <p class="text-primary fs-3 fw-semibold">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></p>
        <p class="mb-4"><?= $data['deskripsi']; ?></p>

        <div class="d-flex gap-3">
          <a href="beli.php?id=<?= $id; ?>" class="btn btn-primary btn-lg">
            <i class="bi bi-cart"></i> Beli Sekarang
          </a>
          <a href="shop.html" class="btn btn-outline-secondary btn-lg">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Komentar -->
  <div class="comment-box">
    <h4 class="mb-3">Komentar Produk</h4>

    <!-- Daftar Komentar Dummy -->
    <div class="comment">
      <strong>Ayu Pratiwi</strong> <span class="text-muted small">- 2 hari lalu</span>
      <p>Bajunya bagus, bahan adem banget dipakai. Worth it dengan harga segini.</p>
    </div>
    <div class="comment">
      <strong>Rizky</strong> <span class="text-muted small">- 5 hari lalu</span>
      <p>Pengiriman cepat, kualitas sesuai deskripsi. Mantap!</p>
    </div>

    <!-- Form Tambah Komentar -->
    <form class="mt-4">
      <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" required>
      </div>
      <div class="mb-3">
        <label for="isi" class="form-label">Komentar</label>
        <textarea class="form-control" id="isi" rows="3" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-send"></i> Kirim Komentar
      </button>
    </form>
  </div>
</div>

</body>
</html>