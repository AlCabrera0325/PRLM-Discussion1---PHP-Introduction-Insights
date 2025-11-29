<!-- Cabrera, Al Francis S. -->
<!-- WD-203 -->

<!DOCTYPE html>
<html>
<head>
    <title>Al's Gadget Store</title>

    <style>
        body {
            background: #c5cfd8;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h1 {
            text-align: center;
            background: #325d99;
            color: #fff;
            padding: 12px;
            border-radius: 5px;
        }
        table {
            width: 70%;
            margin: 20px auto;
            background: #fff;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #777;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #cddcf0;
        }
    </style>
</head>

<body>

<h1>Welcome to My Gadget Store!</h1>

<?php
// variables
$shop = "Al's Gadget Spot";
$boss = "Al Cabrera";
$off = 0.15; // 15% off

echo "<p><b>Store Name:</b> $shop</p>";
echo "<p><b>Owner:</b> $boss</p>";
echo "<p>We have <b>" . ($off * 100) . "%</b> off on all gadgets today!</p>";

// variables 2
$prods = [
    "USB Cable" => 120,
    "Bluetooth Speaker" => 650,
    "Gaming Mouse" => 450,
    "LED Keyboard" => 520,
    "Earbuds" => 300
];

echo "<table>";
echo "<tr>
        <th>Item</th>
        <th>Price</th>
        <th>After Discount</th>
      </tr>";

// loop
foreach ($prods as $p => $cost) {
    
    // computations
    $sale = $cost - ($cost * $off);

    echo "<tr>";
    echo "<td>$p</td>";
    echo "<td>₱$cost</td>";
    echo "<td>₱$sale</td>";
    echo "</tr>";
}

echo "</table>";
?>

</body>
</html>
