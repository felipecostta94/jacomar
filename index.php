<?php
// phpinfo();
if (session_status() !== PHP_SESSION_ACTIVE) {
	session_start();
}
?>

<?php include __DIR__ . '/bootstrap.php'; ?>

<?php include 'includes/header.php'; ?>

<?php include 'includes/menu.php'; ?>

<?php include($endereco . '_mod.php'); ?>

<?php include 'includes/footer.php'; ?>

<?php include 'js/scripts.php'; ?>