<?php

    define("DATABASE", __DIR__."/classes/Database.php");
    define("SETUP", __DIR__."/setup.php");
    define("ACCOUNT", __DIR__."/classes/Account.php");
    define("UTILS", __DIR__."/classes/Utils.php");
    define("CONFIGS", __DIR__."/configs/");
    define("E_ANIMALS", __DIR__."/enums/Animals.php");
    define("LODGES", __DIR__."/classes/Lodges.php");

    foreach($_SERVER as $k => $v) {
        if (str_starts_with($k, "HUNTER_")) {
            $key = substr($k, strlen("HUNTER_"));
            $_ENV[$key] = $v;
        }
    }

?>