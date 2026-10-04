<?php

    require_once ACCOUNT;
    require_once APIBASE;

    if ($_SERVER["REQUEST_METHOD"]==="OPTIONS") {
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        http_response_code(204);
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"]!=="POST") {
        http_response_code(405);
        exit();
    }

    header("Content-Type: application/json");

    $userid = Account::get_logged_in_user_id();

    if (!$userid) {
        http_response_code(403);
        echo '{"success":false, "reason":"Access Denied"}';
        exit();
    }

    $newName = $_POST["display_name"] ?? null;

    if ($newName==null) {
        http_response_code(400);
        echo '{"success":false, "reason":"Missing display_name"}';
        exit();
    }

    try {
        if (!Account::change_username($newName)) {
            http_response_code(500);
            echo '{"success":false, "reason":"Couldn\'t update display name"}';
            exit();
        }

        echo '{"success":true}';
    } catch(PDOException $err) {
        if ($err->errorInfo[1]===1062) {
            http_response_code(200);
            echo '{"success":false, "reason":"Name already exists"}';
            exit();
        }

        http_response_code(500);
        echo '{"success":false, "reason":"Couldn\'t update display name"}';
        exit();
    }
?>