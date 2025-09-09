<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Switch</title>
</head>
<body>
    <h2>Kalkulator Sederhana (Switch)</h2>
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
        $hasil = 0;

        switch ($operator) {
            case "+":
                $hasil = $angka1 + $angka2;
                break;
            case "-":
                $hasil = $angka1 - $angka2;
                break;
            case "*":
                $hasil = $angka1 * $angka2;
                break;
            case "/":
                if ($angka2 != 0) {
                    $hasil = $angka1 / $angka2;
                } else {
                    echo "Tidak bisa dibagi dengan nol.";
                    exit;
                }
                break;
            default:
                echo "Operator tidak dikenali!";
                exit;
        }

        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
