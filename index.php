<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_alfarizzy";

$link = mysqli_connect($host, $user, $pass, $database);

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_GET['menu']) && in_array($_GET['menu'], ['tambah', 'lihat', 'hapus'], true)) {
    $menu = $_GET['menu'];
} else {
    $menu = "tambah";
}

$pesan = "";

if ($menu === "tambah" && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $data_kompetensi = explode("|", $_POST['kompetensi'] ?? '');
    $kode = mysqli_real_escape_string($link, $data_kompetensi[0] ?? '');
    $kompetensi_post = mysqli_real_escape_string($link, $data_kompetensi[1] ?? '');

    $nis = mysqli_real_escape_string($link, $_POST['nis'] ?? '');
    $nama = mysqli_real_escape_string($link, $_POST['nama'] ?? '');
    $tahun_angkatan = (int) ($_POST['tahun_angkatan'] ?? 0);

    $file_foto = basename($_FILES['file_foto']['name'] ?? '');
    $tmp = $_FILES['file_foto']['tmp_name'] ?? '';

    if ($file_foto !== '' && move_uploaded_file($tmp, "uploads/" . $file_foto)) {
        $file_db = mysqli_real_escape_string($link, $file_foto);

        $simdb = "INSERT INTO alfarizzy_xsija2 (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
                  VALUES ('$kode', '$kompetensi_post', '$nis', '$nama', '$tahun_angkatan', '$file_db')";

        if (mysqli_query($link, $simdb)) {
            $pesan = "Data sudah tersimpan.";
        } else {
            $pesan = "Gagal simpan: " . mysqli_error($link);
        }
    } else {
        $pesan = "Upload file gagal.";
    }
}

if ($menu === "hapus" && isset($_GET['hapus']) && $_GET['hapus'] !== '') {
    $no_hapus = mysqli_real_escape_string($link, $_GET['hapus']);
    $sql_hapus = "DELETE FROM alfarizzy_xsija2 WHERE no = '$no_hapus'";

    if (mysqli_query($link, $sql_hapus)) {
        $pesan = "Data sudah dihapus.";
    } else {
        $pesan = "Gagal hapus: " . mysqli_error($link);
    }
}

if (isset($_GET['kompetensi']) && $_GET['kompetensi'] !== '') {
    $kompetensi = $_GET['kompetensi'];
} else {
    $kompetensi = "SIJA";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sekolah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
        }

        .bingkai {
            width: 920px;
            max-width: 95%;
            border: 1px solid black;
            margin: 30px auto;
        }

        .banner {
            text-align: center;
            border-bottom: 1px solid black;
            padding: 12px;
        }

        .menu {
            text-align: center;
            border-bottom: 1px solid black;
            padding: 8px 12px;
        }

        .menu a {
            margin: 0 10px;
            color: blue;
            text-decoration: underline;
        }

        .menu a.aktif {
            font-weight: bold;
            color: black;
            text-decoration: none;
        }

        .isi {
            display: flex;
            align-items: flex-start;
        }

        .sidebar {
            padding: 12px 0 12px 12px;
        }

        .sidebar a {
            display: inline-block;
            margin: 4px 0;
        }

        .konten {
            flex: 1;
            min-width: 0;
            padding: 12px;
            overflow-x: auto;
        }

        .pesan {
            margin-bottom: 10px;
        }

        .tabel-data {
            width: 100%;
            border-collapse: collapse;
        }

        .tabel-data th,
        .tabel-data td {
            border: 1px solid black;
            padding: 6px 8px;
            vertical-align: middle;
        }

        .tabel-data th {
            text-align: left;
        }

        .tabel-data img {
            display: block;
        }

        .tabel-form {
            margin: 10px auto;
        }

        .tabel-form td {
            padding: 5px 8px 5px 0;
            vertical-align: middle;
        }

        .tabel-form input[type="text"],
        .tabel-form select {
            width: 220px;
            box-sizing: border-box;
            padding: 3px 5px;
        }
    </style>
</head>
<body>

