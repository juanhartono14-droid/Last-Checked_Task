<?php include 'proses.php'; 
$id_target = cek_data("id");
$query ="SELECT * FROM db_esteh WHERE id = $id_target";
$data = mysqli_query(db(), $query);
$x = mysqli_fetch_assoc($data);
?>

<html>
<head>
    <title>Rubah Data Es Teh</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }

        form {
            background-color: white;
            width: 380px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            font-size: 1.2rem;
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: #555;
            font-weight: bold;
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
            display: block;
            box-sizing: border-box;
            background-color: #fff;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #2e7d32;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            font-size: 1rem;
        }

        input[type="submit"]:hover {
            background-color: #1b5e20;
        }

        a button {
            width: 100%;
            display: block;
            margin: 10px auto 40px auto;
            background-color: #757575;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-weight:bold;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        a button:hover {
            background-color: #616161;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>

    <form action="" method="get">
        <h1>Rubah Data Transaksi</h1>

        <input type="hidden" name="id" value="<?= $x['id']; ?>">

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= $x['tanggal']; ?>">

        <label>Nominal</label>
        <input type="number" name="nominal" value="<?= $x['nominal']; ?>">

        <label>Keterangan</label>
        <input type="text" name="keterangan" value="<?= $x['keterangan']; ?>">
        
        <label>Jenis</label>
        <select name="jenis">
            <option value="Masuk" <?= ($x['jenis'] == 'Masuk') ? 'selected' : ''; ?>>Uang Masuk (+)</option>
            <option value="Keluar" <?= ($x['jenis'] == 'Keluar') ? 'selected' : ''; ?>>Uang Keluar (-)</option>
        </select>

        <input type="submit" name="dor" value="rubah">
        
        <a href="index.php">
            <button type="button">Batal</button>
        </a>
    </form>

</body>
</html>