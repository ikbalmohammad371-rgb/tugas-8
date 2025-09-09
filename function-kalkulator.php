<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Function</title>
</head>
<body>
    <h2>Kalkulator Sederhana (Function)</h2>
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
    function kalkulator($a, $b, $op) {
        switch ($op) {
            case "+": return $a + $b;
            case "-": return $a - $b;
            case "*": return $a * $b;
            case "/": return ($b != 0) ? $a / $b : "Error (bagi 0)";
            default: return "Operator tidak valid";
        }
    }

    if (isset($_POST['hitung'])) {
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operator = $_POST['operator'];

        $hasil = kalkulator($angka1, $angka2, $operator);

        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
