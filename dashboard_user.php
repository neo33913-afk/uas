<?php
session_start();
if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

// Ambil data user yang login
$id_user_login = $_SESSION['id_user'];
$nama_user = $_SESSION['nama_user'] ?? 'User';

$conn = mysqli_connect("localhost", "root", "", "inventaris_db");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Dashboard User - Inventaris</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../asset/css/bootstrap.min.css">
  <link href="../asset/css/style.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    .sidebar {
      background-color: #2c3e50;
      color: white;
      padding: 20px;
      min-height: 100vh;
    }
    .sidebar h3 {
      color: white;
      margin-bottom: 30px;
    }
    .sidebar a {
      color: #ecf0f1;
      display: block;
      padding: 10px;
      text-decoration: none;
      margin-bottom: 10px;
      border-radius: 5px;
      transition: all 0.3s;
      cursor: pointer;
    }
    .sidebar a:hover {
      background-color: #34495e;
    }
    .card-box {
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }
    .card-box:hover {
      transform: translateY(-5px);
    }
  </style>
</head>

<body>

<div class="container-fluid">
  <div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar">
      <h3><i class="bi bi-box-seam"></i> Inventaris</h3>

      <a href="#" onclick="showDashboard()">
        <i class="bi bi-house-door"></i> Dashboard
      </a>
      <a href="#" onclick="showPeminjamanSaya()">
        <i class="bi bi-clock-history"></i> Peminjaman Saya
      </a>
      <hr style="border-color: #34495e">
      <a href="#">
        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($nama_user) ?>
      </a>
    </div>

    <!-- CONTENT -->
    <div class="col-md-10 content">

      <!-- HEADER -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h2>Dashboard User</h2>
          <p class="text-muted">
            Selamat datang, <strong><?= htmlspecialchars($nama_user) ?></strong>! Silakan pinjam barang yang tersedia.
          </p>
        </div>

        <button class="btn btn-danger" onclick="window.location='logout.php'">
          <i class="bi bi-box-arrow-right"></i>
          Logout
        </button>
      </div>

      <!-- NOTIFIKASI -->
      <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($_GET['success']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($_GET['error']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- SECTION DASHBOARD -->
      <div id="dashboardSection">

        <!-- STATISTIK CARD -->
        <div class="row mb-4">

          <div class="col-md-4">
            <div class="card card-box p-3 bg-primary text-white">
              <h5><i class="bi bi-box"></i> Total Barang</h5>
              <h2>
                <?php
                $total_barang = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(jumlah) as total FROM barang"));
                echo $total_barang['total'] ?? 0;
                ?>
              </h2>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card card-box p-3 bg-warning text-dark">
              <h5><i class="bi bi-cart-check"></i> Total Dipinjam</h5>
              <h2>
                <?php
                // Hapus WHERE status karena kolom status tidak ada
                $total_dipinjam = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(jumlah_pinjam) as total FROM peminjaman"));
                echo $total_dipinjam['total'] ?? 0;
                ?>
              </h2>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card card-box p-3 bg-success text-white">
              <h5><i class="bi bi-check-circle"></i> Peminjaman Saya</h5>
              <h2>
                <?php
                $peminjaman_saya = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE id_user = $id_user_login"));
                echo $peminjaman_saya['total'] ?? 0;
                ?>
              </h2>
            </div>
          </div>

        </div>

        <!-- TABEL BARANG TERSEDIA -->
        <div class="card card-box">
          <div class="card-body">

            <h4 class="mb-3">
              <i class="bi bi-boxes"></i> Daftar Barang Tersedia
            </h4>

            <div class="table-responsive">
              <table class="table table-bordered table-hover" id="tabelBarang">

                <thead class="table-primary">
                  <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Tersedia</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  <?php
                  $no = 1;
                  $query = mysqli_query($conn, "SELECT * FROM barang WHERE jumlah > 0 ORDER BY nama_barang");
                  if(mysqli_num_rows($query) == 0){
                    echo "<tr><td colspan='5' class='text-center text-muted'>Tidak ada barang yang tersedia</td></tr>";
                  }
                  while($data = mysqli_fetch_array($query)){
                  ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['nama_barang']); ?></td>
                    <td>
                      <span class="badge bg-info"><?= $data['jumlah']; ?> unit</span>
                    </td>
                    <td>
                      <?php if($data['kondisi_barang'] == "Baru"): ?>
                        <span class='badge bg-success'>Baru</span>
                      <?php else: ?>
                        <span class='badge bg-warning text-dark'>Bekas</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <button 
                        class="btn btn-primary btn-sm"
                        onclick="openPinjamModal(<?= $data['id_barang'] ?>, '<?= addslashes($data['nama_barang']) ?>', <?= $data['jumlah'] ?>)"
                      >
                        <i class="bi bi-cart-plus"></i> Pinjam
                      </button>
                    </td>
                  </tr>
                  <?php } ?>
                </tbody>

              </table>
            </div>

          </div>
        </div>

      </div>

      <!-- PEMINJAMAN SAYA (hidden by default) -->
      <div id="peminjamanSayaSection" class="card card-box mt-4" style="display: none;">
        <div class="card-body">

          <h4 class="mb-3">
            <i class="bi bi-clock-history"></i> Riwayat Peminjaman Saya
          </h4>

          <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover align-middle">

              <thead class="table-dark">
                <tr>
                  <th>No</th>
                  <th>Nama Barang</th>
                  <th>Jumlah Pinjam</th>
                  <th>Tanggal Pinjam</th>
                  <th>Aksi</th>
                </tr>
              </thead>

              <tbody>
                <?php
                $no_p = 1;
                $query_pinjam = mysqli_query($conn, "
                  SELECT p.*, b.nama_barang, b.kondisi_barang
                  FROM peminjaman p 
                  LEFT JOIN barang b ON p.id_barang = b.id_barang
                  WHERE p.id_user = $id_user_login
                  ORDER BY p.tanggal_pinjam DESC
                ");

                if(mysqli_num_rows($query_pinjam) == 0){
                  echo "<tr><td colspan='5' class='text-center text-muted py-3'>
                          <i class='bi bi-inbox'></i> Belum ada riwayat peminjaman
                        </td></tr>";
                }

                while($p = mysqli_fetch_array($query_pinjam)){
                ?>
                <tr>
                  <td><?= $no_p++ ?></td>
                  <td><?= htmlspecialchars($p['nama_barang']) ?></td>
                  <td><?= $p['jumlah_pinjam'] ?> unit</td>
                  <td><?= date('d M Y H:i', strtotime($p['tanggal_pinjam'])) ?></td>
                  <td>
                    <button 
                      class="btn btn-danger btn-sm"
                      onclick="returnBarang(<?= $p['id_pinjam'] ?>, <?= $p['id_barang'] ?>, <?= $p['jumlah_pinjam'] ?>)"
                    >
                      <i class="bi bi-arrow-return-left"></i> Kembalikan
                    </button>
                  </td>
                </tr>
                <?php } ?>
              </tbody>

            </table>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- MODAL PINJAM BARANG -->
<div class="modal fade" id="pinjamModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-cart-plus"></i> Form Peminjaman Barang
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="proses_pinjam.php" method="POST">
        <div class="modal-body">
          <input type="hidden" name="id_barang" id="modal_id_barang">
          <input type="hidden" name="id_user" value="<?= $id_user_login ?>">
          
          <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="modal_nama_barang" readonly>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Jumlah Tersedia</label>
            <input type="text" class="form-control" id="modal_stok" readonly>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Jumlah yang Akan Dipinjam *</label>
            <input type="number" class="form-control" name="jumlah_pinjam" id="jumlah_pinjam" required min="1">
            <small class="text-muted">Maksimal peminjaman sesuai stok yang tersedia</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> Konfirmasi Pinjam
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="../asset/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Pastikan DOM sudah loaded sebelum menjalankan script
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - Modal siap digunakan');
    
    // Cek apakah modal element ada
    const modalElement = document.getElementById('pinjamModal');
    if (!modalElement) {
        console.error('Modal element tidak ditemukan!');
        return;
    }
    
    // Inisialisasi modal Bootstrap
    let pinjamModal;
    try {
        pinjamModal = new bootstrap.Modal(modalElement);
        console.log('Modal berhasil diinisialisasi');
    } catch(e) {
        console.error('Error inisialisasi modal:', e);
    }
    
    // Fungsi untuk membuka modal pinjam
    window.openPinjamModal = function(id_barang, nama_barang, stok) {
        console.log('openPinjamModal dipanggil', id_barang, nama_barang, stok);
        
        // Isi data ke modal
        document.getElementById('modal_id_barang').value = id_barang;
        document.getElementById('modal_nama_barang').value = nama_barang;
        document.getElementById('modal_stok').value = stok + ' unit';
        
        const jumlahInput = document.getElementById('jumlah_pinjam');
        jumlahInput.max = stok;
        jumlahInput.value = 1;
        jumlahInput.min = 1;
        
        // Tampilkan modal
        if (pinjamModal) {
            pinjamModal.show();
        } else {
            alert('Error: Modal tidak bisa ditampilkan');
        }
    };
    
    // Fungsi untuk menampilkan dashboard
    window.showDashboard = function() {
        document.getElementById('dashboardSection').style.display = 'block';
        document.getElementById('peminjamanSayaSection').style.display = 'none';
    };
    
    // Fungsi untuk menampilkan peminjaman saya
    window.showPeminjamanSaya = function() {
        document.getElementById('dashboardSection').style.display = 'none';
        document.getElementById('peminjamanSayaSection').style.display = 'block';
    };
    
    // Fungsi untuk mengembalikan barang
    window.returnBarang = function(id_pinjam, id_barang, jumlah) {
        if(confirm('Yakin ingin mengembalikan barang ini?')) {
            window.location.href = 'kembalikan_barang.php?id_pinjam=' + id_pinjam + '&id_barang=' + id_barang + '&jumlah=' + jumlah;
        }
    };
    
    // Validasi jumlah pinjam
    const jumlahPinjamInput = document.getElementById('jumlah_pinjam');
    if (jumlahPinjamInput) {
        jumlahPinjamInput.addEventListener('change', function() {
            let max = parseInt(this.max);
            let value = parseInt(this.value);
            if(value > max) {
                alert('Jumlah pinjam tidak boleh melebihi stok yang tersedia!');
                this.value = max;
            }
            if(value < 1) {
                this.value = 1;
            }
        });
    }
});

// Debug: cek apakah Bootstrap tersedia
console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
console.log('Modal class:', typeof bootstrap.Modal);
</script>
</body>
</html>