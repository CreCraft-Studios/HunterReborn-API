<?php

    header("Access-Control-Allow-Origin: http://webgui");
    if ($_SERVER["REQUEST_METHOD"]==="OPTIONS") {
        header("Access-Control-Allow-Methods: OPTIONS, POST");
        header("Access-Control-Allow-Headers: Authorization, Content-Type");
        http_response_code(204);
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"]!=="POST") {
        http_response_code(405);
        exit();
    }

    try {
        /*$body = file_get_contents("php://input");
        $json = json_decode($body, true, flags:JSON_THROW_ON_ERROR);
        if (!is_array($json) || array_is_list($json)) {
            http_response_code(400);
            exit();
        }*/

        $mapping = $_POST["mapping"] ?? null;
        $oauth_token = $_POST["oauth_access_token"] ?? null;

        if ($mapping===null || $oauth_token===null) {
            http_response_code(400);
            exit();
        }

        require_once JWT;
        require_once DATABASE;

        $jwt = new JWT();
        $result = $jwt->verify($oauth_token);
        if ($result===false) {
            http_response_code(401);
            exit();
        }

        if (!isset($result["exp"]) || (isset($result["exp"]) && $result["exp"]<=time())) {
            http_response_code(401);
            exit();
        }

        $oauth_token = hash("sha256", $result["jti"]);


        DB::begin_transaction();
        $userid = DB::query("SELECT user_id FROM game_sessions WHERE token=:token AND user_id=:id", array(":token"=>$oauth_token, ":id"=>$result["user_id"]));
        if (empty($userid)) {
            DB::rollback();
            http_response_code(412);
            exit();
        }

        $userid=$userid[0]["user_id"];

        $inventory = DB::query("SELECT items FROM inventory WHERE user_id=:id FOR UPDATE", array(":id"=>$userid));
        if (empty($inventory)) {
            DB::rollback();
            http_response_code(404);
            exit();
        }

        $item_locs = json_decode($mapping, true, flags: JSON_THROW_ON_ERROR);
        try {
            $current_inventory_layout = json_decode($inventory[0]["items"], true, flags: JSON_THROW_ON_ERROR);
        } catch(JsonException $err) {
            DB::rollback();
            error_log("move_multiple2 grabbing items from database inventory decode json exception {$err->getMessage()}");
            http_response_code(500);
            exit();
        }

        if (!is_array($item_locs) || !array_is_list($item_locs)) {
            DB::rollback();
            http_response_code(400);
            exit();
        }

        if (!is_array($current_inventory_layout))
            throw new UnexpectedValueException("Invalid inventory items json data in database");

        require_once ITEM_INFOS;
        //Looping through the item mapping as well as the players inventory and checking if the item is allowed to go in said slots.
        $current_guids = [];
        foreach($item_locs as $locs) {
            if (!is_array($locs) || !isset($locs["item_guid"], $locs["slot_id"]) || !is_int($locs["item_guid"]) || !is_int($locs["slot_id"])) {
                DB::rollback();
                http_response_code(400);
                exit();
            }



            if (isset($current_guids[$locs["item_guid"]])) {
                DB::rollback();
                http_response_code(422);
                exit();
            }

            $key = "G_".$locs["item_guid"];

            if (!isset($current_inventory_layout[$key])) {
                DB::rollback();
                http_response_code(422);
                exit();
            }

            $item_id = $current_inventory_layout[$key]["item_guid"];

            if (!Item_Info::can_item_go_in_slot($item_id, $locs["slot_id"])) {
                DB::rollback();
                http_response_code(422);
                exit();
            }

            $current_inventory_layout[$key]["slot"] = $locs["slot_id"];
            $current_guids[$locs["item_guid"]]=true;

            /*foreach($current_inventory_layout as &$i) {
                if (isset($i["metadata"]) && $i["metadata"]===[])
                    $i["metadata"]=(object)[];
                if ($i["guid"]===(string)$locs["item_guid"]) {
                    $item_id = $i["item_id"];
                    if (!Item_Info::can_item_go_in_slot($item_id, $locs["slot_id"])) {
                        DB::rollback();
                        http_response_code(422);
                        exit();
                    }

                    $item["slot"] = $locs["slot_id"];
                    $guid_exist=true;
                    $current_guids[$locs["item_guid"]]=true;
                    break;
                }
            }
            unset($item);*/

            /*if (!$guid_exist) {
                DB::rollback();
                http_response_code(422);
                exit();
            }*/
        }

        foreach($current_inventory_layout as &$i) {
                if (isset($i["metadata"]) && $i["metadata"] === [])
                        $i["metadata"]= (object)[];
            }
            unset($i);

        $inventory_json = json_encode($current_inventory_layout, JSON_THROW_ON_ERROR);
        DB::query("UPDATE inventory SET items=:items WHERE user_id=:id", array(":items"=>$inventory_json, ":id"=>$userid));
        DB::commit();

    }   catch(JsonException $err) {
        error_log("client sent incorrect json. Exception {$err->getMessage()}");
        DB::rollback();
        http_response_code(400);
        exit();
    } 
    catch (Throwable $err) {
        error_log("move_multiple2 endpoint exception {$err->getMessage()}");
        DB::rollback();
        http_response_code(500);
        exit();
    }

    header("Content-Type: application/json");
    //header("Access-Control-Allow-Credentials: true");
    header("Vary: Origin");
    header("Cache-Control: no-cache");
    http_response_code(200);
    echo json_encode(null);
    exit();
?>