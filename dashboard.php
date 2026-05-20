<?php
session_start();
if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "inventaris_db");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Dashboard Inventaris</title>

  <!-- Bootstrap CSS -->
   <link rel="stylesheet" href="../asset/css/bootstrap.min.css">
  <link href="../asset/css/style.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  
</head>

<body>

<div class="container-fluid">
  <div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar" style="height: 125vh;">
      <h3>Inventaris</h3>

      <a href="#">
        <i class="bi bi-house-door"></i> Dashboard
      </a>
      <a href="#">
        <i class="bi bi-person"></i> Admin
      </a>
    </div>

    <!-- CONTENT -->
    <div class="col-md-10 content">

     <!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h2>Dashboard Inventaris</h2>
    <p class="text-muted">
      Kelola data barang dan peminjaman
    </p>
  </div>

  <button class="btn btn-primary" onclick="window.location='logout.php'">
    <i class="bi bi-box-arrow-right"></i>
    Logout
  </button>
</div>

<!-- CARD STATISTIK -->
<div class="row mb-4">

  <!-- Card 1: Total Barang -->
  <div class="col-md-4">
    <div class="card card-box p-3 bg-primary text-white">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h5><i class="bi bi-box"></i> Total Barang</h5>
          <h2>
            <?php
            $query_total_barang = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM barang");
            $total_barang = mysqli_fetch_assoc($query_total_barang);
            echo $total_barang['total'] ?? 0;
            ?>
          </h2>
          <small>unit barang</small>
        </div>
        <i class="bi bi-box-seam fs-1 opacity-50"></i>
      </div>
    </div>
  </div>

  <!-- Card 2: Barang Dipinjam -->
  <div class="col-md-4">
    <div class="card card-box p-3 bg-warning text-dark">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h5><i class="bi bi-cart-check"></i> Barang Dipinjam</h5>
          <h2>
            <?php
            $query_dipinjam = mysqli_query($conn, "SELECT SUM(jumlah_pinjam) as total FROM peminjaman");
            $total_dipinjam = mysqli_fetch_assoc($query_dipinjam);
            echo $total_dipinjam['total'] ?? 0;
            ?>
          </h2>
          <small>unit sedang dipinjam</small>
        </div>
        <i class="bi bi-arrow-left-right fs-1 opacity-50"></i>
      </div>
    </div>
  </div>

  <!-- Card 3: Total User -->
  <div class="col-md-4">
    <div class="card card-box p-3 bg-success text-white">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h5><i class="bi bi-people"></i> Total User</h5>
          <h2>
            <?php
            $query_user = mysqli_query($conn, "SELECT COUNT(*) as total FROM user");
            $total_user = mysqli_fetch_assoc($query_user);
            echo $total_user['total'] ?? 0;
            ?>
          </h2>
          <small>user terdaftar</small>
        </div>
        <i class="bi bi-person-badge fs-1 opacity-50"></i>
      </div>
    </div>
  </div>

</div>

      <!-- FORM TAMBAH -->
      <div class="card card-box mb-4">
        <div class="card-body">

          <h4 class="mb-3">Tambah Barang</h4>

          <form action="tambah_barang.php" method="POST">
            <div class="row">

              <div class="col-md-4 mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" class="form-control" name="nama_barang">
              </div>

              <div class="col-md-3 mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control" name="jumlah">
              </div>
                <div class="col-md-3 mb-3">
                   <label class="form-label">Kondisi Barang</label>
                   <select class="form-select" name="kondisi_barang">
                    <option value="Baru">Baru</option>
                    <option value="Bekas">Bekas</option>
                   </select>
                </div>

              <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-success w-100" name="submit">
                  <i class="bi bi-plus-lg"></i>
                  Tambah
                </button>
              </div>

            </div>
          </form>

        </div>
      </div>

      <!-- TABLE -->
    <div class="card card-box">
    <div class="card-body">

        <h4 class="mb-3">Data Barang</h4>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM barang");
                    while($data = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['nama_barang']; ?></td>
                        <td><?= $data['jumlah']; ?></td>
                        <td>
                            <?php                            
                            if($data['kondisi_barang'] == "Baru"){
                                echo "<span class='badge bg-success'>Baru</span>";
                            } else {
                                echo "<span class='badge bg-warning text-dark'>Bekas</span>";
                            }
                            ?>
                        </td>
                        <td style="text-align: end;">

    <!-- BUTTON EDIT -->
    <a 
        href="edit.php?id=<?php echo $data['id_barang']; ?>" 
        class="btn btn-warning btn-sm"
    >
        <i class="bi bi-pencil-square"></i>
        Edit
    </a>

    <!-- BUTTON HAPUS -->
    <a 
        href="hapus.php?id=<?php echo $data['id_barang']; ?>" 
        class="btn btn-danger btn-sm"
        onclick="return confirm('Yakin ingin menghapus barang ini?')"
    >
        <i class="bi bi-trash"></i>
        Hapus
    </a>

</td>
                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>
</div>

<!-- DATA PEMINJAMAN -->
<div class="card card-box mt-4">
  <div class="card-body">

    <h4 class="mb-3">Data Peminjaman</h4>

    <div class="table-responsive">
      <table class="table table-striped table-bordered table-hover align-middle">

        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>ID User</th>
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
              ORDER BY p.tanggal_pinjam DESC
          ");

          if(mysqli_num_rows($query_pinjam) == 0){
              echo "<tr><td colspan='6' class='text-center text-muted py-3'>
                        <i class='bi bi-inbox'></i> Belum ada data peminjaman
                    </td></tr>";
          }

          while($p = mysqli_fetch_array($query_pinjam)){
          ?>
          <tr>
            <td><?= $no_p++ ?></td>
            <td>
              <span class="badge bg-secondary">User #<?= $p['id_user'] ?></span>
            </td>
            <td>
              <?= htmlspecialchars($p['nama_barang']) ?>
              <?php if($p['kondisi_barang'] == 'Baru'): ?>
                <span class="badge bg-success ms-1">Baru</span>
              <?php else: ?>
                <span class="badge bg-warning text-dark ms-1">Bekas</span>
              <?php endif; ?>
            </td>
            <td><?= $p['jumlah_pinjam'] ?> unit</td>
            <td><?= date('d M Y', strtotime($p['tanggal_pinjam'])) ?></td>
            <td>
              <a 
                href="hapus_peminjaman.php?id=<?= $p['id_pinjam'] ?>" 
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus data peminjaman ini?\nStok barang akan dikembalikan.')"
              >
                <i class="bi bi-trash"></i> Hapus
              </a>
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

<!-- Bootstrap JS -->
<script 
  src="asset/js/bootstrap.bundle.min.js">
</script>

</body>
</html>