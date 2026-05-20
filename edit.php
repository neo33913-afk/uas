<?php
$conn = mysqli_connect("localhost", "root", "", "inventaris_db");

// Ambil data barang berdasarkan id_barang
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'");
$data = mysqli_fetch_array($query);

// Proses update jika form disubmit
if(isset($_POST['submit'])){
    $nama_barang    = $_POST['nama_barang'];
    $jumlah         = $_POST['jumlah'];
    $kondisi_barang = $_POST['kondisi_barang'];

    $update = mysqli_query($conn, "UPDATE barang SET 
        nama_barang='$nama_barang', 
        jumlah='$jumlah', 
        kondisi_barang='$kondisi_barang' 
        WHERE id_barang='$id'");

    if($update){
        echo "
        <script>
            alert('Data barang berhasil diperbarui');
            window.location='dashboard.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Gagal memperbarui data barang');
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Barang</title>
  <link rel="stylesheet" href="../asset/css/bootstrap.min.css">
  <link href="../asset/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<div class="container-fluid">
  <div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar" style="height: 125vh;">
      <h3>Inventaris</h3>
      <a href="dashboard.php"><i class="bi bi-house-door"></i> Dashboard</a>
      <a href="#"><i class="bi bi-box-seam"></i> Data Barang</a>
      <a href="#"><i class="bi bi-arrow-left-right"></i> Peminjaman</a>
      <a href="#"><i class="bi bi-person"></i> User</a>
    </div>

    <!-- CONTENT -->
    <div class="col-md-10 content">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h2>Edit Barang</h2>
          <p class="text-muted">Perbarui data barang inventaris</p>
        </div>
        <a href="dashboard.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
      </div>

      <div class="card card-box">
        <div class="card-body">

          <h4 class="mb-3">Form Edit Barang</h4>

          <form action="edit.php?id=<?= $id ?>" method="POST">
            <div class="row">

              <div class="col-md-4 mb-3">
                <label class="form-label">Nama Barang</label>
                <input 
                  type="text" 
                  class="form-control" 
                  name="nama_barang" 
                  value="<?= $data['nama_barang'] ?>" 
                  required
                >
              </div>

              <div class="col-md-3 mb-3">
                <label class="form-label">Jumlah</label>
                <input 
                  type="number" 
                  class="form-control" 
                  name="jumlah" 
                  value="<?= $data['jumlah'] ?>" 
                  min="1"
                  required
                >
              </div>

              <div class="col-md-3 mb-3">
                <label class="form-label">Kondisi Barang</label>
                <select class="form-select" name="kondisi_barang">
                  <option value="Baru"   <?= $data['kondisi_barang'] == 'Baru'  ? 'selected' : '' ?>>Baru</option>
                  <option value="Bekas"  <?= $data['kondisi_barang'] == 'Bekas' ? 'selected' : '' ?>>Bekas</option>
                </select>
              </div>

              <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-warning w-100" name="submit">
                  <i class="bi bi-pencil-square"></i> Simpan
                </button>
              </div>

            </div>
          </form>

        </div>
      </div>

    </div>
  </div>
</div>

<script src="../asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>