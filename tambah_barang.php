<?php

// koneksi database
$conn = mysqli_connect("localhost", "root", "", "inventaris_db");

// cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// proses tambah barang
if (isset($_POST['submit'])) {

    $nama      = $_POST['nama_barang'];
    $jumlah    = $_POST['jumlah'];
    $kondisi_barang = $_POST['kondisi_barang'];
  

    // query insert
    $query = "INSERT INTO barang 
    (nama_barang, jumlah, kondisi_barang)
    
    VALUES 
    ('$nama', '$jumlah', '$kondisi_barang')";

    $insert = mysqli_query($conn, $query);

    if ($insert) {

        echo "
        <script>
            alert('Barang berhasil ditambahkan!');
            window.location='../admin/dashboard.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Gagal menambahkan barang!');
        </script>
        ";

    }
}

?>