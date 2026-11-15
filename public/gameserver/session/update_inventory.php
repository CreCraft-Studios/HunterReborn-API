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

    $changedItems = $_POST["inventory"] ?? null;
    if ($changedItems === null || empty($changedItems)) {
        http_response_code(400);
        echo json_encode([
                "success"=>false,
                "reason"=>"Missing JSON",
                "code"=>400
            ]);
        exit();
    }

    require_once DATABASE;

    try {
        $changedItems = json_decode($changedItems, true, flags:JSON_THROW_ON_ERROR);
        if (!is_array($changedItems)) {
            http_response_code(400);
            echo json_encode([
                "success"=>false,
                "reason"=>"JSON not array",
                "code"=>400
            ]);
            exit();
        }

        $updates=[];

        foreach($changedItems as $item) {
            if (!is_array($item)
                || !isset($item["guid"])
                || !is_string($item["guid"])
                || $item["guid"] === ""
                || !array_key_exists("units", $item)
                || !array_key_exists("metadata", $item)) {

                http_response_code(400);
                echo json_encode([
                    "success"=>false,
                    "reason"=>"Invalid json data provided.",
                    "code"=>400
                ]);
                exit();
            }

            if ($item["units"]!==null && !is_int($item["units"])) {
                http_response_code(400);
                echo json_encode([
                    "success"=>false,
                    "reason"=>"Units must be null or integer",
                    "code"=>400
                ]);
                exit();
            }

            if (!is_array($item["metadata"])) {
                http_response_code(400);
                echo json_encode([
                    "success"=>false,
                    "reason"=>"Missing metadata",
                    "code"=>400
                ]);
                exit();
            }

            if (!isset($item["item_id"]) || !is_int($item["item_id"])) {
                http_response_code(400);
                echo json_encode([
                    "success"=>false,
                    "reason"=>"Invalid item ID",
                    "code"=>400
                ]);
                exit();
            }

            $updates["G_".$item["guid"]] = $item;
        }
    } catch(JsonException $err) {
        error_log("Malformed json provided from gameserver ".$err->getMessage());
        http_response_code(400);
        echo json_encode([
                "success"=>false,
                "reason"=>"Not valid JSON",
                "code"=>400
        ]);
        exit();
    }


    DB::begin_transaction();
    try {
        $inventory = DB::query("SELECT user_id, items FROM inventory WHERE user_id=:id FOR UPDATE", array(":id"=>$userid));
        if (empty($inventory)) {
            DB::rollback();
            http_response_code(404);
            echo json_encode([
                "success"=>false,
                "reason"=>"Can't find profile",
                "code"=>404
            ]);
            exit();
        }

        $inventory=$inventory[0];
        $items = json_decode($inventory["items"], true, flags:JSON_THROW_ON_ERROR);

        foreach($items as $guid => &$item) {
            if (isset($updates[$guid])) {

                $itemToChange = $updates[$guid];

                if ($itemToChange["item_id"]!==$item["item_id"]) {
                    DB::rollback();
                    http_response_code(400);
                    echo json_encode([
                        "success"=>false,
                        "reason"=>"Mismatch item id and guid",
                        "code"=>400
                    ]);
                    exit();
                }

                if ($item["units"]!==null) {
                    $units = $itemToChange["units"];

                    if ($units<=0) {
                        unset($items[$guid]);
                        continue;
                    }
                    $item["units"] = $units;
                }

                $item["metadata"] = $itemToChange["metadata"];

                if (array_key_exists("direction", $itemToChange) && is_array($itemToChange["direction"])) {
                    if (!array_key_exists("x", $itemToChange["direction"])
                        || !array_key_exists("y", $itemToChange["direction"])
                        || !array_key_exists("z", $itemToChange["direction"])) {

                        DB::rollback();
                        http_response_code(400);
                        echo json_encode([
                            "success"=>false,
                            "reason"=>"direction is missing xyz value(s)",
                            "code"=>400
                        ]);
                        exit();
                    }

                    $item["direction"] = [
                        "x"=>$itemToChange["direction"]["x"],
                        "y"=>$itemToChange["direction"]["y"],
                        "z"=>$itemToChange["direction"]["z"]
                    ];
                }

                if (array_key_exists("position", $itemToChange) && is_array($itemToChange["position"])) {
                    if (!array_key_exists("x", $itemToChange["position"])
                        || !array_key_exists("y", $itemToChange["position"])
                        || !array_key_exists("z", $itemToChange["position"])) {

                        DB::rollback();
                        http_response_code(400);
                        echo json_encode([
                            "success"=>false,
                            "reason"=>"position is missing xyz value(s)",
                            "code"=>400
                        ]);
                        exit();
                    }

                    $item["position"] = [
                        "x"=>$itemToChange["position"]["x"],
                        "y"=>$itemToChange["position"]["y"],
                        "z"=> $itemToChange["position"]["z"]
                    ];
                }

                if (array_key_exists("remove_position", $itemToChange))
                    unset($item["position"]);

                if (array_key_exists("remove_direction", $itemToChange))
                    unset($item["direction"]);

                if (!empty($itemToChange["slot"]))
                    $item["slot"]=$itemToChange["slot"];
            }

            if (empty($item["metadata"]))
                $item["metadata"] = (object)[];
        }
        unset($item);
        //$items = array_values($items);

        $itemsJson = json_encode((object)$items, flags:JSON_THROW_ON_ERROR);
        DB::query("UPDATE inventory SET items=:items WHERE user_id=:id", array(":items"=>$itemsJson, ":id"=>$userid));
        DB::commit();
        echo json_encode([
                "success"=>true,
                "code"=>200]);

    } catch(JsonException $err) {
        error_log("Incorrect json data thrown error ".$err->getMessage());
        DB::rollback();
        http_response_code(500);
        echo json_encode([
                "success"=>false,
                "reason"=>"Server error",
                "code"=>500
            ]);
        exit();
    } 
    catch(Throwable $err) {
        error_log("Exception with update_inventory API ".$err->getMessage());
        DB::rollback();
        http_response_code(500);
        echo json_encode([
                "success"=>false,
                "reason"=>"Server error",
                "code"=>500
            ]);
        exit();
    }
?>