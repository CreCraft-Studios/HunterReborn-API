<?php
    

    header("Cache-Control: no-store");

    try {
        $body = file_get_contents("php://input");
        $json = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
        if (!is_array($json) || array_is_list($json)) {
            http_response_code(400);
            exit();
        }

        $apptoken = $json["application_token"] ?? null;
        if ($apptoken===null || !is_string($apptoken) || $apptoken === ""){
            http_response_code(500);
            exit();
        }

        $cookieToken = $_COOKIE["__theh-refresh"] ?? null;
        if ($cookieToken===null) {
            http_response_code(501);
            exit();
        }

        require_once JWT;

        $jwt = new JWT();
        $result = $jwt->verify($cookieToken);
        if ($result===false) {
            http_response_code(401);
            exit();
        }

        if (!isset($result["exp"]) || (isset($result["exp"]) && $result["exp"]<=time())) {
            http_response_code(401);
            exit();
        }

        $token = $result["jti"];

        require_once DATABASE;
        $dbresult = DB::query("SELECT user_id, refresh_token FROM game_sessions WHERE token=:token AND user_id=:id", array(":token"=>hash("sha256", $token), ":id"=>$result["user_id"]));
        if (empty($dbresult)) {
            http_response_code(502);
            exit();
        }

        $userid = $dbresult[0]["user_id"] ?? null;
        if ($userid===null) {
            http_response_code(503);
            exit();
        }

        require_once JWT;
        require_once UTILS;

        $jwt = new JWT();

        $now = time();

        $access = [
            "sub"=>0,
            "iss"=>"urn:thc:auth",
            "scp"=>4,
            "typ"=>"access",
            "iat"=>$now,
            "exp"=>$now + (9 * 60 * 60),
            "jti"=>$token,
            "user_id"=>3
        ];

        $refresh = [
            "sub"=>0,
            "iss"=>"urn:thc:auth",
            "scp"=>4,
            "typ"=>"refresh",
            "iat"=>$now,
            "exp"=>$now + (9 * 60 * 60),
            "jti"=>$dbresult["refresh_token"],
            "user_id"=>3
        ];

        $accessToken = $jwt->sign($access);
        $refreshToken = $jwt->sign($refresh);

        $output = json_encode([
            "access_token"=>$accessToken,
            "expires_in"=>$now + 1800,
            "refresh_token"=>$refreshToken
        ], JSON_THROW_ON_ERROR);

        setcookie("__theh-access", $accessToken, [
            "expires"=>$now + 63072000,
            "path"=>"/",
            "secure"=>false,
            "httponly"=>true,
            "samesite"=>"Lax"
        ]);

        setcookie("__theh-refresh", "", [
            "expires"=>$now - 120,
            "path"=>"/",
            "samesite"=>"Lax"
        ]);

        setcookie("__theh-refresh", $refreshToken, [
            "expires"=>$now+2592000,
            "path"=>"/auth/jwt/refresh",
            "secure"=>false,
            "httponly"=>true,
            "samesite"=>"Lax"
        ]);

        echo $output;
        http_response_code(200);
        exit();
    } catch(JsonException $err) {
        error_log("Exception with JWT Refresh ".$err->getMessage());
        http_response_code(504);
        exit();
    }
?>