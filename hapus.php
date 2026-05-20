<?php
$conn = mysqli_connect("localhost", "root", "", "inventaris_db");

// Ambil id_barang dari URL
$id = $_GET['id'];

// Hapus data berdasarkan id_barang
$hapus = mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id'");

if($hapus){
    echo "
    <script>
        alert('Barang berhasil dihapus');
        window.location='dashboard.php';
    </script>
    ";
} else {
    echo "
    <script>
        alert('Barang gagal dihapus');
        window.location='dashboard.php';
    </script>
    ";
}
?>