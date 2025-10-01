$(document).ready(function() {
	$('#registerForm').on('submit', function(e) {
		e.preventDefault();
		var formData = {
			username: $('#username').val(),
			password: $('#password').val(),
			email: $('#email').val(),
			fullname: $('#fullname').val(),
			dob: $('#dob').val(),
			contact: $('#contact').val()
		};
		$.ajax({
			url: 'php/register.php',
			type: 'POST',
			data: formData,
			dataType: 'json',
			success: function(response) {
				if (response.success) {
					// Store session token in localStorage
					localStorage.setItem('session_token', response.session_token);
					$('#registerMsg').html('<div class="alert alert-success">Registration successful! Redirecting to login...</div>');
					setTimeout(function() {
						window.location.href = 'login.html';
					}, 2000);
				} else {
					$('#registerMsg').html('<div class="alert alert-danger">' + response.message + '</div>');
				}
			},
			error: function() {
				$('#registerMsg').html('<div class="alert alert-danger">Server error. Please try again later.</div>');
			}
		});
	});
});