<?php

    require_once ACCOUNT;
    require_once APIBASE;

    if ($_SERVER["REQUEST_METHOD"]==="OPTIONS") {
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        http_response_code(204);
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit();
    }


    header("Content-Type: application/json");

    $userid = Account::get_logged_in_user_id();

    if (!$userid) {
        http_response_code(401);
        echo '{"success": false, "reason": "Must be logged in"}';
        exit();
    }

    $profile = DB::query("SELECT display_name, hostname, hunterscore, avatar, avatar_url, gms, tokens FROM profiles WHERE user_id=:id", array(":id"=>$userid));
    
    if (empty($profile)) {
        http_response_code(404);
        echo '{"success":false,"reason":"Profile not found"}';
        exit();
    }
    $profile = $profile[0];
    
    $json = [
        "success"=>true,
        "profile"=>$profile
    ];
    echo json_encode($json);
    exit;

?>