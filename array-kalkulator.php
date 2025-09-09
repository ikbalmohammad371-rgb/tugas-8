<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Array Map</title>
</head>
<body>
    <h2>Kalkulator Sederhana (Array Map)</h2>
    <form method="post">
        Angka 1: <input type="number" name="angka1[]" required><br>
        Angka 2: <input type="number" name="angka2[]" required><br><br>
        Operator:
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select><br><br>
        <input type="submit" name="hitung" value="Hitung">
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operator = $_POST['operator'];

        $hasil = array_map(function($a, $b) use ($operator) {
            switch ($operator) {
                case "+": return $a + $b;
                case "-": return $a - $b;
                case "*": return $a * $b;
                case "/": return ($b != 0) ? $a / $b : "Error (bagi 0)";
                default: return "Operator tidak valid";
            }
        }, $angka1, $angka2);

        echo "<h3>Hasil: " . implode(", ", $hasil) . "</h3>";
    }
    ?>
</body>
</html>
