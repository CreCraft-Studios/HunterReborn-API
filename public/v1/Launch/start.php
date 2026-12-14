<?php
    require_once DATABASE;
    require_once LODGES;
    require_once APIBASE;
    require_once ACCOUNT;

    if ($_SERVER["REQUEST_METHOD"]==="OPTIONS") {
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        http_response_code(204);
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit();
    }

    $userid = Account::get_logged_in_user_id();
    if (!$userid) {
        http_response_code(401);
        header("Content-Type: application/json");
        echo '{"success": false,"reason":"Must be logged in"}';
        exit();
    }

    $startLocation = filter_var($_POST['start'] ?? null, FILTER_VALIDATE_INT);
    $locationType = filter_var($_POST['loctype'] ?? null, FILTER_VALIDATE_INT);
    $reserve = filter_var($_POST['reserve'] ?? null, FILTER_VALIDATE_INT);
    $time = filter_var($_POST['time'] ?? null, FILTER_VALIDATE_INT);
    $loadoutId = filter_var($_POST['loadout_id'] ?? null, FILTER_VALIDATE_INT);
    $guid = $_POST["guid"] ?? "";
    if ($startLocation===false || $locationType === false || $reserve===false || $time===false||$loadoutId===false || !is_int($locationType)) {
        http_response_code(400);
        exit();
    }

    if ($locationType!==0 && $locationType!==1) {
        http_response_code(400);
        exit();
    }
    
    $session = new stdClass();
    $session->access_token = bin2hex(random_bytes(32));
    $session->refresh_token = bin2hex(random_bytes(32));
    $session->session = bin2hex(random_bytes(20));
    $lodge = Lodges::getLodgeLocation($startLocation, $locationType, $userid, $guid);

    if (!$lodge->success) {
        http_response_code(404);
        exit();
    }

    Hunt::start($userid, $session, $time, $lodge, $reserve);

    class Hunt {
        private static function clear_hunt(int $userid): bool {
            try {
                $uuid = DB::query("SELECT uuid FROM profiles WHERE user_id=:id", array(":id"=>$userid));
                if (empty($uuid)) {
                    error_log("Failed to find user uuid to delete current game session");
                    return false;
                }

                $uuid = $uuid[0]["uuid"];

                require_once HTTP_GAME_SERVER;
                $result = HTTPGameServer::send_post("api_server/force_end_hunt", ["x-profile-uuid: $uuid"]);
                if ($result["success"]===false && $result["code"]!==404) {
                    error_log("Failed to send force_end_hunt. ".$result["reason"]);
                    return false;
                }

                DB::begin_transaction();
                DB::query("DELETE FROM gameserver_sessions WHERE user_id=:id", array(":id"=>$userid));
                DB::query("DELETE FROM game_sessions WHERE user_id=:id", array(":id"=>$userid));
                DB::commit();
                return true;
            } catch(Throwable $err) {
                error_log("Exception when clearing hunt: ".$err->getMessage());
                DB::rollback();
                return false;
            }
        }

        public static function start(int $userid, stdClass $session, int $time, stdClass $lodge, int $reserve, bool $retry = true) {
            try {
                DB::begin_transaction();
                DB::query("INSERT INTO game_sessions (user_id, token, refresh, session, start_time, lodge, reserve, x, y, z, dir_y, dir_x, dir_z, max_players, singleplayer)
                VALUES (:user_id, :token, :refresh, :session, :start_time, :lodge, :reserve, :x, :y, :z, :dir_y, :dir_x, :dir_z, :max_players, :singleplayer)",
                array(":user_id"=>$userid, ":token"=>hash("sha256", $session->access_token),
                ":refresh"=>hash("sha256", $session->refresh_token),
                ":session"=>hash("sha256", $session->session),
                ":start_time"=>$time,
                ":lodge"=>$lodge->id,
                ":reserve"=>$reserve,
                ":x"=>$lodge->pos->x, ":y"=>$lodge->pos->y, ":z"=>$lodge->pos->z,
                ":dir_y"=>$lodge->dir->y, ":dir_x"=>$lodge->dir->x, ":dir_z"=>$lodge->dir->z, ":max_players"=>1, ":singleplayer"=>true));
                
                require_once JWT;
                $jwt = new JWT();
                $now = time();
                $payload = [
                    "sub"=>0,
                    "iss"=>"urn:thc:auth",
                    "scp"=>4,
                    "typ"=>"access",
                    "iat"=>$now,
                    "exp"=>$now + (9*60*60),
                    "jti"=>$session->access_token,
                    "user_id"=>$userid
                ];
                $signedPayload = $jwt->sign($payload);

                $hunt = new stdClass();
                $hunt->access_token =$signedPayload;
                $hunt->session=$session->session;
                $hunt->success=true;

                $json = json_encode($hunt, flags: JSON_THROW_ON_ERROR);
                DB::commit();
                header("Content-Type: application/json");
                echo $json;
                exit();
            } catch(PDOException $err) {
                if ($err->errorInfo[1] === 1062) {
                    DB::rollback();
                    $huntCleared = self::clear_hunt($userid);
                    if (!$huntCleared) {
                        http_response_code(500);
                        exit();
                    }
                    
                    if ($retry)
                        self::start($userid, $session, $time, $lodge, $reserve, false);
                    else {
                        error_log("Failed to clear/start hunt");
                        http_response_code(500);
                        exit();
                    }
                } else {
                    error_log("Start hunt PDO exception ".$err->getMessage());
                    DB::rollback();
                    http_response_code(500);
                    exit();
                }
            } 
            catch (JsonException $err) {
                error_log("start endpoint json exception {$err->getMessage()}");
                DB::rollback();
                http_response_code(500);
                exit();
            } 
            catch(Throwable $err) {
                error_log("start endpoint exception {$err->getMessage()}");
                DB::rollback();
                http_response_code(500);
                exit();
            }
        }
    }
?>