<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mahasiswa</title>
    <link href='form_style.css' rel='stylesheet'/>
</head>
<body>
    <div class='form'>
        <br>
    <h1>Form Mahasiswa</h1>
    <a href='index.php'>
        <button>Daftar Mahasiwa</button>
    </a><br><br>

    <form method='post' action='form_aksi.php'>
        <fieldset>
            <table>
                <tr>
                    <td>Kode Mahasiswa</td>
                    <td><input type='text' name='kode'></td>
                </tr>

                <tr>
                    <td>Nama Mahasiswa</td>
                    <td><input type='text' name='nama'></td>
                </tr>

                <tr>
                    <td>NIM</td>
                    <td><input type='number' name='nim'></td>
                </tr>

                <tr>
                    <td>Jurusan</td>
                    <td><input type='text' name='jurusan'></td>
                </tr>

                <tr>
                    <td>Alamat</td>
                    <td><input type='text' name='alamat'></td>
                </tr>
                <!-- <tr><td></td></tr>
                <tr>
                    <td></td>
                    <td><button type='submit'>SIMPAN</button></td> -->
                </tr>
            </table><br>
            <button type='submit'>SIMPAN</button>        
        </fieldset>
    </form>
    <br>
    </div>
</body>
</html>