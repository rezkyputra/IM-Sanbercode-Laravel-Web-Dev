<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Latihan Looping</h1>
    <?php
    echo "<h3>Contoh Soal 1</h3>";

    echo "<h4>Looping 1</h3>";

    $i=1;
    while($i <= 19){
        echo "$i - Angka Ganjil <br>";
        $i+=2;
    }

    echo "<h4>Looping 2</h3>";

    $a=19;
    do {
        echo "$a - Angka Ganjil <br>";
        $a-=2;
    } while ($a >= 1);

    echo "<h3>Contoh Soal 2</h3>";

    $peserta = [
        ["001", "Rezky"],
        ["002", "Budi"],
        ["003", "Ardit"],
        ["004", "Ayu"],
    ];

    foreach($peserta as $iArrayPeserta){
        $output = [
            "id" => $iArrayPeserta[0],
            "nama" => $iArrayPeserta[1],
        ];

        print_r($output);
        echo "<br>";
    }

    echo "<h3>Contoh Soal 3</h3>";

    for($k=1; $k<=5; $k++){
        for($j=$k; $j<=5; $j++){
            echo "* ";
        }

        echo "<br>";
    }

    ?>
</body>
</html>