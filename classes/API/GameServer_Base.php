<?php
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: 0");

    $headers = array_change_key_case(getallheaders(), CASE_LOWER);

    $userAgent = $headers["user-agent"] ?? null;
    $auth = $headers["authorization"] ?? null;

    if ($userAgent === null || $auth === null) {
        http_response_code(401);
        exit();
    }

    if ($userAgent!==$_ENV["GS_AGENT"]) {
        http_response_code(401);
        exit();
    }

    if (!str_starts_with($auth, "Bearer ")) {
        http_response_code(401);
        exit();
    }

    $gs_token = substr($auth, 7);

    if ($gs_token === "") {
        http_response_code(401);
        exit();
    }

    $gs_token = hash("sha256", $gs_token);
    if (!hash_equals($_ENV["BACKEND_SERVER_HASH"], $gs_token)) {
        http_response_code(401);
        exit();
    }
?>