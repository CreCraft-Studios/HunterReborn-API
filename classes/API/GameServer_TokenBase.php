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

    require_once API_GAMESERVER;

    $token = $headers["x-ses-token"] ?? null;
    if (empty($token)) {
        http_response_code(401);
        exit();
    }

    require_once DATABASE;

    $userid=null;
    $sessionid=null;

    header("Content-Type: application/json");
    try {

        $session = DB::query("SELECT session_id, user_id, expire FROM gameserver_sessions WHERE token=:token", array(":token"=>hash("sha256", $token)));
        if (empty($session)) {
            DB::rollback();
            http_response_code(404);
            echo json_encode([
                "success"=>false,
                "reason"=>"Session not found",
                "code"=>404
            ]);
            exit();
        }

        $session = $session[0];

        if ($session["expire"]<=time()) {
            DB::begin_transaction();
            DB::query("DELETE FROM gameserver_sessions WHERE expire<=:time", array(":time"=>time()));
            DB::commit();
            http_response_code(404);
            echo json_encode([
                "success"=>false,
                "reason"=>"Expired session",
                "code"=>4041
            ]);
            exit();
        }

        $userid = $session["user_id"];
        $sessionid = $session["session_id"];
    } catch(Throwable $err) {
        error_log("Error with GameServer_TokenBase Message: ".$err->getMessage());
        DB::rollback();
        http_response_code(500);
        echo json_encode([
            "success"=> false,
            "reason"=>"Server Error",
            "code"=>500
        ]);
        exit();
    }
?>