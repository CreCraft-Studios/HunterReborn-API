<?php

    require_once APIBASE;
    require_once ACCOUNT;

    if ($_SERVER["REQUEST_METHOD"]==="OPTIONS") {
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        http_response_code(204);
        exit();
    }

    header("Content-Type: application/json");

    if ($_SERVER["REQUEST_METHOD"]!=="POST") {
        http_response_code(405);
        echo '{"success":false,"reason":"Invalid method"}';
        exit();
    }

    $userid = Account::get_logged_in_user_id();
    if (!$userid) {
        http_response_code(403);
        echo '{"success":false,"reason":"Access Denied"}';
        exit();
    }

    Account::logout();
    echo '{"success":true}';
?>