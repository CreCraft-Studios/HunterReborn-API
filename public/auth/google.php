<?php

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit();
    }

    $csrfCookie = $_COOKIE['g_csrf_token'] ?? '';
    $csrfPost = $_POST['g_csrf_token'] ?? '';

    if (empty($csrfCookie) || empty($csrfPost) || !hash_equals($csrfCookie, $csrfPost)) {
        http_response_code(400);
        exit();
    }

    $credential = $_POST['credential'] ?? '';
    if (empty($credential)) {
        http_response_code(400);
        exit();
    }

    require_once GOOGLE;

    $client = new Google_Client();
    $client->setClientId($_ENV['AUTH_GOOGLE_CLIENT_ID']);

    $payload = $client->verifyIdToken($credential);
    if ($payload===false) {
        http_response_code(401);
        exit();
    }

    require_once E_PROVIDERS;
    require_once ACCOUNT;
    require_once UTILS;

    $provider = Providers::GOOGLE;
    $sub = $payload['sub'];

    $result = Account::does_exist($sub, $provider);
    if (!$result["success"]) {
        http_response_code(500);
        exit();
    }

    /*if ($result["exist"]) {
        if (!Account::login($sub, $provider)) {
            http_response_code(500);
            exit();
        } else header("Location: http://localhost:81");
    } else {
        if (!Account::create($sub, $provider, Utils::random_UUID())) {
            http_response_code(500);
            exit();
        }

        Account::login($sub, $provider);
        header("Location: http://localhost:81");
    }*/

    if (!$result["exist"]) {
        if (!Account::create($sub, $provider, Utils::random_UUID())) {
            http_response_code(500);
            exit();
        }
    }

    if (!Account::login($sub, $provider)) {
        http_response_code(500);
        exit();
    }

    header("Location: http://localhost:81");
?>