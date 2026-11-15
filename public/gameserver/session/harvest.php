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

    $animal = $_POST["animal"] ?? null;
    $score = $_POST["score"] ?? null;
    $type = $_POST["type"] ?? null;
    $css = $_POST["css"] ?? null;
    $disqualified = $_POST["disqualified"] ?? null;
    $animal_id = $_POST["animal_id"] ?? null;
    $disqualified = filter_var($disqualified, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);

    if ($type==="")
        $type=null;

    error_log("Data received: '".$disqualified."'");

    if ($animal_id===null || !is_string($animal_id) || $animal === null || !is_string($animal) || $score === null || $css === null || $disqualified === null || !is_string($score) || !is_string($css) || !is_bool($disqualified) || ($type!==null && (!is_string($type) || strlen($type)!==1))) {
        http_response_code(400);
        echo json_encode([
            "success"=>false,
            "reason"=>"Missing or malformed JSON data.",
            "code"=>400
        ]);
        exit();
    }
    $score = filter_var($score, FILTER_VALIDATE_FLOAT, FILTER_NULL_ON_FAILURE);
    $css = filter_var($css, FILTER_VALIDATE_FLOAT, FILTER_NULL_ON_FAILURE);
    $animal_id = filter_var($animal_id, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);
    if ($score===null || $css===null || !is_finite($score) || !is_finite($css) || $score<0 || $css<0 || $animal_id===null || !is_finite($animal_id) || $animal_id<0 || $animal_id>106) {
        http_response_code(400);
        echo json_encode([
            "success"=>false,
            "reason"=>"Missing or malformed JSON data",
            "code"=>400
        ]);
        exit();
    }

    require_once DATABASE;
    try {
        $json = json_decode($animal, true, flags: JSON_THROW_ON_ERROR);
        if (!is_array($json) || !isset($json["shots"]) || !isset($json["score"]) || !is_array($json["shots"])) {
            http_response_code(400);
            echo json_encode([
                "success"=>false,
                "reason"=>"Malformed JSON array",
                "code"=>400
            ]);
            exit();
        }

        $antlers = json_encode($json["score"], flags: JSON_THROW_ON_ERROR);
        $shots = json_encode($json["shots"], flags: JSON_THROW_ON_ERROR);
        $animal_json = json_encode($json["data"], flags: JSON_THROW_ON_ERROR);

        DB::begin_transaction();
        DB::query("INSERT INTO harvests (hunt_id, user_id, harvest_time, score_json, shot_json, animal_json, score, type, css, disqualified, animal_id) VALUES (:hunt_id, :user_id, :time, :json, :shot, :animal_json, :score, :type, :css, :dis, :animal_id)", array(":hunt_id"=>$sessionid, ":user_id"=>$userid, ":time"=>time(), ":json"=>$antlers, ":shot"=>$shots, ":animal_json"=>$animal_json, ":score"=>$score, ":type"=>$type, ":css"=>$css, ":dis"=>(int)$disqualified, ":animal_id"=>$animal_id));
        $harvestId = intval(DB::last_insert_id());

        if (!$disqualified) {
            $balance = DB::query("SELECT gms FROM profiles WHERE user_id=:id FOR UPDATE", array(":id"=>$userid));
            if (empty($balance)) {
                DB::rollback();
                http_response_code(500);
                echo json_encode([
                    "success"=>false,
                    "reason"=>"Profile can't be found",
                    "code"=>500
                ]);
                exit();
            }
            $balance = $balance[0]["gms"];

            $balance = $balance + intval($css * 2.5);
            DB::query("UPDATE profiles SET gms=:gms WHERE user_id=:id", array(":gms"=>$balance, ":id"=>$userid));
            DB::commit();

            echo json_encode([
                "success"=>true,
                "balance"=>$balance,
                "harvest_id"=>$harvestId,
                "code"=>200
            ]);
            exit();
        }

        DB::commit();
        echo json_encode([
            "success"=>true,
            "harvest_id"=>$harvestId,
            "code"=>200
        ]);
        exit();

    } catch(JsonException $err) {
        error_log("Malformed JSON for harvest from gameserver ".$err->getMessage());
        DB::rollback();
        http_response_code(400);
        echo json_encode([
            "success"=>false,
            "reason"=>"Malformed JSON data",
            "code"=>400
        ]);
        exit();
    } catch(Throwable $err) {
        error_log("Server error with harvest ".$err->getMessage());
        DB::rollback();
        http_response_code(500);
        echo json_encode([
            "success"=>false,
            "reason"=>"Internal Server Error",
            "code"=>500
        ]);
        exit();
    }

?>