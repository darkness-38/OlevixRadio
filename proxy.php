 <?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$apiKey = 'YOUR_API_KEY';
$baseUrl = 'https://YOUR_URI/api';

function fetchAPI($url, $apiKey){
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $apiKey"]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($httpCode===200 && $response) ? json_decode($response,true) : [];
}

// Şu an çalan
$nowPlaying = fetchAPI("$baseUrl/nowplaying/olevix_radio",$apiKey);

// Son 3
$history = fetchAPI("$baseUrl/history/olevix_radio?limit=3",$apiKey);

// Sıradaki 3
$queue = fetchAPI("$baseUrl/queue/olevix_radio?limit=3",$apiKey);

echo json_encode([
    "now_playing" => $nowPlaying["now_playing"] ?? ["song"=>["title"=>"Live Stream","artist"=>""]],
    "history" => $history["history"] ?? [],
    "next_up" => $queue["queue"] ?? []
]);