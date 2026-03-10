<?php include 'proses.php';
$query ="SELECT * FROM sayur WHERE id_sayur=".cek_data("id");
// manggil fungsi sql query
$data = mysqli_query(db(),$query);
// memanggil data dari perintahnya
$x = mysqli_fetch_assoc($data);
// fetch = ambil
// assoc = array dalam array (assosiatif data)
?>

<html>
<head>
    <title>Rubah Sayur</title>
    <style>
body {
    font-family: Arial, sans-serif;
    background: #f0fdf4;
    color: #14532d;
    margin: 0;
    padding: 20px;
}

h1 {
    text-align: center;
    color: #166534;
    margin-bottom: 5px;
}

h2 {
    text-align: center;
    color: #16a34a;
    font-weight: normal;
    margin-bottom: 25px;
}

form {
    max-width: 400px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    gap: 12px;
}

label {
    font-weight: bold;
}

input[type="text"] {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #86efac;
}

input[type="submit"] {
    padding: 10px;
    border: none;
    border-radius: 6px;
    background: #16a34a;
    color: #fefce8;
    cursor: pointer;
    font-weight: bold;
    transition: 0.2s;
}

input[type="submit"]:hover {
    background: #15803d;
}
    </style>
</head>
<body>
    <h1>Rubah Sayur</h1>
    <h2>Pastikan Nama Sayur Nya Bener Yawww</h2>
    <form action="" method="get">
            <label>Rubah Sayur</label>
            <input type="hidden" name="id" value="<?= $x['id_sayur']; ?>">
            <input type="text" name="rubah_sayur" placeholder="<?= $x ['nama'];?>">
            <input type="submit" name="dor" value="rubah">

        </form>
</body>
</html>