<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Eval</title>
</head>
<body>
    <h2>Kalkulator Sederhana (eval)</h2>
    <form method="post">
        Angka 1: <input type="number" name="angka1" required><br><br>
        Operator:
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select><br><br>
        Angka 2: <input type="number" name="angka2" required><br><br>
        <input type="submit" name="hitung" value="Hitung">
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operator = $_POST['operator'];

        $ekspresi = "$angka1 $operator $angka2";

        // Hati-hati penggunaan eval di proyek nyata, ini hanya untuk pembelajaran!
        $hasil = eval("return $ekspresi;");
        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
