 <?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$apiUrl = 'YOUR /API/NOWPLAYING URL';
$apiKey = 'YOUR API KEY';

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $apiKey"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if($httpCode === 200 && $response){
    echo $response;
} else {
    echo json_encode(["now_playing"=>["song"=>["title"=>"Live Stream","artist"=>""]]]);
}
?>
