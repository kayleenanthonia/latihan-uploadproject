<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link href='index_style.css' rel='stylesheet'/>
</head>
<body>
    <div class='bg'>
    <h1>Daftar Mahasiswa</h1>
    <a href='form.php'>
        <button>+ TAMBAH MAHASISWA</button>
    </a>
    <br><br>

    <table border='1'>
        <tr>
            <!-- <th>No</th> -->
            <th>Kode Mahasiswa</th>
            <th>Nama Mahasiswa</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Alamat</th>
            <th>OPSI</th>
        </tr>

        <?php
        include 'koneksi.php';
        $no = 1;
        $tugas1 = mysqli_query($koneksi,"select * from mahasiswa order by kode");
        while($t = mysqli_fetch_array($tugas1)){
            ?>
            <tr>
                <td><?php echo $t['kode']; ?></td>
                <td><?php echo $t['nama']; ?></td>
                <td><?php echo $t['nim']; ?></td>
                <td><?php echo $t['jurusan']; ?></td>
                <td><?php echo $t['alamat']; ?></td>
                <td>
                    <a href='update.php?id=<?php echo $t['kode']; ?>'>UPDATE</a>
                    <a href='delete.php?id=<?php echo $t['kode']; ?>'>DELETE</a>
        </td>
        </tr>
        <?php
        }
        ?>
        </table><br><br>
    </div>
    
</body>
</html>