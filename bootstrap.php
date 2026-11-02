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
    define("APIBASE", __DIR__."/classes/api/Base.php");
    define("JSON", __DIR__."/public/json/");
    define("ITEM_INFOS", __DIR__."/classes/ItemInfos.php");
    define("API_GAMESERVER", __DIR__."/classes/api/GameServer_Base.php");
    define("API_GAMESERVER_TOKEN", __DIR__."/classes/api/GameServer_TokenBase.php");

    define("GOOGLE", __DIR__.'/libs/google/vendor/autoload.php');

    foreach($_SERVER as $k => $v) {
        if (str_starts_with($k, "HUNTER_")) {
            $key = substr($k, strlen("HUNTER_"));
            $_ENV[$key] = $v;
        }
    }

?>