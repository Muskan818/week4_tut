<?php
echo "Name: Muskan Yadav<br>";

echo "Today's Date: " . date("Y-m-d h:m:s") . "<br>";


$hour = date("H");

if ($hour < 12) {
    echo "It's morning.";
} elseif ($hour < 18) {
    echo "It's afternoon.";
} else {
    echo "It's evening.";
}
?>