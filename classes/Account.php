<?php
    require_once DATABASE;
    require_once UTILS;
    require_once E_PROVIDERS;

    class Account {
        public static function create(#[SensitiveParameter] string $sub, Providers $provider, string $uuid): bool {

            try {
                $hash_sub = hash_hmac("sha256", $sub, $_ENV["HMAC_KEY"]);
                $defaults = json_decode(file_get_contents(CONFIGS."new_accounts.json"));

                DB::begin_transaction();
                DB::query("INSERT INTO profiles (created, uuid, local, gender, avatar, avatar_body, avatar_url) VALUES (:created, :uuid, :local, :gender, :avatar, :avatar_body, :avatar_url)", array(":created"=>time(), ":uuid"=>$uuid, ":local"=>$defaults->profile->local, ":gender"=>$defaults->profile->gender, ":avatar"=>$defaults->profile->avatar, ":avatar_body"=>$defaults->profile->avatar, ":avatar_url"=>Utils::get_default_avatar_url($defaults->profile->avatar)));
                $user_id = (int)DB::last_insert_id();

                DB::query("INSERT INTO licenses (user_id, whitetail_deer_typical, whitetail_deer_non_typical, pheasant, cottontail_rabbit) VALUES (:user_id, :wtd, :wtdnt, :pheasant, :rabbit)", array(":user_id"=>$user_id, ":wtd"=>-1, ":wtdnt"=>-1, ":pheasant"=>-1, ":rabbit"=>-1));
                DB::query("INSERT INTO inventory (user_id, items) VALUES (:user_id, :items)", array(":user_id"=>$user_id, ":items"=>json_encode($defaults->inventory)));
            
                DB::query("INSERT INTO profile_levels (user_id) VALUES (:user_id)", array(":user_id"=>$user_id));

                DB::query("INSERT INTO account_providers (user_id, provider_id, pro_account_id) VALUES (:user_id, :provider_id, :pro_account_id)", array(":user_id"=>$user_id, ":provider_id"=>$provider->value, ":pro_account_id"=>$hash_sub));

                DB::commit();
                return true;
            } catch( Exception $err) {
                error_log("Account::create exception {$err->getMessage()}");
                DB::rollback();
                return false;
            }
        }

        public static function does_exist(#[SensitiveParameter] string $sub, Providers $provider): array {
            try {
                $hash_sub = hash_hmac("sha256", $sub, $_ENV["HMAC_KEY"]);
                
                DB::begin_transaction();
                $result = DB::query("SELECT user_id, provider_id, pro_account_id FROM account_providers WHERE provider_id=:provider_id AND pro_account_id=:pro_account_id", array(":provider_id"=>$provider->value, ":pro_account_id"=>$hash_sub));
                DB::commit();
                if ($result)
                    return array("success"=>true, "exist"=>true);
                else return array("success"=>true, "exist"=>false);
            } catch(Exception $err) {
                error_log("Account::does_exist exception {$err->getMessage()}");
                DB::rollback();
                return array("success"=>false);
            }
        }

        public static function login(#[SensitiveParameter] string $sub, Providers $provider):bool {
            try {
                $hash_sub = hash_hmac("sha256", $sub, $_ENV["HMAC_KEY"]);
                DB::begin_transaction();
                $userid = DB::query("SELECT user_id FROM account_providers WHERE provider_id=:pro_id AND pro_account_id=:account_id", array(":pro_id"=>$provider->value, ":account_id"=>$hash_sub));
                if (!$userid)
                    return false;


                $token = bin2hex(random_bytes(128));
                $hashed = hash("sha256", $token);
                $expire = time() + (12 * 60 * 60);

                DB::query("INSERT INTO login_sessions (user_id, token, expire) VALUES (:user_id, :token, :expire)", array(":user_id"=>$userid[0]['user_id'], ":token"=>$hashed, ":expire"=>$expire));
                setcookie("hr_ses_t", $token, [
                    "httponly"=>true,
                    "expires"=>$expire,
                    "secure"=>false,
                    "samesite"=>"Lax",
                    "path"=>"/"
                ]);

                DB::query("DELETE FROM login_sessions WHERE expire<=:time", array(":time"=>time()));
                DB::commit();
                return true;
            } catch(Exception $err) {
                error_log("Account::login exception {$err->getMessage()}");
                DB::rollback();
                return false;
            }
        }

        public static function logout() {
            $id = self::get_logged_in_user_id();
            if (!$id)
                return;

            try {
                DB::begin_transaction();
                DB::query("DELETE FROM login_sessions WHERE user_id=:id", array(":id"=>$id));
                setcookie("hr_ses_t", 0, [
                        "httponly"=>true,
                        "expires"=>time() - 3600,
                        "secure"=>false,
                        "samesite"=>"Lax",
                        "path"=>"/"
                    ]);

                DB::commit();
            } catch(Throwable $err) {
                error_log("Account::logout exception {$err->getMessage()}");
                DB::rollback();
            }
        }

        public static function get_logged_in_user_id():bool|int {
            $token = $_COOKIE['hr_ses_t'] ?? '';
            if ($token==='')
                return false;

            try {
                DB::begin_transaction();
                $login = DB::query("SELECT id, user_id, expire FROM login_sessions WHERE token=:token", array(":token"=>hash("sha256", $token)));
                if (!$login)
                    return false;

                $login = $login[0];
                if (time()>=$login['expire']) {
                    self::logout();
                    return false;
                }
                DB::commit();
                return $login['user_id'];
            } catch(Exception $err) {
                error_log("Account::get_logged_in_user_id exception {$err->getMessage()}");
                DB::rollback();
                return false;
            }
        }

        public static function change_username(string $newName): bool {
            if (!Utils::isUsernameValid($newName))
                return false;

            $id = self::get_logged_in_user_id();
            if (!$id)
                return false;

            DB::begin_transaction();
            DB::query("UPDATE profiles SET display_name=:name, hostname=:host WHERE user_id=:id AND display_name IS NULL", array(":name"=>$newName, ":host"=>strtolower($newName), ":id"=>$id));
            DB::commit();
            return true;
        }

        public static function delete(): bool {
            $id = self::get_logged_in_user_id();
            if (!$id)
                return false;

            try {
                self::logout();

                DB::begin_transaction();
                DB::query("DELETE FROM account_providers WHERE user_id=:user_id AND is_banned=0", array(":user_id"=>$id));
                DB::query("DELETE FROM gameserver_sessions WHERE user_id=:user_id", array(":user_id"=>$id));
                DB::query("DELETE FROM game_sessions WHERE user_id=:user_id", array(":user_id"=>$id));
                DB::query("DELETE FROM harvests WHERE user_id=:user_id", array(":user_id"=>$id));
                DB::query("DELETE FROM profiles WHERE user_id=:user_id", array(":user_id"=>$id));
                DB::commit();
                return true;
            } catch(Throwable $err) {
                error_log("Account::delete Failed to delete profile exception: ".$err->getMessage());
                DB::rollback();
                return false;
            }
        }
    }

?>