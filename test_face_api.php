<?php

$apiKey = 'tdAGd1Jv7BWqp13Y90s2szD7V26Cxztv';
$apiSecret = 'gqcx2uEeGCKVcxwaDsU3MYcnQtM0NEk2';
$imagePath = __DIR__ . '/public/assets/farmfresh/img/team-1.jpg';

if (!file_exists($imagePath)) {
    die("File not found: $imagePath\n");
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api-us.faceplusplus.com/facepp/v3/detect');
curl_setopt($ch, CURLOPT_POST, true);
$cfile = new CURLFile($imagePath);
$data = [
    'api_key' => $apiKey,
    'api_secret' => $apiSecret,
    'return_attributes' => 'age,emotion',
    'image_file' => $cfile
];
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
if(curl_errno($ch)){
    echo 'Curl error: ' . curl_error($ch) . "\n";
}
curl_close($ch);

echo "HTTP Code: $httpcode\n";
echo "Response: $response\n";
