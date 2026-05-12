<?php
require_once "controllers/SiswaController.php"
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <style>
        /* 1. Pengaturan Dasar */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            display: flex; /* Membuat layout kiri-kanan */
            gap: 30px; /* Jarak antara form dan tabel */
        }

        /* 2. Style Kartu (Box) */
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* 3. Style Form (Sebelah Kiri) */
        .form-section {
            flex: 1; /* Lebar fleksibel */
        }
        .btn-hapus {
            color: #e74c3c;
            border-radius: 6px;
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .btn-hapus:hover {
            background-color: #fff5f5;
            text-decoration: underline;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box; /* Agar padding tidak merusak lebar */
        }

        button {
            width: 100%;
            background-color: #2ecc71;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #27ae60;
        }

        /* 4. Style Tabel (Sebelah Kanan) */
        .list-section {
            flex: 2; /* Lebih lebar dari form */
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

<h1 style="text-align: center;">Manajemen Siswa</h1>

<div class="container">
    <div class="card form-section">
        <h3>Tambah Siswa</h3>
        <form method="POST">
            <label>Nama:</label>
            <input type="text" name="nama" placeholder="Masukkan nama...">

            <label>Umur:</label>
            <input type="number" name="umur" placeholder="Masukkan umur...">

            <p><?php echo $error;?></p>
            <button name="kirim">SIMPAN DATA</button>
        </form>
    </div>

    <div class="card list-section">
        <h3>Daftar Siswa</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Umur</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= $row['umur'] ?> Tahun</td>
                    <td>
                        <a href="?hapus=<?= $row['id'] ?>" 
                        class="btn-hapus"
                        onclick="return confirm('Yakin ingin menghapus data ini?')" 
                        style="color: red; text-decoration: none; font-weight: bold;">
                        Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>