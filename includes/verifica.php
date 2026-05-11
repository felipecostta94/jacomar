<?php
ob_start();

// if (session_status() === PHP_SESSION_NONE) {
// 	session_start();
// }

$postArray = isset($_REQUEST['p']) ? explode("/", $_REQUEST['p']) : array();

// TROCAR Base_2025 PELO NOME DO PROJETO

switch ($_ENV['ENVIRONMENT']) {
	case 'localhost_http':
		define('ENDERECO', 'http://' . $_SERVER['HTTP_HOST'] . '/' . $_ENV['DOMAIN_NAME'] . '/');
		break;

	case 'localhost_https':
		define('ENDERECO', 'https://' . $_SERVER['HTTP_HOST'] . '/' . $_ENV['DOMAIN_NAME'] . '/');
		break;

	case 'production_http':
		define('ENDERECO', 'http://' . $_SERVER['HTTP_HOST'] . '/');
		break;

	case 'production_https':
		define('ENDERECO', 'https://' . $_SERVER['HTTP_HOST'] . '/');
		break;

	default:
		define('ENDERECO', 'http://' . $_SERVER['HTTP_HOST'] . '/' . $_ENV['DOMAIN_NAME'] . '/');
		break;
}


$_SESSION['modulo'] = isset($postArray[0]) ? $postArray[0] : '';
$_SESSION['idu'] = isset($postArray[1]) ? $postArray[1] : '';
$_SESSION['extra'] = isset($postArray[2]) ? $postArray[2] : '';
$_SESSION['extra2'] = isset($postArray[3]) ? $postArray[3] : '';
$_SESSION['extra3'] = isset($postArray[4]) ? $postArray[4] : '';
$_SESSION['extra4'] = isset($postArray[5]) ? $postArray[5] : '';
$MODULO = $_SESSION['modulo'];

switch ($_SESSION['modulo']) {
	default:
		$PAGINA = 'index';
		break;
}

include_once("verifica_link.php");
