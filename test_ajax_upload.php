<?php

$imagePath = __DIR__ . '/public/assets/farmfresh/img/team-1.jpg';

if (!file_exists($imagePath)) {
    die("File not found: $imagePath\n");
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/user/analyze-face-snapshot');
curl_setopt($ch, CURLOPT_POST, true);
$cfile = new CURLFile($imagePath, mime_content_type($imagePath), 'photo.jpg');
$data = [
    'photo' => $cfile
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
