$(document).ready(function() {
	// Fetch profile data on page load
	var session_token = localStorage.getItem('session_token');
	if (!session_token) {
		window.location.href = 'login.html';
		return;
	}
	$.ajax({
		url: 'php/profile.php',
		type: 'POST',
		data: { action: 'fetch', session_token: session_token },
		dataType: 'json',
		success: function(response) {
			if (response.success) {
				$('#fullname').val(response.data.fullname);
				$('#email').val(response.data.email);
				$('#age').val(response.data.age);
				$('#dob').val(response.data.dob);
				$('#contact').val(response.data.contact);
				$('#address').val(response.data.address);
			} else {
				$('#profileMsg').html('<div class="alert alert-danger">' + response.message + '</div>');
			}
		},
		error: function() {
			$('#profileMsg').html('<div class="alert alert-danger">Server error. Please try again later.</div>');
		}
	});

	// Update profile data on form submit
	$('#profileForm').on('submit', function(e) {
		e.preventDefault();
		var profileData = {
			action: 'update',
			session_token: session_token,
			fullname: $('#fullname').val(),
			email: $('#email').val(),
			age: $('#age').val(),
			dob: $('#dob').val(),
			contact: $('#contact').val(),
			address: $('#address').val()
		};
		$.ajax({
			url: 'php/profile.php',
			type: 'POST',
			data: profileData,
			dataType: 'json',
			success: function(response) {
				if (response.success) {
					$('#profileMsg').html('<div class="alert alert-success">Profile updated successfully!</div>');
				} else {
					$('#profileMsg').html('<div class="alert alert-danger">' + response.message + '</div>');
				}
			},
			error: function() {
				$('#profileMsg').html('<div class="alert alert-danger">Server error. Please try again later.</div>');
			}
		});
	});
});