<?php
    require_once DATABASE;
    require_once UTILS;

    class Account {
        public static function create(string $uuid, string $username): bool {
            if (!Utils::isUsernameValid($username))
                return false;

            try {
                $defaults = json_decode(file_get_contents(CONFIGS."new_accounts.json"));

                DB::query("INSERT INTO profiles (uuid, display_name, hostname, local, gender, avatar) VALUES (:uuid, :display_name, :hostname, :local, :gender, :avatar)", array(":uuid"=>$uuid, ":display_name"=>$username, ":hostname"=>strtolower($username), ":local"=>$defaults->profile->local, ":gender"=>$defaults->profile->gender, ":avatar"=>$defaults->profile->avatar));
                $user_id = DB::query("SELECT user_id FROM profiles WHERE uuid=:uuid", array(":uuid"=>$uuid))[0]["user_id"];

                DB::query("INSERT INTO licenses (user_id, whitetail_deer_typical, whitetail_deer_non_typical, pheasant, cottontail_rabbit) VALUES (:user_id, :wtd, :wtdnt, :pheasant, :rabbit)", array(":user_id"=>$user_id, ":wtd"=>-1, ":wtdnt"=>-1, ":pheasant"=>-1, ":rabbit"=>-1));
                DB::query("INSERT INTO inventory (user_id, items) VALUES (:user_id, :items)", array(":user_id"=>$user_id, ":items"=>json_encode($defaults->inventory)));
            
                DB::query("INSERT INTO profile_levels (user_id) VALUES (:user_id)", array(":user_id"=>$user_id));
            } catch( Exception $err) {
                echo "Error: ".$err;
                return false;
            }
            return true;
        }
    }

?>