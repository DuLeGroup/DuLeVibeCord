<!DOCTYPE html>
<html lang="en">

	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<title>DuLeCord</title>
		@vite("resources/css/bs5.css")
		@vite("resources/css/main.css")
	</head>

	<body class="default-theme pc-only">
		{{-- For layout work  --}}
	{{ $slot }}
		@vite("resources/js/bs5.js")
		@vite("resources/js/main.js")
	</body>

</html>

