<?php

$headers = [
    "Content-Type: application/json",
    "Authorization: Bearer DIH3I2ID2938WH3838WY",
    "Accept: application/json"
];

$ch = curl_init("http://curl.test/hello.php");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$result = curl_exec($ch);

if (curl_error($ch)) {
    echo curl_error($ch);
} else {
   // Separate headers and body
    $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $header = substr($result, 0, $header_size);
    $body = substr($result, $header_size);

    echo "<h3>Response Headers:</h3><pre>$header</pre>";
    echo "<h3>Response Body:</h3><pre>$body</pre>";
}