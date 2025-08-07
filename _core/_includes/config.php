<?php
// DEBUG temporário — mostre todos os erros
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

set_time_limit(90);

ob_start();

// Debug

error_reporting(0);

// error_reporting(E_ALL);

// Time

date_default_timezone_set('America/Sao_Paulo');

// Url

$httprotocol = "https://";

if( !$_SERVER['HTTPS'] ) {
	$fixprotocol = 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
	header("Location: ".$fixprotocol);
}

$system_url = $httprotocol."netsync.com.br/administracao";

$panel_url = $httprotocol."netsync.com.br/painel";

$admin_url = $httprotocol."netsync.com.br/administracao";

$afiliado_url = $httprotocol."netsync.com.br/afiliado";

$just_url = $httprotocol."netsync.com.br";

$app_url = $httprotocol."netsync.com.br/app";

$simple_url = "netsync.com.br";

// Title

$seo_title = "NetSync!";

// Db

$db_host = "localhost";
$db_user = "u585400554_admin2";
$db_pass = "#QX5YbjI6";
$db_name = "u585400554_marketplace";

// SMTP

$smtp_name = "contato@netsync.com.br";
$smtp_user = "contato@netsync.com.br";
$smtp_pass = "J3C6wj9Hxt50*";
$smtp_host = "smtp.hostinger.com";
$smtp_port   = "465"; 
$smtp_secure = "tls";
// Manunten

$manutencao = false;

if( $manutencao ) {

	include("manutencao.php");
	die;

}

// Includes

include("functions.php");

// Tokens


// Recaptcha
// Gerar em: https://www.google.com/recaptcha/admin/
$recaptcha_sitekey = "6LeArporAAAAADe_YY3HGt7OIoqn91BMZ--peYvO";
$recaptcha_secretkey = "6LeArporAAAAAJ4UWVwFObGCAwuHFoTsR-V_EA11";

//External token Utilizado para receber os callbacks do mercado pago pro sistema, pode manter padrão
$external_token = "RTyuhcUA4BR3A1FKLYLxKYfylrPMhMMg35IskTG4R7jYw457855";

// Mercado pago
// Gerar em: https://www.mercadopago.com.br/developers/panel/credentials
$mp_sandbox = false;

if( $mp_sandbox == true ) {
	$mp_public_key = "";
	$mp_acess_token = "";
} else {
	$mp_public_key = "APP_USR-66479bf9-73c4-47dc-ac84-6d313c73d549";
	$mp_acess_token = "APP_USR-705825595239046-080523-bb715704627ccaf535aec3c48454d822-446481095";
	$mp_client_id = "705825595239046";
	$mp_client_secret = "1t5oDFa89wOLl6p9ebYjRHMzifdPcnLn";
}

// Plano padr (id)

$plano_default = "5";

// Root path

$rootpath = $_SERVER["DOCUMENT_ROOT"];

// Images

$image_max_width = 1000;
$image_max_height = 1000;
$gallery_max_files  = 10;

// Global header and footer

$system_header = "";
$system_footer = "";

// Keep Alive

if( $_SESSION['user']['logged'] == "1" && strlen( $_SESSION['user']['keepalive'] ) >= 10 && $_SESSION['user']['keepalive'] != $_COOKIE['keepalive'] ) {
	setcookie( 'keepalive', "kill", time() - 3600 );
	if( strlen( $_SESSION['user']['keepalive'] ) >= 10 ) {
		setcookie( 'keepalive', $_SESSION['user']['keepalive'], (time() + (120 * 24 * 3600)) );
	}
}

$keepalive = $_COOKIE['keepalive'];

if( $_SESSION['user']['logged'] != "1" && strlen( $keepalive ) >= 10 ) {

	make_login($keepalive,"","keepalive","2");

}

?>