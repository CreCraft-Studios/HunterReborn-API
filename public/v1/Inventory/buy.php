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
    $item_index = isset($_POST["index"]) ? filter_var($_POST["index"], FILTER_VALIDATE_INT) : null;

    if ($item_id===null || $amount===null || $item_index===null || $amount<1
    || $item_id===false || $amount===false || $item_index===false) {
        http_response_code(400);
        echo '{"success": false, "reason": "Missing need POST data"}';
        exit();
    }

    if ($amount>20) {
        http_response_code(400);
        echo '{"success":false,"reason":"Can\'t purchase more than 20 units at once"}';
        exit();
    }

    try {
        $items = json_decode(file_get_contents(JSON."items.json"), false, 20, JSON_THROW_ON_ERROR);
        if (!isset($items[$item_index])) {
            http_response_code(400);
            echo '{"success":false,"reason":"Invalid index"}';
            exit();
        }


        $item = $items[$item_index];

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
                    92=>"own_dog_gps_collar_01",
                    178=>"own_small_item_pouch_01",
                    179=>"own_small_item_pouch_02",
                    180=>"own_small_item_pouch_03",
                    181=>"own_small_weapon_holster_01",
                    782=>"own_waterfowl_caller_necklace"
            ];
            
            if (isset($ownedColumns[$item_id])) {
                $column_name = $ownedColumns[$item_id];
                if (!$inventory[$column_name]) {
                    DB::query("UPDATE inventory SET ".$column_name." = TRUE WHERE user_id=:id", array(":id"=>$userid));
                    DB::query("UPDATE profiles SET gms=:balance WHERE user_id=:id", array(":id"=>$userid, ":balance"=>$balance));
                    DB::commit();
                    echo json_encode([
                        "success"=>true,
                        "balance"=>$balance
                    ]);
                    exit();
                } else {
                    DB::rollback();
                    echo '{"success":false,"reason":"Already own this item"}';
                    exit();
                }
            }

            $ownedItems = json_decode($inventory["items"], false, 20, JSON_THROW_ON_ERROR);
            if (!is_array($ownedItems))
                throw new RuntimeException("Invalid inventory format");

            foreach($ownedItems as $invItem) {
                if ($invItem->item_id === $item->id) {
                    if ($item->canOwnMultiple) {
                        if ($item->units!==null) {
                            $invItem->units += ($item->units * $amount);
                            DB::query("UPDATE inventory SET items=:items WHERE user_id=:id", array(":items"=>json_encode($ownedItems), ":id"=>$userid));
                            DB::query("UPDATE profiles SET gms=:balance WHERE user_id=:id", array(":id"=>$userid, ":balance"=>$balance));
                            DB::commit();
                            echo json_encode([
                                "success"=>true,
                                "balance"=>$balance
                            ]);
                            exit();
                        } else if ($amount!==1) {
                            DB::rollback();
                            http_response_code(400);
                            echo json_encode([
                                "success"=>false,
                                "reason"=>"Can only purchase one ".$item->name." at a time"
                            ]);
                            exit();
                        }

                        $guid = generate_random_guid($ownedItems);
                        $newItem = new stdClass();
                        $newItem->item_id = $item->id;
                        $newItem->slot=0;
                        $newItem->guid = $guid;
                        $newItem->metadata=new stdClass();
                        $newItem->units=null;

                        $ownedItems[] = $newItem;
                        DB::query("UPDATE inventory SET items=:items WHERE user_id=:id", array(":items"=>json_encode($ownedItems), ":id"=>$userid));
                        DB::query("UPDATE profiles SET gms=:balance WHERE user_id=:id", array(":id"=>$userid, ":balance"=>$balance));
                        DB::commit();
                        echo json_encode([
                            "success"=>true,
                            "balance"=>$balance
                        ]);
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

            $guid = generate_random_guid($ownedItems);
            $newItem = new stdClass();
            $newItem->item_id = $item->id;
            $newItem->slot=0;
            $newItem->guid = $guid;
            $newItem->metadata=new stdClass();

            if ($item->units!==null)
                $newItem->units = $item->units * $amount;
            else {
                $newItem->units = null;
                if ($amount!==1){
                        DB::rollback();
                        http_response_code(400);
                        echo json_encode([
                            "success"=>false,
                            "reason"=>"Can only purchase one ".$item->name." at a time"
                        ]);
                        exit();
                }
            }

            $ownedItems[]=$newItem;

            DB::query("UPDATE inventory SET items=:items WHERE user_id=:id", array(":items"=>json_encode($ownedItems), ":id"=>$userid));
            DB::query("UPDATE profiles SET gms=:balance WHERE user_id=:id", array(":id"=>$userid, ":balance"=>$balance));
            DB::commit();
            echo json_encode([
                "success"=>true,
                "balance"=>$balance
            ]);
            exit();

    }
    catch(Throwable $err) {
        error_log("buy endpoint exception {$err->getMessage()}");
        DB::rollback();

        http_response_code(500);
        echo '{"success": false, "reason":"Server Error"}';
        exit();
    }

    function generate_random_guid($ownedItems): string {
        do {
            $id = random_int(0, 4294967295);
        } while(does_exist($id, $ownedItems));

        return (string)$id;
    }

    function does_exist(int $id, $ownedItems): bool {
        foreach($ownedItems as $i) {
            if ($i->guid === (string)$id)
                return true;
        }

        return false;
    }
?>