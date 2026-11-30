<?php 

$p=$_GET['page'];

switch ($p){
	case 'produk':
		require_once 'produk.php';
		break;

	
case 'galeri':
		require_once 'galeri.php';
		break;

		default:
		require_once 'dashboard.php';
		break;

 }
