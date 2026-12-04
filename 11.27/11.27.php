<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>11.27</title>
    <style>
        form {
            text-align: center;
            margin-top: 20px;
        }
        p {
            margin-top: 100px;
            text-align: center;
            font-weight: bold;
        }
        table {
            border-collapse: collapse;
            width: 500px;
            height: 300px;
            margin: 20px auto;

        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }
        ol {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <form method="get">
        <select name="length">
            <option value="-1">Válassz hosszt</option>
            <option value="1">1000 méter alatt</option>
            <option value="2">1000-2000 méter között</option>
            <option value="3">2000 méter felett</option>
        </select>
        <button type="submit" value="Keresés" >Keresés</button>
    </form>

    <?php
    class Alagutak
    {
        public string $tunnel;
        public int $length;
        public int $opening;
        public string $region;
        public string $road;

        function __construct(string $lines)
        {
            $data = explode(";", trim($lines));
            $this->tunnel = $data[0];
            $this->length = (int) $data[1];
            $this->opening = (int) $data[2];
            $this->region = $data[3];
            $this->road = $data[4];
        }
    }

    $arr = [];
    $file = fopen("croatia.txt", "r");
    $headers = fgets($file);

    while (($line = fgets($file)) !== false) {
        if (trim($line) !== "") {
            $arr[] = new Alagutak($line);
        }
    }
    fclose($file);

    $array1 = [];

    if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["length"])) {
        $userLength = $_GET["length"];
        $db = 0;
        $array1 = [];
        foreach ($arr as $tunnel) {
            if ($tunnel->length < 1000 && $userLength == 1) {
                array_push($array1, $tunnel);
            }
            if ($tunnel->length >= 1000 && $tunnel->length <= 2000 && $userLength == 2) {
                array_push($array1, $tunnel);
            }
            if ($tunnel->length > 2000 && $userLength == 3) {
                array_push($array1, $tunnel);
            }
        }
        echo "<ol>";
        echo "<li>" . implode("</li><li>", array_map(function($tunnel) { return $tunnel->tunnel; }, $array1)) . "</li></ol>";
    }

    echo "<table border='1'>";
    echo "<tr><th>Alagút</th><th>Hossz</th><th>Megnyitás</th><th>Terület</th><th>Út</th></tr>";
    foreach ($arr as $tunnel) {
        if (strpos($tunnel->region, "-") !== false) {
            echo "<tr><td>" . $tunnel->tunnel . "</td><td>" . $tunnel->length . "</td><td>" . $tunnel->opening . "</td><td>" . $tunnel->region . "</td><td>" . $tunnel->road . "</td></tr>";
        }
    }
    echo "</table>";

    ?>
</body>

</html>