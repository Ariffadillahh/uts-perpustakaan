<?php
function startSessionIfNotStarted()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function requireLogin()
{
    startSessionIfNotStarted();

    if (empty($_SESSION['is_login']) || $_SESSION['is_login'] !== true) {
        header('Location: ' . BASEURL . '/sign-in');
        exit;
    }
}

function guestOnly()
{
    startSessionIfNotStarted();

    if (!empty($_SESSION['is_login']) && $_SESSION['is_login'] === true) {
        $redirectUrl = BASEURL . '/dashboard';

        if (!empty($_SERVER['HTTP_REFERER']) && filter_var($_SERVER['HTTP_REFERER'], FILTER_VALIDATE_URL)) {
            $redirectUrl = $_SERVER['HTTP_REFERER'];
        }

        header('Location: ' . $redirectUrl);
        exit;
    }
}
