<?php
header('Content-Type: application/json');
echo file_exists('gold.json') ? file_get_contents('gold.json') : json_encode([
    "totale_generale" => 0,
    "totale_cassa" => 0,
    "spese" => [],
    "log" => []
]);