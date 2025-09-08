 <?php
// proxy_art.php

$url = $_GET['url'] ?? '';
if(!$url){
    http_response_code(400);
    exit('No URL specified');
}

// cURL ile resmi çek
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
$data = curl_exec($ch);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
curl_close($ch);

// Doğru Content-Type ile tarayıcıya gönder
header("Content-Type: $contentType");
echo $data