<?php
require_once 'funcoes.php';
session_destroy();
header('Location: login.php');
exit;