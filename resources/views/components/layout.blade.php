<!DOCTYPE html>
<html lang="ru">

	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="theme-color" content="#10131d">
		<link rel="icon" type="image/svg+xml" href="{{ asset('dulevibecord-mark.svg') }}">
		<title>@yield('title', 'DuLeVibeCord')</title>
		@vite(["resources/css/messenger.css", "resources/js/app.js"])
	</head>

	<body class="@yield('body-class', 'app-shell')">
		{{ $slot }}
	</body>

</html>
