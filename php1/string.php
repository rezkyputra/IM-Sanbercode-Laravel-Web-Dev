<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "<h3>String 1</h3>";

    $soal1 = "Hello World Selamat Datang di Sanbercode!!!";
    echo "Soal 1 : " . $soal1 . "<br>";
    echo "Jumlah Karakter Soal 1 : " . strlen($soal1) . "<br>";
    echo "Jumlah Kata Soal 1 : " . str_word_count($soal1) . "<br>";

    echo "<h3>String 2</h3>";

    $soal2 = "Hello World";
    echo "Kata 1 Soal 2 : " . substr($soal2, 0, 5) . "<br>";
    echo "Kata 2 Soal 2 : " . substr($soal2, 6) . "<br>";

    echo "<h3>String 3</h3>";
    $soal3 = "Selamat Pagi";
    echo "Soal 3 : " . $soal3 . "<br>";
    echo "Soal 3 Update : " . str_replace("Pagi", "Sore", $soal3) . "<br>";
    ?>
</body>
</html>