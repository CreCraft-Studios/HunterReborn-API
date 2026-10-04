<?php

    require_once DATABASE;
    header("Content-Type: application/json");

    if ($_SERVER["REQUEST_METHOD"] !=="POST") {
        http_response_code(405);
        exit();
    }

    $session = $_POST['session'] ?? null;
    $apiToken = $_POST['token'] ?? null;

    if ($session===null || $apiToken==null) {
        http_response_code(401);
        exit();
    }

    $session = hash("sha256", $session);

    $game_session = DB::query("SELECT id, user_id, start_time, lodge, x, y, z, dir_y, dir_x, dir_z, max_players, singleplayer, reserve FROM game_sessions WHERE id = :id", array(":id"=>31))[0];

    if (!$game_session) {
        http_response_code(404);
        exit();
    }

    $sql = "SELECT * FROM inventory WHERE user_id=:user_id;
    SELECT * FROM licenses WHERE user_id=:user_id;
    SELECT user_id, uuid, local, display_name, hostname, hunterscore, gender, avatar, avatar_body, avatar_url, gms FROM profiles WHERE user_id=:user_id;
    SELECT * FROM profile_levels WHERE user_id=:user_id;";

    $result = DB::queryAll($sql, array(":session"=>$session, ":user_id"=>$game_session["user_id"]), array("inventory", "licenses", "profiles", "levels"), array("inventory", "licenses", "profiles", "levels"));

    unset($result["levels"]["user_id"]);
    unset($result["inventory"]["user_id"]);
    unset($result["licenses"]["user_id"]);

    $result["levels"]["tracking"] = json_decode($result["levels"]["tracking"]);
    $result["levels"]["spotting"] = json_decode($result["levels"]["spotting"]);
    $result["levels"]["shooting"] = json_decode($result["levels"]["shooting"]);

    $result["levels"]["tracking_xp"] = json_decode($result["levels"]["tracking_xp"]);
    $result["levels"]["spotting_xp"] = json_decode($result["levels"]["spotting_xp"]);
    $result["levels"]["shooting_xp"] = json_decode($result["levels"]["shooting_xp"]);

    $result["inventory"]["items"] = json_decode($result["inventory"]["items"]);

    $game_session["singleplayer"] = (bool)$game_session["singleplayer"];
    $result["inventory"]["own_upgrade_capacity"] = (bool)$result["inventory"]["own_upgrade_capacity"];
    $result["inventory"]["own_small_item_pouch_01"] = (bool)$result["inventory"]["own_small_item_pouch_01"];
    $result["inventory"]["own_small_item_pouch_02"] = (bool)$result["inventory"]["own_small_item_pouch_02"];
    $result["inventory"]["own_small_item_pouch_03"] = (bool)$result["inventory"]["own_small_item_pouch_03"];
    $result["inventory"]["own_small_weapon_holster_01"] = (bool)$result["inventory"]["own_small_weapon_holster_01"];
    $result["inventory"]["own_waterfowl_caller_necklace"] = (bool)$result["inventory"]["own_waterfowl_caller_necklace"];
    $result["inventory"]["own_dog_gps_collar_01"] = (bool)$result["inventory"]["own_dog_gps_collar_01"];

    $result["game_session"] = $game_session;

    echo json_encode($result);
    exit();
?>