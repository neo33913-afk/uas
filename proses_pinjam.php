<?php
session_start();
if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "inventaris_db");


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id_barang = mysqli_real_escape_string($conn, $_POST['id_barang']);
    $id_user = mysqli_real_escape_string($conn, $_POST['id_user']);
    $jumlah_pinjam = mysqli_real_escape_string($conn, $_POST['jumlah_pinjam']);
    
    // Cek stok barang
    $cek_stok = mysqli_query($conn, "SELECT jumlah, nama_barang FROM barang WHERE id_barang = '$id_barang'");
    $barang = mysqli_fetch_array($cek_stok);
    
    if(!$barang){
        header("Location: dashboard_user.php?error=Barang tidak ditemukan");
        exit;
    }
    
    if($jumlah_pinjam > $barang['jumlah']){
        header("Location: dashboard_user.php?error=Jumlah pinjam melebihi stok yang tersedia");
        exit;
    }
    
    if($jumlah_pinjam <= 0){
        header("Location: dashboard_user.php?error=Jumlah pinjam harus lebih dari 0");
        exit;
    }
    
    // Mulai transaksi
    mysqli_begin_transaction($conn);
    
    try {
        // Kurangi stok barang
        $update_stok = mysqli_query($conn, "UPDATE barang SET jumlah = jumlah - $jumlah_pinjam WHERE id_barang = '$id_barang'");
        
        // Insert data peminjaman (tanpa kolom status)
        $insert_pinjam = mysqli_query($conn, "INSERT INTO peminjaman (id_barang, id_user, jumlah_pinjam, tanggal_pinjam) 
                                              VALUES ('$id_barang', '$id_user', '$jumlah_pinjam', NOW())");
        
        if($update_stok && $insert_pinjam){
            mysqli_commit($conn);
            header("Location: dashboard_user.php?success=Berhasil meminjam {$barang['nama_barang']} sebanyak $jumlah_pinjam unit");
        } else {
            throw new Exception("Gagal menyimpan data");
        }
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        header("Location: dashboard_user.php?error=Gagal melakukan peminjaman: " . $e->getMessage());
    }
    
} else {
    header("Location: dashboard_user.php");
}

mysqli_close($conn);
?>