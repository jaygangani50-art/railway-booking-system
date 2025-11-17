<?php
session_start();

// Capture role before destroying session
$is_admin = isset($_SESSION['admin']);

// Clear all session data
$_SESSION = [];
if (ini_get('session.use_cookies')) {
	$params = session_get_cookie_params();
	setcookie(session_name(), '', time() - 42000,
		$params['path'], $params['domain'],
		$params['secure'], $params['httponly']
	);
}
session_destroy();

// Redirect based on role
if ($is_admin) {
	header('Location: admin_login.php');
	exit;
} else {
	header('Location: login.html');
	exit;
}
?>
