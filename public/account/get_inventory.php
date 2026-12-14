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

    $inventory = DB::query("SELECT items, own_upgrade_capacity, own_small_item_pouch_01, own_small_item_pouch_02, own_small_item_pouch_03, own_small_weapon_holster_01, own_waterfowl_caller_necklace, own_dog_gps_collar_01 FROM inventory WHERE user_id=:id", array(":id"=>$userid));

    if (empty($inventory)) {
        http_response_code(404);
        echo '{"success":false,"reason":"Profile not found"}';
        exit();
    }

    $inventory = $inventory[0];

    $json = [
        "success"=>true,
        "inventory"=>$inventory
    ];
    echo json_encode($json);
    exit();

?>