<?php

echo "Welcome to beautiful world of curl PHP";

if (isset($_POST['secret']) && 'noodles' == $_POST['secret']) {
    echo "<br> Please have some noodles:";
}