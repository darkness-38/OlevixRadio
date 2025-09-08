 <?php
// MP3 stream için proxy
header('Content-Type: audio/mpeg');
header('Cache-Control: no-cache');
header('Access-Control-Allow-Origin: *');

$streamUrl = 'YOUR .MP3 URL';

$ch = curl_init($streamUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, false); // true olursa memory dolabilir
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_exec($ch);
curl_close($ch);
?>
