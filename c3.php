<?php
set_time_limit(0);

$ch = curl_init('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');

$filename = fopen('image.jpg', 'w');
curl_setopt($ch, CURLOPT_FILE, $filename);
curl_exec($ch);