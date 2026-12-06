<!DOCTYPE html>
<html lang="en">

	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<link rel="icon" type="image/svg+xml" href="{{ asset('dulevibecord-mark.svg') }}">
		<title>DuLeVibeCord</title>
		@vite("resources/css/bs5.css")
		@vite("resources/css/start.css")
	</head>

	<body class="main-theme">
		<header>
			<h1>Welcome To DuLeVibeCord</h1>
		</header>
		<main>
			<div class="buttons">
				<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registrationModal">Register</button>
				<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
			</div>
		</main>

<div class="modal fade" id="registrationModal" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">

		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="registrationModalLabel">Regestration</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="color: white"></button>

			</div>
			<form id="regestration_form" action="{{ route("regestration") }}" method="POST">
				@csrf
				<div class="modal-body">
					<div class="mb-3">
						<label for="regestration_username" class="form-label">Username</label>
						<input name="username" type="text" class="form-control" id="regestration_username" aria-describedby="Username">
					</div>
					<div class="mb-3">
						<label for="regestration_email" class="form-label">Email</label>
						<input name="email" type="email" class="form-control" id="regestration_email" aria-describedby="Email">
					</div>
					<div class="mb-3">
						<label for="regestration_password" class="form-label">Password</label>
						<input name="password" type="password" class="form-control" id="regestration_password">
					</div>
					<div class="mb-3">
						<label for="regestration_confirm_password" class="form-label">Confirm Password</label>
						<input name="password_confirmation" type="password" class="form-control" id="regestration_confirm_password">
					</div>
					<div class="mb-3 form-check">
						<input name="privacy_policy" type="checkbox" class="form-check-input" id="PrivacyPolicy">
						<label class="form-check-label" for="PrivacyPolicy">Ya solglasen na otsos u razraba</label>
					</div>
					<span style="color: rgb(255, 53, 53)" id="regestration_error">
						<ul>
							@if ($errors->any())
								@foreach ($errors->all() as $err)
									<span>{{ $err }}</span><br>
								@endforeach
							@endif
						</ul>
					</span>
				</div>
				<div class="modal-footer">
					<button type="submit" id="regestration_submit" class="btn btn-primary">Sumbit</button>
				</div>
			</form>

		</div>
	</div>
</div>
<!-- Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="loginModalLabel">Login</h1>

				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div id="loginForm">
				<div
					class="modal-body">{{ print_r($errors) }}

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
</div>

{{-- Scripts --}}@vite("resources/js/bs5.js")
@vite("resources/js/start_regestration.js")
@vite('resource/js/start_login.js')</body>



</html>
@dd($errors);
