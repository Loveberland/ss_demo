<?php
require_once '/var/www/includes/auth.php';
logout_user();
header('Location: /index.php');
