<?php

    require_once API_GAMESERVER_TOKEN;

    if ($sessionid===null || $userid===null) {
        http_response_code(500);
        echo json_encode([
            "success"=>false,
            "reason"=>"Server Error",
            "code"=>500
        ]);
        exit();
    }

    require_once DATABASE;
    try {
        DB::begin_transaction();
        DB::query("DELETE FROM gameserver_sessions WHERE session_id=:session_id AND user_id=:user_id", array(":session_id"=>$sessionid, ":user_id"=>$userid));
        DB::query("DELETE FROM game_sessions WHERE id=:session_id AND user_id=:user_id", array(":session_id"=>$sessionid, ":user_id"=>$userid));
        DB::commit();
        echo json_encode([
            "success"=>true,
            "code"=>200
        ]);
        exit();

    } catch(Throwable $err) {
        error_log("API Endpoint end exception ".$err->getMessage());
        DB::rollback();
        http_response_code(500);
        echo json_encode([
            "success"=>false,
            "reason"=>"Server Error",
            "code"=>500
        ]);
        exit();
    }

?>