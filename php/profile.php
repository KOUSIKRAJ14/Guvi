
<?php
header('Content-Type: application/json');
require 'vendor/autoload.php'; // For Redis and MongoDB

$response = array('success' => false, 'message' => '', 'data' => []);

$session_token = $_POST['session_token'] ?? '';
$action = $_POST['action'] ?? '';
if (!$session_token || !$action) {
	$response['message'] = 'Session or action missing.';
	echo json_encode($response);
	exit;
}

// Redis session validation
$redis = new Predis\Client();
$username = $redis->get('session:' . $session_token);
if (!$username) {
	$response['message'] = 'Invalid session.';
	echo json_encode($response);
	exit;
}

// MongoDB connection
$mongo = new MongoDB\Client('mongodb://localhost:27017');
$collection = $mongo->guvi->profiles;

if ($action === 'fetch') {
	$profile = $collection->findOne(['username' => $username]);
	if ($profile) {
		$response['success'] = true;
		$response['data'] = [
			'fullname' => $profile['fullname'] ?? '',
			'email' => $profile['email'] ?? '',
			'age' => $profile['age'] ?? '',
			'dob' => $profile['dob'] ?? '',
			'contact' => $profile['contact'] ?? '',
			'address' => $profile['address'] ?? ''
		];
	} else {
		$response['message'] = 'Profile not found.';
	}
} elseif ($action === 'update') {
	$updateData = [
		'fullname' => $_POST['fullname'] ?? '',
		'email' => $_POST['email'] ?? '',
		'age' => $_POST['age'] ?? '',
		'dob' => $_POST['dob'] ?? '',
		'contact' => $_POST['contact'] ?? '',
		'address' => $_POST['address'] ?? ''
	];
	$result = $collection->updateOne(
		['username' => $username],
		['$set' => $updateData],
		['upsert' => true]
	);
	if ($result->getModifiedCount() > 0 || $result->getUpsertedCount() > 0) {
		$response['success'] = true;
		$response['message'] = 'Profile updated.';
	} else {
		$response['message'] = 'No changes made.';
	}
} else {
	$response['message'] = 'Invalid action.';
}
echo json_encode($response);
