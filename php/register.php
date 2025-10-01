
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
$email = $_POST['email'] ?? '';
$fullname = $_POST['fullname'] ?? '';
$dob = $_POST['dob'] ?? '';
$contact = $_POST['contact'] ?? '';

if (!$username || !$password || !$email || !$fullname || !$dob || !$contact) {
	$response['message'] = 'All fields are required.';
	echo json_encode($response);
	exit;
}

// Check if username/email exists
$stmt = $mysqli->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
$stmt->bind_param('ss', $username, $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
	$response['message'] = 'Username or email already exists.';
	echo json_encode($response);
	$stmt->close();
	$mysqli->close();
	exit;
}
$stmt->close();

// Insert user
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
$stmt = $mysqli->prepare('INSERT INTO users (username, password, email, fullname, dob, contact) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->bind_param('ssssss', $username, $hashed_password, $email, $fullname, $dob, $contact);
if ($stmt->execute()) {
	// Generate session token
	$session_token = bin2hex(random_bytes(32));

	// Store session in Redis
	$redis = new Predis\Client();
	$redis->set('session:' . $session_token, $username);
	$redis->expire('session:' . $session_token, 3600); // 1 hour expiry

	$response['success'] = true;
	$response['session_token'] = $session_token;
	$response['message'] = 'Registration successful.';
} else {
	$response['message'] = 'Registration failed.';
}
$stmt->close();
$mysqli->close();
echo json_encode($response);
