<?php
    require_once SETUP;
    require_once ACCOUNT;
    require_once UTILS;

    //echo "hello";
    //Account::create(Utils::random_UUID(), "Cool_Boy_376");

    //SQL::create();
    $apikey = bin2hex(random_bytes(48));
    $gskey = bin2hex(random_bytes(48));

    echo "api key: $apikey</p>gs: $gskey</p>key hash: ".hash("sha256", $apikey)."</p>gs hash: ".hash("sha256", $gskey);
?>