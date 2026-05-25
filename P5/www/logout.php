<?php

require_once 'sesion.php';
session_destroy();
header('Location: portada.php');
exit;
