<?php

    if ($_SERVER["REQUEST_METHOD"]!=="POST") {
        http_response_code(405);
        exit();
    }

    require_once DATABASE;
    require_once API_GAMESERVER;

    try {
        DB::begin_transaction();
        DB::query("CREATE TEMPORARY TABLE expired_sessions AS select user_id FROM gameserver_sessions WHERE expire <= NOW()");
        DB::query("DELETE FROM gameserver_sessions WHERE expire <= NOW()");
        DB::query("DELETE FROM game_sessions WHERE user_id IN (SELECT user_id FROM expired_sessions)");
        DB::query("DROP TEMPORARY TABLE expired_sessions");
        DB::query("DELETE FROM login_sessions WHERE expire <=NOW()");
        DB::commit();
        http_response_code(204);
    } catch(Throwable $err) {
        error_log("Exception with cleanup job: ".$err->getMessage());
        http_response_code(500);
    }

?>