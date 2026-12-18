<?php

    require_once APIBASE;
    require_once ACCOUNT;

    if ($_SERVER["REQUEST_METHOD"]==="OPTIONS") {
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        http_response_code(204);
        exit();
    }

    header("Content-Type: application/json");

    if ($_SERVER["REQUEST_METHOD"]!=="POST") {
        http_response_code(405);
        echo '{"success": false, "reason": "Incorrect Method"}';
        exit();
    }

    $userid = Account::get_logged_in_user_id();

    if (!$userid) {
        http_response_code(401);
        echo '{"success": false, "reason": "Must be logged in"}';
        exit();
    }

    $item_id = isset($_POST["item_id"]) ? filter_var($_POST["item_id"], FILTER_VALIDATE_INT) : null;
    $amount = isset($_POST["amount"]) ? filter_var($_POST["amount"], FILTER_VALIDATE_INT) : null;

    if ($item_id===null || $amount===null || $amount<1
    || $item_id===false || $amount===false) {
        http_response_code(400);
        echo '{"success": false, "reason": "Missing needed POST data"}';
        exit();
    }

    if ($amount>20) {
        http_response_code(400);
        echo '{"success":false,"reason":"Can\'t purchase more than 20 units at once"}';
        exit();
    }

    try {
        $items = json_decode(file_get_contents(JSON."items.json"), false, 20, JSON_THROW_ON_ERROR);
        if (!property_exists($items, "I_$item_id")) {
            http_response_code(400);
            echo '{"success":false,"reason":"Invalid item id"}';
            exit();
        }


        $item = $items->{"I_$item_id"};

        if ($item===null || $item->id!=$item_id) {
            http_response_code(400);
            echo '{"success": false, "reason": "Incorrect data"}';
            exit();
        }

        if ($amount>1 && !$item->canOwnMultiple) {
                http_response_code(400);
                echo '{"success":false,"reason":"Can\'t purchase more than 1"}';
                exit();
        }

        if ($item->notBuyable) {
            http_response_code(400);
            echo '{"success":false,"reason":"Can\'t purchase this item"}';
            exit();
        }

        require_once DATABASE;
        DB::begin_transaction();

        $inventory = DB::query("SELECT * FROM inventory WHERE user_id=:id FOR UPDATE", array(":id"=>$userid));
        $balance = DB::query("SELECT gms FROM profiles WHERE user_id=:id FOR UPDATE", array(":id"=>$userid));

        if (empty($inventory))
            throw new RuntimeException("Inventory row not found");

        if (empty($balance))
            throw new RuntimeException("gms row not found");

        $inventory = $inventory[0];
        $balance = $balance[0]["gms"];

        $price = $item->price * $amount;

        if ($price>$balance) {
            DB::rollback();
            echo '{"success":false, "reason":"Not enough gm$"}';
            exit();
        }

        $balance -= $price;        

            $ownedColumns = [
                    92=>"own_upgrade_capacity",
                    178=>"own_small_item_pouch_01",
                    179=>"own_small_item_pouch_02",
                    180=>"own_small_item_pouch_03",
                    181=>"own_small_weapon_holster_01",
                    674=>"own_dog_gps_collar_01",
                    782=>"own_waterfowl_caller_necklace"
            ];
            
            if (isset($ownedColumns[$item_id])) {
                $column_name = $ownedColumns[$item_id];
                if (!$inventory[$column_name]) {
                    DB::query("UPDATE inventory SET ".$column_name." = TRUE WHERE user_id=:id", array(":id"=>$userid));
                } else {
                    DB::rollback();
                    echo '{"success":false,"reason":"Already own this item"}';
                    exit();
                }
            }

            $ownedItems = json_decode($inventory["items"], false, 20, JSON_THROW_ON_ERROR);
            if (!is_object($ownedItems))
                throw new RuntimeException("Invalid inventory format");

            $newItem = (object)[];
            foreach($ownedItems as $key => $invItem) {
                if ($invItem->item_id === $item->id) {
                    if ($item->canOwnMultiple) {
                        for($i=0; $i<$amount; $i++) {
                            $guid = generate_random_guid($ownedItems);

                            $newItem = (object)[
                                "item_id"=>$item->id,
                                "slot"=>0,
                                "guid"=>$guid,
                                "metadata"=>new stdClass(),
                                "units"=>$item->units
                            ];

                            $ownedItems->{"G_".$guid} = $newItem;
                        }

                        $newItemsJson = json_encode($ownedItems, flags: JSON_THROW_ON_ERROR);
                        DB::query("UPDATE inventory SET items=:items WHERE user_id=:id", array(":items"=>$newItemsJson, ":id"=>$userid));
                        DB::query("UPDATE profiles SET gms=:balance WHERE user_id=:id", array(":id"=>$userid, ":balance"=>$balance));
                        DB::commit();
                        echo json_encode([
                            "success"=>true,
                            "balance"=>$balance
                        ]);

                        $hunt = DB::query("SELECT session FROM game_sessions WHERE user_id=:user_id", array($userid));
                        if (!empty($hunt)) {
                            $hunt = $hunt[0]["session"];
                            require_once HTTP_GAME_SERVER;

                            $result = HTTPGameServer::send_post("api_server/add_item", ["x-session: $hunt"], ["item"=>$newItem]);
                            if ($result["code"]===404) {
                                DB::begin_transaction();
                                DB::query("DELETE FROM gameserver_sessions WHERE user_id=:user_id", array(":user_id"=>$userid));
                                DB::query("DELETE FROM game_sessions WHERE user_id=:user_id", array(":user_id"=>$userid));
                                DB::commit();
                            }
                        }

                        exit();
                    } else {
                        DB::rollback();
                        echo json_encode([
                                "success"=>false,
                                "reason"=>"Can only have one of ".$item->name
                        ]);
                        exit();
                    }
                }
            }

            for($i=0; $i<$amount; $i++) {
                $guid = generate_random_guid($ownedItems);

                $newItem = (object)[
                                "item_id"=>$item->id,
                                "slot"=>0,
                                "guid"=>$guid,
                                "metadata"=>new stdClass(),
                                "units"=>$item->units
                            ];

                            $ownedItems->{"G_".$guid} = $newItem;
            }

            $newItemsJson = json_encode($ownedItems, flags: JSON_THROW_ON_ERROR);

            DB::query("UPDATE inventory SET items=:items WHERE user_id=:id", array(":items"=>$newItemsJson, ":id"=>$userid));
            DB::query("UPDATE profiles SET gms=:balance WHERE user_id=:id", array(":id"=>$userid, ":balance"=>$balance));
            DB::commit();
            echo json_encode([
                "success"=>true,
                "balance"=>$balance
            ]);

            $hunt = DB::query("SELECT session FROM game_sessions WHERE user_id=:user_id", array($userid));
                        if (!empty($hunt)) {
                            $hunt = $hunt[0]["session"];
                            require_once HTTP_GAME_SERVER;

                            $result = HTTPGameServer::send_post("api_server/add_item", ["x-session: $hunt"], ["item"=>$newItem]);
                            if ($result["code"]===404) {
                                DB::begin_transaction();
                                DB::query("DELETE FROM gameserver_sessions WHERE user_id=:user_id", array(":user_id"=>$userid));
                                DB::query("DELETE FROM game_sessions WHERE user_id=:user_id", array(":user_id"=>$userid));
                                DB::commit();
                            }
                        }
            exit();

    }
    catch(Throwable $err) {
        error_log("buy endpoint exception {$err->getMessage()}");
        DB::rollback();

        http_response_code(500);
        echo '{"success": false, "reason":"Server Error"}';
        exit();
    }

    function generate_random_guid(stdClass $ownedItems): string {
        do {
            $id = random_int(5, 2147483647);
        } while(does_exist($id, $ownedItems));

        return (string)$id;
    }

    function does_exist(int $id, stdClass $ownedItems): bool {
        return property_exists($ownedItems, "G_".$id);
    }
?>
