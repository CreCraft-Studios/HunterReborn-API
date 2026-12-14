<?php

    define("DATABASE", __DIR__."/classes/Database.php");
    define("SETUP", __DIR__."/setup.php");
    define("ACCOUNT", __DIR__."/classes/Account.php");
    define("UTILS", __DIR__."/classes/Utils.php");
    define("CONFIGS", __DIR__."/configs/");
    define("E_ANIMALS", __DIR__."/enums/Animals.php");
    define("E_PROVIDERS", __DIR__.'/enums/AuthProviders.php');
    define("LODGES", __DIR__."/classes/Lodges.php");
    define("CFGHANDLER", __DIR__."/classes/ConfigHandler.php");
    define("APIBASE", __DIR__."/classes/API/Base.php");
    define("JSON", __DIR__."/public/json/");
    define("ITEM_INFOS", __DIR__."/classes/ItemInfos.php");
    define("API_GAMESERVER", __DIR__."/classes/API/GameServer_Base.php");
    define("API_GAMESERVER_TOKEN", __DIR__."/classes/API/GameServer_TokenBase.php");
    define("HTTP_GAME_SERVER", __DIR__."/classes/GameServer/HTTPGameServer.php");
    define("JWT", __DIR__."/classes/JWT.php");

    define("GOOGLE", __DIR__.'/libs/google/vendor/autoload.php');

    foreach($_SERVER as $k => $v) {
        if (str_starts_with($k, "HUNTER_")) {
            $key = substr($k, strlen("HUNTER_"));
            $_ENV[$key] = $v;
        }
    }

    if (empty($_ENV["MYSQL_HOST"]) || empty($_ENV["MYSQL_DATABASE"]) || empty($_ENV["MYSQL_USERNAME"])) {
        http_response_code(500);
        echo "Server doesn't have MYSQL configured correctly";
        exit();
    }

    if (empty($_ENV["AUTH_GOOGLE_CLIENT_ID"]))
        $_ENV["AUTH_GOOGLE_CLIENT_ID"]=null;

    if (empty($_ENV["GS_AGENT"]) || empty($_ENV["BACKEND_SERVER_HASH"]) || empty($_ENV["KEY"]) || empty($_ENV["GAME_SERVER_HOST"])) {
        http_response_code(500);
        echo "Server not configured correctly to communicate with the game server";
        exit();
    }

    if (empty($_ENV["JWT_PRIVATE"]) || empty($_ENV["JWT_PUBLIC"])) {
        http_response_code(500);
        echo "JWT not configured";
        exit();
    }

    if (empty($_ENV["HMAC_KEY"])) {
        http_response_code(500);
        echo "HMAC not configured";
        exit();
    }

    if (empty($_ENV["HOST"]) || empty($_ENV["API"]) || empty($_ENV["STATIC"])) {
        http_response_code(500);
        echo "HOST and API not configured";
        exit();
    }
?>