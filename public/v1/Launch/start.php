<?php
    require_once DATABASE;
    require_once LODGES;

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit();
    }

    $token = $_POST['oauth_access_token'] ?? null;
    $start = isset($_POST['start']) ? intval($_POST['start']) : null;
    $locationType = $_POST['loctype'] ?? null;
    $reserve = isset($_POST['reserve']) ? intval($_POST['reserve']) : null;
    $time = isset($_POST['time']) ? intval($_POST['time']) : null;
    $loadoutId = isset($_POST['loadout_id']) ? intval($_POST['loadout_id']) : -1;

    if ($token==null || $start==null || $locationType == null || $reserve==null || $time==null||$loadoutId==-1) {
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

    $lodge = Lodges::getLodgeLocation($start);

    if (!$lodge->success) {
        http_response_code(400);
        exit();
    }

    DB::query("INSERT INTO game_sessions (user_id, token, refresh, session, start_time, lodge, x, y, z, dir_y, dir_x, dir_z, max_players, singleplayer) VALUES (:user_id, :token, :refresh, :session, :start_time, :lodge, :x, :y, :z, :dir_y, :dir_x, :dir_z, :max_players, :singleplayer)",
    array(":user_id"=>6, ":token"=>hash("sha256", $session->access_token),
    ":refresh"=>hash("sha256", $session->refresh_token),
    ":session"=>hash("sha256", $session->session),
    ":start_time"=>$start,
    ":lodge"=>$lodge->id,
    ":x"=>$lodge->pos->x, ":y"=>$lodge->pos->y, ":z"=>$lodge->pos->z,
    ":dir_y"=>$lodge->dir->y, ":dir_x"=>$lodge->dir->x, ":dir_z"=>$lodge->dir->z, ":max_players"=>1, ":singleplayer"=>true));

    echo json_encode($session);
    header("Content-Type: application/json");
    exit();
?>