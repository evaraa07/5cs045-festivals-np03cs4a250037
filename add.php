<?php

require 'connect.php';
require 'config.php'

if (isset($_POST['submit'])) {

    $festival_id = clean($_POST['festival_id']);
    $Festival_name = clean($_POST['Festival_name']);
    $days = (int) $_POST['days'];
    $city_id = (int) $_POST ['city_id']

    $stmt = $pdo->prepare(
        "INSERT INTO exam_festivals (festival_id, Festival_ name, days, city_id)
         VALUES (:festival_id, :Festival_name, :days, :city_id)"
    );

    
}

?>

