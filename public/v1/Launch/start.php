<?php
    require_once DATABASE;
    require_once LODGES;
    require_once APIBASE;
    require_once ACCOUNT;

    if ($_SERVER["REQUEST_METHOD"]==="OPTIONS") {
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        http_response_code(204);
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit();
    }

    $userid = Account::get_logged_in_user_id();
    if (!$userid) {
        http_response_code(401);
        header("Content-Type: application/json");
        echo '{"success"false,"reason":"Must be logged in"}';
        exit();
    }

    $startLocation = isset($_POST['start']) ? intval($_POST['start']) : null;
    $locationType = $_POST['loctype'] ?? null;
    $reserve = isset($_POST['reserve']) ? intval($_POST['reserve']) : null;
    $time = isset($_POST['time']) ? intval($_POST['time']) : null;
    $loadoutId = isset($_POST['loadout_id']) ? intval($_POST['loadout_id']) : -1;

    if ($startLocation===null || $locationType === null || $reserve===null || $time===null||$loadoutId===-1) {
        http_response_code(400);
        exit();
    }

    if ($locationType!="LODGE" && !str_starts_with($locationType, "TENT")) {
        http_response_code(400);
        exit();
    }
    
    $session = new stdClass();
    $session->access_token = bin2hex(random_bytes(32));
    $session->refresh_token = bin2hex(random_bytes(32));
    $session->session = bin2hex(random_bytes(20));
    $session->status="ok";

    $lodge = Lodges::getLodgeLocation($startLocation, $locationType);

    if (!$lodge->success) {
        http_response_code(400);
        exit();
    }

    try {
        DB::begin_transaction();

        DB::query("INSERT INTO game_sessions
        (user_id, token, refresh, session, start_time, lodge, reserve, x, y, z, dir_y, dir_x, dir_z, max_players, singleplayer)
        VALUES (:user_id, :token, :refresh, :session, :start_time, :lodge, :reserve, :x, :y, :z, :dir_y, :dir_x, :dir_z, :max_players, :singleplayer)
        ON DUPLICATE KEY UPDATE
        token = VALUES(token),
        refresh = VALUES(refresh),
        session = VALUES(session),
        start_time = VALUES(start_time),
        lodge = VALUES(lodge),
        reserve = VALUES(reserve),
        x=VALUES(x),
        y=VALUES(y),
        z=VALUES(z),
        dir_y=VALUES(dir_y),
        dir_x=VALUES(dir_x),
        dir_z=VALUES(dir_z)",
        array(":user_id"=>$userid, ":token"=>hash("sha256", $session->access_token),
        ":refresh"=>hash("sha256", $session->refresh_token),
        ":session"=>hash("sha256", $session->session),
        ":start_time"=>$time,
        ":lodge"=>$lodge->id,
        ":reserve"=>$reserve,
        ":x"=>$lodge->pos->x, ":y"=>$lodge->pos->y, ":z"=>$lodge->pos->z,
        ":dir_y"=>$lodge->dir->y, ":dir_x"=>$lodge->dir->x, ":dir_z"=>$lodge->dir->z, ":max_players"=>1, ":singleplayer"=>true));
        DB::commit();

        $json = json_encode($session, flags: JSON_THROW_ON_ERROR);
        echo $json;
        header("Content-Type: application/json");
        exit();
    } catch (JsonException $err) {
        error_log("start endpoint json exception {$err->getMessage()}");
        DB::rollback();
        http_response_code(500);
        exit();
    } 
    catch(Throwable $err) {
        error_log("start endpoint exception {$err->getMessage()}");
        DB::rollback();
        http_response_code(500);
        exit();
    }

    
?>