<?php

$p = $_GET['page'] ?? 'dashboard';

switch ($p) {

    case 'dashboard':
        require_once 'dasbord.php';
        break;

    case 'karyawan':
        require_once 'datakaryawan.php';
        break;

    default:
        require_once 'dasbord.php';
        break;
}
?>