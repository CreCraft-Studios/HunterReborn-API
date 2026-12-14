<?php

    class Utils {
        public static function isUsernameValid(string $username): bool {
            return (preg_match('/^[a-zA-Z0-9_]+$/', $username));
        }

        public static function random_UUID(): string {
            $data = random_bytes(16);

            $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
            $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

            return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
        }

        public static function login_success() {
            $js = "<script>(function(){

                if (!window.opener) {
                    alert('Login successful. You can close this window');
                    window.close();
                    return;
                }


                window.opener.postMessage({type: 'LOGIN_SUCCESS'}, '".$_ENV["HOST"]."');

                window.close();
            })();</script>";

            echo $js;
        }

        public static function get_default_avatar_url(string $avatar_id): string {
            return $_ENV["STATIC"]."/static/img/avatar/$avatar_id.png";
        }

        public static function reserve_to_first_lodge(int $reserve): int {
            switch($reserve) {
                case 1:
                    return 0;
                case 2:
                    return 100;
                case 3:
                    return 200;
                case 4:
                    return 300;
                case 5:
                    return 400;
                case 6:
                    return 500;
                case 7:
                    return 600;
                case 8:
                    return 700;
                case 9:
                    return 800;
                case 10:
                    return 900;
                case 11:
                    return 1000;
                case 12:
                    return 1100;
                default:
                    return -1;
            }
        }
    }

?>