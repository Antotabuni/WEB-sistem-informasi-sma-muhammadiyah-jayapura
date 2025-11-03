<?php
include 'koneksi.php';

if (isset($_POST['pinjam'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $judul = $_POST['judul_buku'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];

    // hitung denda otomatis jika tanggal kembali < hari ini (simulasi)
    $tgl_sekarang = date('Y-m-d');
    $denda = 0;
    if (strtotime($tgl_sekarang) > strtotime($tgl_kembali)) {
        $selisih = (strtotime($tgl_sekarang) - strtotime($tgl_kembali)) / (60 * 60 * 24);
        $denda = $selisih * 2000; // Rp 2000 per hari
    }

    $sql = "INSERT INTO peminjaman (nama, email, judul_buku, tgl_pinjam, tgl_kembali, denda) 
            VALUES ('$nama', '$email', '$judul', '$tgl_pinjam', '$tgl_kembali', '$denda')";

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Peminjaman berhasil disimpan. Denda saat ini: Rp$denda'); window.location='index.html';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
