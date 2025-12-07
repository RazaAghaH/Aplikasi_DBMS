<?php
// --- KONEKSI DATABASE ---
$host = 'localhost';
$user = 'root'; 
$pass = ''; 
$db   = 'toko_simple';

$conn = new mysqli($host, $user, $pass, $db, 3308);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// --- LOGIKA PHP (CRUD) ---

// 1. CREATE (Memanggil Stored Procedure)
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $conn->query("CALL tambah_barang('$nama', $harga, $stok)");
    header("Location: index.php");
}

// 2. DELETE
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM barang WHERE id=$id");
    header("Location: index.php");
}

// 3. READ & SEARCH (Menggunakan View & Function di SQL)
$search = isset($_GET['q']) ? $_GET['q'] : '';
$sql = "SELECT * FROM view_barang_tersedia WHERE nama_barang LIKE '%$search%'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas CRUD Simple</title>
    <style>
        /* CSS Baru yang Lebih Baik */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            max-width: 900px; 
            margin: 40px auto; 
            padding: 20px; 
            background-color: #f4f7f6; 
            color: #333;
        }
        h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        /* Style untuk Form Tambah */
        .card { 
            background: #ffffff; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }
        input[type="text"], input[type="number"] { 
            padding: 10px; 
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 10px;
            width: 180px;
        }
        button[type="submit"] {
            padding: 10px 15px; 
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button[type="submit"]:hover {
            background-color: #2ecc71;
        }

        /* Style untuk Tabel */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        th, td { 
            padding: 12px 15px; 
            text-align: left; 
            border-bottom: 1px solid #ecf0f1;
        }
        th { 
            background-color: #3498db; 
            color: white;
            font-weight: 600;
            text-transform: uppercase;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        
        /* Style untuk Aksi */
        a {
            color: #e74c3c;
            text-decoration: none;
            font-weight: 500;
        }
        a:hover {
            text-decoration: underline;
        }

        /* Style untuk Pencarian */
        #searchInput {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #bdc3c7;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }

    </style>
</head>
<body>

    <h2>Aplikasi Inventaris 📦</h2>

    <div class="card">
        <h3>Tambah Barang</h3>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Barang" required>
            <input type="number" name="harga" placeholder="Harga" required>
            <input type="number" name="stok" placeholder="Stok" required>
            <button type="submit" name="tambah">Simpan (Via Store Proc)</button>
        </form>
    </div>

    <div>
        <input type="text" id="searchInput" placeholder="Cari barang berdasarkan nama..." onkeyup="filterTable()">
    </div>

    <table id="dataTable">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Pajak (Via Function)</th>
                <th>Total Aset (Via Python)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['nama_barang'] ?></td>
                <td>Rp <?= number_format($row['harga']) ?></td>
                <td><?= $row['stok'] ?></td>
                <td>Rp <?= number_format($row['pajak']) ?></td>
                <td>
                    <?php 
                    $cmd = "python helper.py " . $row['harga'] . " " . $row['stok'];
                    $output = shell_exec($cmd); 
                    echo $output ? $output : "Error Python";
                    ?>
                </td>
                <td>
                    <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <script>
        function filterTable() {
            let input = document.getElementById("searchInput");
            let filter = input.value.toUpperCase();
            let table = document.getElementById("dataTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName("td")[0];
                if (td) {
                    let txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>
</body>
</html>