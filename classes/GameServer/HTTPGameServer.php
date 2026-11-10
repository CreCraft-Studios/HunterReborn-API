<?php

    class HTTPGameServer {
        public static function send_post(string $path, array $headers=[], ?array $json=null): array {
            $url = $_ENV["GAME_SERVER_HOST"].$path;
            $headers[] = "Authorization: Bearer ".$_ENV["KEY"];

            if ($json!==null) {
                $encoded = json_encode($json);

                if ($encoded===false) {
                    return [
                        "success"=>false,
                        "reason"=>"Failed to encode json"
                    ];
                }
                
                $headers[] ="Content-Type: application/json";
                $headers[]="Accept: application/json";
            }

            $ch = curl_init($url);

            $options = [
                CURLOPT_POST=>true,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_RETURNTRANSFER=>true,
                CURLOPT_POSTFIELDS => $json !== null ? $encoded : ""
            ];

            curl_setopt_array($ch, $options);

            $response = curl_exec($ch);

            if ($response===false) {
                $error = curl_error($ch);
                curl_close($ch);

                error_log("Error when sending pack to game server: ".$error);

                return [
                    "success"=>false,
                    "reason"=>$error
                ];
            }

            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);

            return [
                "success"=>$httpCode>=200 && $httpCode<300,
                "code"=>$httpCode,
                "response"=>$response
            ];
        }
    }

?>