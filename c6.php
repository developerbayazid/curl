<?php

$ch = curl_init('https://images.unsplash.com/photo-1771466883546-a988d001f5ba');

// curl_setopt($ch, CURLOPT_VERBOSE, 1);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

curl_exec($ch);

$info = curl_getinfo($ch);

print_r($info);