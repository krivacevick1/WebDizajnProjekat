<?php
require __DIR__ . '/includes/pomocne.php';
if (jePost()) {
    $_SESSION = [];
    session_destroy();
}
preusmjeri('index.php');
