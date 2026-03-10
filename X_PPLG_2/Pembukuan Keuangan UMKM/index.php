<?php include 'proses.php'; ?>
<html>
    <head>
        <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            padding: 20px;
            line-height: 1.6;
        }

        .header-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .gambar {
            width: 70px;
            height: auto;
            margin: 0;
        }

        h1 {
            margin: 0;
            color: #2e7d32;
            font-size: 28px;
        }

        form {
            background-color: #ffffff;
            max-width: 500px;
            margin: 0 auto 30px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #e0e0e0;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        input[type="date"],
        input[type="number"],
        input[type="text"],
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            background-color: #fafafa;
            transition: all 0.3s ease;
        }

        input:focus,
        select:focus {
            border-color: #2e7d32;
            background-color: #fff;
            outline: none;
            box-shadow: 0 0 5px rgba(46, 125, 50, 0.2);
        }

        input[type="submit"] {
            background-color: #2e7d32;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #1b5e20;
        }

        a button {
            display: block;
            margin: 10px auto 40px auto;
            background-color: #757575;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        a button:hover {
            background-color: #616161;
        }

        hr {
            border: 0;
            height: 1px;
            background: #ddd;
            margin-bottom: 30px;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }

        table {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #2e7d32;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #f1f8e9;
        }

        td a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            display: inline-block;
            margin-right: 5px;
            color: white;
            font-weight: 500;
        }

        td a[href*="hapus"] {
            background-color: #e53935;
        }

        td a[href*="hapus"]:hover {
            background-color: #c62828;
        }

        td a[href*="rubah"] {
            background-color: #1e88e5;
        }

        td a[href*="rubah"]:hover {
            background-color: #1565c0;
        }
        </style>
    </head>
    <body>
        <div class="header-wrapper">
            <img src="teh.png" class="gambar">
            <h1>Tambah Transaksi Es Teh</h1>
        </div>
        <form action="" method="get">
            <label>Tanggal</label><br>
            <input type="date" name="tanggal" required><br>
            
            <label>Nominal</label><br>
            <input type="number" name="nominal" placeholder="Contoh: 5000" required><br>
            
            <label>Keterangan</label><br>
            <input type="text" name="keterangan" placeholder="Contoh: Jual 10 Cup" required><br>
            
            <label>Jenis</label><br>
            <select name="jenis">
                <option value="Masuk">Uang Masuk (+)</option>
                <option value="Keluar">Uang Keluar (-)</option>
            </select><br><br>

            <input type="submit" name="dor" value="tambah">
        </form>
        
        <a href="index.php">
            <button>Batal</button>
        </a>
        <hr>

        <center><h1>Riwayat Transaksi</h1></center>
        <?php $num = 1; ?>
        <table border="1" cellpadding="5">
            <tr>
                <th><center>No</center></th>
                <th><center>Tanggal</center></th>
                <th><center>Nominal</center></th>
                <th><center>Keterangan</center></th>
                <th><center>Jenis</center></th>
                <th colspan="2"><center>Aksi</center></th>
            </tr>

            <?php foreach(tampil() as $data){ ?>
            <tr>
                <td><?= $num ?></td>
                <td><?= $data['tanggal']; ?></td>
                <td><?= $data['nominal']; ?></td>
                <td><?= $data['keterangan']; ?></td>
                <td><?= $data['jenis']; ?></td>
                <td><a href="hapus.php?id=<?= $data['id'];?>">Hapus</a></td>
                <td><a href="rubah.php?id=<?= $data['id'];?>">Rubah</a></td>
            </tr>
            <?php $num++; } ?>
        </table>
    </body>
</html>