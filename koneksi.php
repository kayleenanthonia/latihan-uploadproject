<?php
$koneksi = mysqli_connect("localhost","root","mysql","tugas1");

// echo 'KONEKSI BERHASIL';

if(mysqli_connect_error()){
    echo "Koneksi database gagal : ".mysqli_connect_error();
}

?>