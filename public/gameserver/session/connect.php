<?php
    if ($_SERVER["REQUEST_METHOD"]==="OPTIONS") {
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        http_response_code(204);
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] !=="POST") {
        http_response_code(405);
        exit();
    }

    require_once DATABASE;
    require_once API_GAMESERVER;

    header("Content-Type: application/json");

    $session = $_POST['session'] ?? null;

    if (!is_string($session) || $session==='') {
        http_response_code(401);
        exit();
    }

    $sql = "SELECT * FROM inventory WHERE user_id=:user_id;
    SELECT * FROM licenses WHERE user_id=:user_id;
    SELECT user_id, uuid, local, display_name, hostname, hunterscore, gender, avatar, avatar_body, avatar_url, gms FROM profiles WHERE user_id=:user_id;
    SELECT * FROM profile_levels WHERE user_id=:user_id;";

    try {
        $session = hash("sha256", $session);
        DB::begin_transaction();
        $game_session = DB::query("SELECT id, user_id, start_time, lodge, x, y, z, dir_y, dir_x, dir_z, max_players, singleplayer, reserve FROM game_sessions WHERE session=:session", array(":session"=>$session));
        if (empty($game_session)) {
            DB::rollback();
            http_response_code(404);
            exit();
        }
        $game_session = $game_session[0];
        $result = DB::queryAll($sql, array(":user_id"=>$game_session["user_id"]), array("inventory", "licenses", "profiles", "levels"), array("inventory", "licenses", "profiles", "levels"));
        if (empty($result["inventory"]) || empty($result["licenses"]) || empty($result["profiles"]) || empty($result["levels"])) {
            DB::rollback();
            http_response_code(404);
            exit();
        }

        //If this is true then the users account isn't finished being setup as they haven't set a username yet
        if ($result["profiles"]["display_name"]===null || $result["profiles"]["hostname"]===null) {
            DB::rollback();    
            http_response_code(400);
            exit();
        }

        unset($result["levels"]["user_id"]);
        unset($result["inventory"]["user_id"]);
        unset($result["licenses"]["user_id"]);

        $result["levels"]["tracking"] = json_decode($result["levels"]["tracking"], flags: JSON_THROW_ON_ERROR);
        $result["levels"]["spotting"] = json_decode($result["levels"]["spotting"], flags: JSON_THROW_ON_ERROR);
        $result["levels"]["shooting"] = json_decode($result["levels"]["shooting"], flags: JSON_THROW_ON_ERROR);

        $result["levels"]["tracking_xp"] = json_decode($result["levels"]["tracking_xp"], flags: JSON_THROW_ON_ERROR);
        $result["levels"]["spotting_xp"] = json_decode($result["levels"]["spotting_xp"], flags: JSON_THROW_ON_ERROR);
        $result["levels"]["shooting_xp"] = json_decode($result["levels"]["shooting_xp"], flags: JSON_THROW_ON_ERROR);

        $result["inventory"]["items"] = json_decode($result["inventory"]["items"], flags: JSON_THROW_ON_ERROR);

        $game_session["singleplayer"] = (bool)$game_session["singleplayer"];
        $result["inventory"]["own_upgrade_capacity"] = (bool)$result["inventory"]["own_upgrade_capacity"];
        $result["inventory"]["own_small_item_pouch_01"] = (bool)$result["inventory"]["own_small_item_pouch_01"];
        $result["inventory"]["own_small_item_pouch_02"] = (bool)$result["inventory"]["own_small_item_pouch_02"];
        $result["inventory"]["own_small_item_pouch_03"] = (bool)$result["inventory"]["own_small_item_pouch_03"];
        $result["inventory"]["own_small_weapon_holster_01"] = (bool)$result["inventory"]["own_small_weapon_holster_01"];
        $result["inventory"]["own_waterfowl_caller_necklace"] = (bool)$result["inventory"]["own_waterfowl_caller_necklace"];
        $result["inventory"]["own_dog_gps_collar_01"] = (bool)$result["inventory"]["own_dog_gps_collar_01"];

        $result["game_session"] = $game_session;

        

        $gs_token = bin2hex(random_bytes(32));
        $gs_expire = time() + (9 * 60 * 60);
        DB::query("INSERT INTO gameserver_sessions (session_id, user_id, token, expire) VALUES (:session_id, :user_id, :token, :expire)", array(":session_id"=>$game_session["id"], ":user_id"=>$game_session["user_id"], ":token"=>hash("sha256", $gs_token), ":expire"=>$gs_expire));

        $result["server"]["token"]=$gs_token;

        $json = json_encode($result, flags: JSON_THROW_ON_ERROR);
        $json = str_replace('"metadata": []', '"metadata": {}', $json);
        DB::commit();
        echo $json;
        exit();
    } catch(JsonException $err) {
        error_log("Connect endpoint json decode error ".$err->getMessage());
        DB::rollback();
        http_response_code(500);
        echo '{"success":false}';
        exit();
    } 
    catch(Throwable $err) {
        error_log("connect endpoint exception ".$err->getMessage());
        DB::rollback();
        http_response_code(500);
        echo '{"success":false}';
        exit();
    }
?>