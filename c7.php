<?php

$ch = curl_init('http://curl.test/form.php');

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_POSTFIELDS, "username=admin&password=123456&login=1");
$cookie_file = __DIR__ . '/cookies.txt';
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file);

echo curl_exec($ch);


$ch2 = curl_init('http://curl.test/form.php');
curl_setopt($ch2, CURLOPT_COOKIEFILE, $cookie_file);
curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);

echo curl_exec($ch2);

$ch3 = curl_init('http://curl.test/form.php');
curl_setopt($ch3, CURLOPT_COOKIEFILE, $cookie_file);
curl_setopt($ch3, CURLOPT_RETURNTRANSFER, true);

echo curl_exec($ch3);