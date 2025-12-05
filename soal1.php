<?php
$jml = $_GET['jml'];
echo "<table border='1' cellpadding='5'>\n";

for ($a = $jml; $a > 0; $a--) {

    $total = 0;
    for ($b = $a; $b > 0; $b--) {
        $total += $b;
    }

    echo "<tr><td colspan='$jml'><strong>TOTAL: $total</strong></td></tr>";

    echo "<tr>";
    for ($b = $a; $b > 0; $b--) {
        echo "<td>$b</td>";
    }
    echo "</tr>\n";
}

echo "</table>";
?>
