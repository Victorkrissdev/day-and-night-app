<?php
require_once __DIR__ . '/../../src/config/config.php';
session_destroy();
header('Location: /church-webapp/public/index.php');
exit;
