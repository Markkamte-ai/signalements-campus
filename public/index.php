<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require dirname(__DIR__) . '/app/bootstrap.php';
redirect(current_user_id() ? 'mes-signalements.php' : 'connexion.php');
