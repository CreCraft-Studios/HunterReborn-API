<?php

    require_once DATABASE;
    require_once APIBASE;

    if ($_SERVER["REQUEST_METHOD"]==="OPTIONS") {
        header("Access-Control-Allow-Method: POST, OPTIONS");
        http_response_code(204);
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"]!=="POST") {
        http_response_code(405);
        exit();
    }

    header("Content-Type: application/json");

    require_once ACCOUNT;
    $userid = Account::get_logged_in_user_id();

    if (!$userid) {
        http_response_code(401);
        echo '{"success":false}';
        exit();
    }

    $delete = $_POST["delete"] ?? null;
    if ($delete===null || $delete!=="DELETE-MY-ACCOUNT") {
        http_response_code(400);
        echo '{"success": false}';
        exit();
    }

    $success = Account::delete();
    if ($success)
        echo '{"success": true}';
    else echo '{"success": false}';
?>