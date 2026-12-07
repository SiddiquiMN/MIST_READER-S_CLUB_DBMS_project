<?php
/**
 * Session and authentication helpers.
 */

if (session_status() === PHP_SESSION_NONE) {
    $localSessDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'sessions';
    if (!is_dir($localSessDir)) {
        @mkdir($localSessDir, 0775, true);
    }
    $resolvedSessDir = realpath($localSessDir);
    if ($resolvedSessDir !== false) {
        session_save_path($resolvedSessDir);
    }
    session_start();
}

function mrc_require_admin(): string
{
    if (empty($_SESSION['admin_user'])) {
        header('Location: Admin.php');
        exit();
    }
    return (string)$_SESSION['admin_user'];
}

function mrc_require_student(): string
{
    if (empty($_SESSION['user'])) {
        header('Location: Student.php');
        exit();
    }
    return (string)$_SESSION['user'];
}
