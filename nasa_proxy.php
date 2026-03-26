<?php
// Twój klucz API NASA
$apiKey = "3DXfmvDxoJY24ktFaBgkTUTfn5Y3BBlbGVhhdZV8";

$type = isset($_GET['type']) ? $_GET['type'] : 'apod';
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

if ($type == 'apod') {
    // Zapytanie o zdjęcie dnia z konkretną datą
    $url = "https://api.nasa.gov/planetary/apod?api_key={$apiKey}&date={$date}";
} else {
    // Zapytanie o radar asteroid (zawsze na dzisiaj)
    $today = date('Y-m-d');
    $url = "https://api.nasa.gov/neo/rest/v1/feed?start_date={$today}&end_date={$today}&api_key={$apiKey}";
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header('Content-Type: application/json');

$response = @file_get_contents($url);

if ($response === FALSE) {
    http_response_code(404);
    echo json_encode(["error" => "Błąd połączenia z serwerami NASA"]);
} else {
    echo $response;
}
?>