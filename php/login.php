
<?php
header('Content-Type: application/json');
require 'vendor/autoload.php'; // For Redis

$response = array('success' => false, 'message' => '');

// MySQL connection
$mysqli = new mysqli('localhost', 'your_mysql_user', 'your_mysql_password', 'your_mysql_db');
if ($mysqli->connect_error) {
	$response['message'] = 'Database connection failed.';
	echo json_encode($response);
	exit;
}

// Get POST data
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
	$response['message'] = 'All fields are required.';
	echo json_encode($response);
	exit;
}

// Fetch user
$stmt = $mysqli->prepare('SELECT id, password FROM users WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 1) {
	$stmt->bind_result($id, $hashed_password);
	$stmt->fetch();
	if (password_verify($password, $hashed_password)) {
		// Generate session token
		$session_token = bin2hex(random_bytes(32));

		// Store session in Redis
		$redis = new Predis\Client();
		$redis->set('session:' . $session_token, $username);
		$redis->expire('session:' . $session_token, 3600); // 1 hour expiry

		$response['success'] = true;
		$response['session_token'] = $session_token;
		$response['message'] = 'Login successful.';
	} else {
		$response['message'] = 'Invalid password.';
	}
} else {
	$response['message'] = 'User not found.';
}
$stmt->close();
$mysqli->close();
echo json_encode($response);
