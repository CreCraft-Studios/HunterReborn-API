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


                window.opener.postMessage({type: 'LOGIN_SUCCESS'}, 'https://hunterreborn.crecraftstudios.com');

                window.close();
            })();</script>";

            echo $js;
        }

        public static function get_default_avatar_url(string $avatar_id): string {
            return "https://static-hr.crecraftstudios.com/static/img/avatar/$avatar_id.png";
        }
    }

?>