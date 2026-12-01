<?php
require_once __DIR__ . '/includes/funciones.php';

session_unset();
session_destroy();

session_start();
guardarMensaje('info', 'Has cerrado sesión.');
header('Location: index.php');
exit;