<div class="bingkai">

    <div class="banner">
        BANNER GAMBAR
    </div>

    <div class="menu">
        <a href="index.php?menu=tambah" class="<?php echo $menu === 'tambah' ? 'aktif' : ''; ?>">Tambah Data</a> |
        <a href="index.php?menu=lihat" class="<?php echo $menu === 'lihat' ? 'aktif' : ''; ?>">Lihat Data</a> |
        <a href="index.php?menu=hapus" class="<?php echo $menu === 'hapus' ? 'aktif' : ''; ?>">Hapus Data</a>
    </div>

    <div class="isi">

        <?php if ($menu === "lihat") { ?>
            <div class="sidebar">
                <?php
                $sql_kategori = "SELECT * FROM kategori_kelompok";
                $result_kategori = mysqli_query($link, $sql_kategori);

                echo "<table border='1' width='180' height='200' cellspacing='0'>";
                echo "<tr>";
                echo "<td align='center' style='vertical-align: middle;'>";

                if ($result_kategori) {
                    while ($row_kategori = mysqli_fetch_array($result_kategori)) {
                        $jurusan = htmlspecialchars($row_kategori['kompetensi']);
                        echo "<a href='index.php?menu=lihat&kompetensi=" . urlencode($row_kategori['kompetensi']) . "'>";
                        echo $jurusan;
                        echo "</a><br>";
                    }
                }

                echo "</td>";
                echo "</tr>";
                echo "</table>";
                ?>
            </div>
        <?php } ?>

        <div class="konten">
            <?php if ($pesan !== "") { ?>
                <div class="pesan"><?php echo htmlspecialchars($pesan); ?></div>
            <?php } ?>

            <?php if ($menu === "tambah") { ?>
                <form action="index.php?menu=tambah" method="post" enctype="multipart/form-data">
                    <table class="tabel-form">
                        <tr>
                            <td>Masukkan kompetensi</td>
                            <td>
                                <select name="kompetensi" required>
                                    <option value="k01|SIJA">SIJA</option>
                                    <option value="k02|TKJ">TKJ</option>
                                    <option value="k03|RPL">RPL</option>
                                    <option value="k04|DKV">DKV</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Masukan Nis</td>
                            <td><input type="text" name="nis" required></td>
                        </tr>
                        <tr>
                            <td>Masukan Nama</td>
                            <td><input type="text" name="nama" required></td>
                        </tr>
                        <tr>
                            <td>Masukan Tahun angkatan</td>
                            <td><input type="text" name="tahun_angkatan" required></td>
                        </tr>
                        <tr>
                            <td>Upload file foto</td>
                            <td><input type="file" name="file_foto" accept="image/*" required></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td><input type="submit" name="simpan" value="Simpan"></td>
                        </tr>
                    </table>
                </form>

            <?php } elseif ($menu === "lihat") { ?>
                <?php
                $kompetensi_escaped = mysqli_real_escape_string($link, $kompetensi);
                $sql_data = "SELECT * FROM alfarizzy_xsija2 WHERE kompetensi = '$kompetensi_escaped'";
                $result_data = mysqli_query($link, $sql_data);

                if ($result_data) {
                    if (mysqli_num_rows($result_data) > 0) {
                        echo "<table class='tabel-data'>";
                        echo "<tr>";
                        echo "<th>no</th>";
                        echo "<th>kode</th>";
                        echo "<th>kompetensi</th>";
                        echo "<th>nis</th>";
                        echo "<th>nama</th>";
                        echo "<th>tahun_angkatan</th>";
                        echo "<th>file_foto</th>";
                        echo "</tr>";

                        while ($row = mysqli_fetch_array($result_data)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row[0]) . "</td>";
                            echo "<td>" . htmlspecialchars($row[1]) . "</td>";
                            echo "<td>" . htmlspecialchars($row[2]) . "</td>";
                            echo "<td>" . htmlspecialchars($row[3]) . "</td>";
                            echo "<td>" . htmlspecialchars($row[4]) . "</td>";
                            echo "<td>" . htmlspecialchars($row[5]) . "</td>";
                            echo "<td><img src='uploads/" . htmlspecialchars($row[6]) . "' width='90' height='90'></td>";
                            echo "</tr>";
                        }

                        echo "</table>";
                    } else {
                        echo "Data kompetensi " . htmlspecialchars($kompetensi) . " ga ketemu.";
                    }
                } else {
                    echo "ERROR: " . mysqli_error($link);
                }
                ?>

            <?php } elseif ($menu === "hapus") { ?>
                <?php
                $sql_hapus_list = "SELECT * FROM alfarizzy_xsija2";
                $result_hapus_list = mysqli_query($link, $sql_hapus_list);

                if ($result_hapus_list) {
                    if (mysqli_num_rows($result_hapus_list) > 0) {
                        echo "<table class='tabel-data'>";
                        echo "<tr>";
                        echo "<th>No</th>";
                        echo "<th>Kode</th>";
                        echo "<th>Kompetensi</th>";
                        echo "<th>NIS</th>";
                        echo "<th>Nama</th>";
                        echo "<th>Tahun Angkatan</th>";
                        echo "<th>Gambar</th>";
                        echo "<th>File</th>";
                        echo "<th>Modify</th>";
                        echo "</tr>";

                        while ($datarr = mysqli_fetch_array($result_hapus_list)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($datarr['no']) . "</td>";
                            echo "<td>" . htmlspecialchars($datarr['kode']) . "</td>";
                            echo "<td>" . htmlspecialchars($datarr['kompetensi']) . "</td>";
                            echo "<td>" . htmlspecialchars($datarr['nis']) . "</td>";
                            echo "<td>" . htmlspecialchars($datarr['nama']) . "</td>";
                            echo "<td>" . htmlspecialchars($datarr['tahun_angkatan']) . "</td>";
                            echo "<td><img src='uploads/" . htmlspecialchars($datarr['file_foto']) . "' width='80' height='80'></td>";
                            echo "<td>" . htmlspecialchars($datarr['file_foto']) . "</td>";
                            echo "<td><a href='index.php?menu=hapus&hapus=" . urlencode($datarr['no']) . "' onclick=\"return confirm('Yakin hapus data ini?')\">Delete</a></td>";
                            echo "</tr>";
                        }

                        echo "</table>";
                    } else {
                        echo "Belum ada data.";
                    }
                } else {
                    echo "ERROR: " . mysqli_error($link);
                }
                ?>
            <?php } ?>
        </div>

    </div>

</div>

</body>
</html>
<?php
mysqli_close($link);
?>
