<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#10121a">
	<link rel="icon" type="image/svg+xml" href="{{ asset('dulevibecord-mark.svg') }}">
	<title>DuLeVibeCord — пространство для общения</title>
	@vite(["resources/css/messenger.css", "resources/js/app.js"])
</head>
<body class="auth-page">
	<main class="auth-layout">
		<section class="auth-story">
			<a class="auth-brand" href="{{ route('start') }}"><img class="brand-mark" src="{{ asset('dulevibecord-mark.svg') }}" alt=""><span>DuLe<span>Vibe</span>Cord</span></a>
			<div class="story-content">
				<p class="eyebrow">МЕНЬШЕ ШУМА. БОЛЬШЕ ОБЩЕНИЯ.</p>
				<h1>Твои люди.<br><span>Твои разговоры.</span></h1>
				<p class="story-description">Простое пространство, чтобы быть ближе. Пиши друзьям, собирайте компанию в групповых чатах и оставайтесь на связи.</p>
				<div class="story-badges"><span><i></i> Личные сообщения</span><span><i></i> Групповые чаты</span><span><i></i> Open source</span></div>
			</div>
			<footer>DuLeVibeCord — открытый проект, созданный для людей.</footer>
		</section>
		<section class="auth-side">
			<div class="auth-card">
				<div class="auth-card-heading"><img class="auth-mark" src="{{ asset('dulevibecord-mark.svg') }}" alt=""><p class="eyebrow">РАДЫ ВАС ВИДЕТЬ</p><h2>Начнём общение?</h2><p>Войдите в аккаунт или создайте новый.</p></div>
				<div class="auth-tabs" role="tablist"><button class="auth-tab {{ $errors->has('login') || old('login') ? 'active' : '' }}" data-auth-tab="login" role="tab">Войти</button><button class="auth-tab {{ $errors->has('email') || old('email') ? 'active' : '' }}" data-auth-tab="register" role="tab">Создать аккаунт</button></div>
				@if ($errors->any())
					<div class="auth-error" role="alert">{{ $errors->first() }}</div>
				@endif
				<form class="auth-form {{ $errors->has('login') || old('login') ? 'active' : '' }}" data-auth-form="login" method="POST" action="{{ route('login') }}">
					@csrf
					<label for="login-field">Email или имя пользователя</label>
					<input id="login-field" name="login" value="{{ old('login') }}" autocomplete="username" placeholder="you@example.com" required>
					<label for="login-password">Пароль</label>
					<input id="login-password" name="password" type="password" autocomplete="current-password" placeholder="Ваш пароль" required>
					<label class="remember-option"><input type="checkbox" name="remember" value="1"> Оставаться в системе</label>
					<button class="primary-button auth-submit" type="submit">Войти <span>→</span></button>
				</form>
				<form class="auth-form {{ $errors->has('email') || old('email') ? 'active' : '' }}" data-auth-form="register" method="POST" action="{{ route('register') }}">
					@csrf
					<label for="register-name">Отображаемое имя</label>
					<input id="register-name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="50" placeholder="Как к вам обращаться?">
					<label for="register-username">Имя пользователя</label>
					<input id="register-username" name="username" value="{{ old('username') }}" autocomplete="username" minlength="3" maxlength="32" placeholder="например, nikita" required>
					<label for="register-email">Электронная почта</label>
					<input id="register-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="you@example.com" required>
					<div class="auth-passwords"><div><label for="register-password">Пароль</label><input id="register-password" name="password" type="password" autocomplete="new-password" minlength="8" placeholder="Минимум 8 знаков" required></div><div><label for="register-confirm">Повторите пароль</label><input id="register-confirm" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Ещё раз" required></div></div>
					<label class="remember-option"><input type="checkbox" name="privacy_policy" value="1" required> Я принимаю условия использования</label>
					<button class="primary-button auth-submit" type="submit">Создать аккаунт <span>→</span></button>
				</form>
				<p class="auth-bottom-note">Продолжая, вы присоединяетесь к сообществу DuLeVibeCord.</p>
			</div>
		</section>
	</main>
</body>
</html>
