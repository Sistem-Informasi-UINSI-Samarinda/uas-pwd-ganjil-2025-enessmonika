<?php
include 'config/koneksi.php';

$username = "monika";
$email = "admin@admin.com";
$password = password_hash("123456", PASSWORD_DEFAULT);
$nama_lengkap = "eness";

$query = "
            INSERT INTO users (username, email, password, nama_lengkap)
            VALUES ('$username', '$email', '$password', '$nama_lengkap')
            ";

if(mysqli_query($koneksi, $query)){
    echo "akun berhasil terbuat!";
} else{
    echo "gagal membuat akun: ", mysqli_error($koneksi);
}
?>