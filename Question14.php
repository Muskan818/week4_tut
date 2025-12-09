<?php

$data = [
    "username" => "student123",
    "role" => "learner",
    "active" => true
];


$jsonString = json_encode($data, JSON_PRETTY_PRINT);


echo "<pre>$jsonString</pre>";

?>
