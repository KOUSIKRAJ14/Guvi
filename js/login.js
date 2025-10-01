$(document).ready(function() {
	$('#loginForm').on('submit', function(e) {
		e.preventDefault();
		var formData = {
			username: $('#username').val(),
			password: $('#password').val()
		};
		$.ajax({
			url: 'php/login.php',
			type: 'POST',
			data: formData,
			dataType: 'json',
			success: function(response) {
				if (response.success) {
					// Store session token in localStorage
					localStorage.setItem('session_token', response.session_token);
					$('#loginMsg').html('<div class="alert alert-success">Login successful! Redirecting to profile...</div>');
					setTimeout(function() {
						window.location.href = 'profile.html';
					}, 2000);
				} else {
					$('#loginMsg').html('<div class="alert alert-danger">' + response.message + '</div>');
				}
			},
			error: function() {
				$('#loginMsg').html('<div class="alert alert-danger">Server error. Please try again later.</div>');
			}
		});
	});
});