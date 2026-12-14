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
        $changedItems = json_decode($changedItems, false, flags:JSON_THROW_ON_ERROR);
        if (!is_object($changedItems)){
            http_response_code(400);
            echo json_encode([
                "success"=>false,
                "reason"=>"JSON not an object",
                "code"=>400
            ]);
            exit();
        }

        $updates=[];

        foreach($changedItems as $item) {
            if (!is_object($item)
                || !isset($item->guid)
                || !is_string($item->guid)
                || $item->guid === ""
                || !property_exists($item, "units")
                || !property_exists($item, "metadata")) {

                http_response_code(400);
                echo json_encode([
                    "success"=>false,
                    "reason"=>"Invalid json data provided.",
                    "code"=>400
                ]);
                exit();
            }

            if ($item->units!==null && !is_int($item->units)) {
                http_response_code(400);
                echo json_encode([
                    "success"=>false,
                    "reason"=>"Units must be null or integer",
                    "code"=>400
                ]);
                exit();
            }

            if (!is_object($item->metadata)) {
                http_response_code(400);
                echo json_encode([
                    "success"=>false,
                    "reason"=>"Invalid metadata",
                    "code"=>400
                ]);
                exit();
            }

            if (!isset($item->item_id) || !is_int($item->item_id)) {
                http_response_code(400);
                echo json_encode([
                    "success"=>false,
                    "reason"=>"Invalid item ID",
                    "code"=>400
                ]);
                exit();
            }

            $updates["G_".$item->guid] = $item;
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
        $items = json_decode($inventory["items"], false, flags:JSON_THROW_ON_ERROR);

        if (!is_object($items))
            throw new UnexpectedValueException("Invalid inventory format");

        foreach($items as $guid => &$item) {
            if (isset($updates[$guid])) {

                $itemToChange = $updates[$guid];

                if ($itemToChange->item_id!==$item->item_id) {
                    DB::rollback();
                    http_response_code(400);
                    echo json_encode([
                        "success"=>false,
                        "reason"=>"Mismatch item id and guid",
                        "code"=>400
                    ]);
                    exit();
                }

                if ($item->units!==null) {
                    $units = $itemToChange->units;

                    if ($units<=0) {
                        unset($items->{$guid});
                        continue;
                    }
                    $item->units = $units;
                }

                if (property_exists($itemToChange, "metadata") && is_object($itemToChange->metadata))
                    $item->metadata=$itemToChange->metadata;

                if (property_exists($itemToChange, "direction") && is_object($itemToChange->direction)) {
                    if (!property_exists($itemToChange->direction, "x")
                    || !property_exists($itemToChange->direction, "y")
                    || !property_exists($itemToChange->direction, "z")) {

                        DB::rollback();
                        http_response_code(400);
                        echo json_encode([
                            "success"=>false,
                            "reason"=>"direction is missing xyz value(s)",
                            "code"=>400
                        ]);
                        exit();
                    }

                    $item->direction = $itemToChange->direction;
                }

                if (property_exists($itemToChange, "position") && is_object($itemToChange->position)) {
                    if (!is_object($itemToChange->position)
                        || !property_exists($itemToChange->position, "x")
                        || !property_exists($itemToChange->position, "y")
                        || !property_exists($itemToChange->position, "z")) {

                        DB::rollback();
                        http_response_code(400);
                        echo json_encode([
                            "success"=>false,
                            "reason"=>"position is missing xyz value(s)",
                            "code"=>400
                        ]);
                        exit();
                    }

                    $item->position = $itemToChange->position;
                }

                if (property_exists($itemToChange, "remove") && is_array($itemToChange->remove)) {
                    foreach($itemToChange->remove as $remove)
                        unset($item->{$remove});
                }

                if (property_exists($itemToChange, "slot"))
                    $item->slot = $itemToChange->slot;
            }
        }
        unset($item);

        $itemsJson = json_encode($items, flags:JSON_THROW_ON_ERROR);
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