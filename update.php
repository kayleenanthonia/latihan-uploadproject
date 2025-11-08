<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE DATA MAHASISWA</title>
    <link href='update_style.css' rel='stylesheet'/>
</head>
<body>
<div class='header'>
    <h1>Form Mahasiswa</h1>
    <a href='index.php'>
        <button>KEMBALI</button>
    </a>
</div>
<br>

<div class='bg'>
    <h3>EDIT DATA MAHASISWA</h3>
    <?php
    include 'koneksi.php';
    $kode = $_GET['id'];
    $tugas1 = mysqli_query($koneksi,"select * from mahasiswa where kode='$kode'");
    while ($t = mysqli_fetch_array($tugas1)){
        ?>
        <form method='post' action='ubah.php'>
            <fieldset>
                <table>
                    <tr>
                        <td>Kode Mahasiswa</td>
                        <td>
                            <input type='text' name='kode' value='<?php echo $t['kode']; ?>'>
    </td>
    </tr>

    <tr>
        <td>Nama Mahasiwa</td>
        <td><input type='text' name='nama' value='<?php echo $t['nama']; ?>'>
    </td></tr>

    <tr>
        <td>NIM</td>
        <td><input type='number' name='nim' value='<?php echo $t['nim']; ?>'>
    </td></tr>

    <tr>
        <td>Jurusan</td>
        <td><input type='text' name='jurusan' value='<?php echo $t['jurusan']; ?>'>
    </td></tr>

    <tr>
        <td>Alamat</td>
        <td><input type='text' name='alamat' value='<?php echo $t['alamat']; ?>'>
    </td></tr>

    <!-- <tr>
        <td></td>
        <td><button type='submit'>SIMPAN</button></td> -->
    </tr>
    </table><br>

    <button type='submit'>SIMPAN</button>
    </fieldset>
    </form>
    <?php
    }
    ?><br>
    </div>
    
</body>
</html>