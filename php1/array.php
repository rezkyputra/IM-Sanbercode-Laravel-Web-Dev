<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $trainer = ["Rezky", "Budi", "Ardit", "Thio", "Abdul"];
    print_r($trainer);

    echo "<br>";

    echo "Total Trainer : " . count($trainer);
    echo "<ul>";
    echo "<li>" . $trainer[0] . "<br>";
    echo "<li>" . $trainer[1] . "<br>";
    echo "<li>" . $trainer[2] . "<br>";
    echo "<li>" . $trainer[3] . "<br>";
    echo "<li>" . $trainer[4] . "<br>";
    echo "</ul>";

    $bioTrainer = [
        ["id" => "001","name" => "Rezky"],
        ["id" => "002","name" => "Budi"],
        ["id" => "003","name" => "Ardit"],
        ["id" => "004","name" => "Ayu"],
        ["id" => "005","name" => "Desi"],
    ];

    echo "<pre>";
    print_r($bioTrainer);
    echo "</pre>";
    ?>
</body>
</html>