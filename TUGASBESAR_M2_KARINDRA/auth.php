<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['peran'], ['owner', 'kasir'])) {
    header('Location: login.html');
    exit();
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
