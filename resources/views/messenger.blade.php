<x-layout>
	<div class="messenger">
		<aside class="rail">
			<a class="brand-mark" href="{{ route('home') }}" aria-label="DuLeVibeCord"><img src="{{ asset('dulevibecord-mark.svg') }}" alt=""></a>
			<div class="rail-divider"></div>
			<button class="rail-button active" aria-label="Сообщения" title="Сообщения">◉</button>
			<button class="rail-button" data-dialog="friends-dialog" aria-label="Друзья" title="Друзья">♙</button>
			<div class="rail-spacer"></div>
			<button class="rail-button" data-dialog="profile-dialog" aria-label="Настройки" title="Профиль">⚙</button>
			<button class="rail-avatar" data-dialog="profile-dialog" aria-label="Открыть профиль">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</button>
		</aside>

		<aside class="chat-sidebar">
			<div class="sidebar-heading">
				<div><p class="eyebrow">ТВОЁ ПРОСТРАНСТВО</p><h1>Сообщения</h1></div>
				<button class="icon-button" data-dialog="friends-dialog" title="Новый диалог" aria-label="Новый диалог">＋</button>
			</div>
			<label class="search-box"><span aria-hidden="true">⌕</span><input type="search" id="chat-search" placeholder="Найти диалог" autocomplete="off"><kbd>⌘ K</kbd></label>
			<div class="list-label"><span>ЛИЧНЫЕ СООБЩЕНИЯ</span><span>{{ $conversations->count() }}</span></div>
			<nav class="conversation-list" aria-label="Список диалогов">
				@forelse ($conversations as $conversation)
					@php
						$other = $conversation->participants->firstWhere('id', '!=', $user->id);
						$title = $conversation->is_group ? $conversation->title : ($other?->name ?? 'Диалог');
						$latest = $conversation->messages->first();
					@endphp
					<a class="conversation-item {{ $selected?->id === $conversation->id ? 'selected' : '' }}" href="{{ route('home', ['chat' => $conversation->id]) }}" data-chat-name="{{ mb_strtolower($title) }}">
						<span class="avatar {{ $conversation->is_group ? 'avatar-group' : '' }}">{{ mb_strtoupper(mb_substr($title, 0, 1)) }}</span>
						<span class="conversation-copy"><span class="conversation-title">{{ $title }}</span><span class="conversation-preview">{{ (int) $latest?->user_id === (int) $user->id ? 'Вы: ' : '' }}{{ $latest?->body ?? 'Начните общение' }}</span></span>
						<span class="conversation-time">{{ $latest?->created_at?->format('H:i') }}</span>
					</a>
				@empty
					<div class="empty-list"><span class="empty-icon">✦</span><strong>Здесь пока тихо</strong><p>Добавьте друзей и начните первый диалог.</p><button class="text-button" data-dialog="friends-dialog">Найти друзей <span>→</span></button></div>
				@endforelse
				<p class="search-empty" id="search-empty" hidden>Диалоги не найдены.</p>
			</nav>
			<div class="account-card">
				<button class="account-profile" data-dialog="profile-dialog"><span class="avatar avatar-small">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><span class="account-copy"><strong>{{ $user->name }}</strong><small>{{ '@'.$user->username }}</small></span></button>
				<form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-button logout-button" type="submit" title="Выйти" aria-label="Выйти">↗</button></form>
			</div>
		</aside>

		<main class="chat-main">
			@if (session('notice'))<div class="toast-notice" role="status">{{ session('notice') }}</div>@endif
			@if ($errors->any())<div class="toast-notice toast-error" data-error-context="{{ $errors->has('body') ? '' : (($errors->has('name') || $errors->has('about')) ? 'profile-dialog' : 'friends-dialog') }}" role="alert">{{ $errors->first() }}</div>@endif
			@if ($selected)
				@php
					$other = $selected->participants->firstWhere('id', '!=', $user->id);
					$chatTitle = $selected->is_group ? $selected->title : ($other?->name ?? 'Диалог');
				@endphp
				<header class="chat-header">
					<div class="chat-heading"><button class="mobile-back" onclick="document.body.classList.toggle('show-chats')" aria-label="Список диалогов">←</button><span class="avatar {{ $selected->is_group ? 'avatar-group' : '' }}">{{ mb_strtoupper(mb_substr($chatTitle, 0, 1)) }}</span><div><h2>{{ $chatTitle }}</h2><p>{{ $selected->is_group ? $selected->participants->count().' участника' : ($other?->username ? '@'.$other->username : 'Личный диалог') }}</p></div></div>
					<div class="header-actions"><button class="icon-button theme-toggle" data-theme-toggle title="Сменить тему" aria-label="Сменить тему">◐</button><button class="icon-button" data-dialog="friends-dialog" title="Друзья" aria-label="Друзья">♙</button><button class="icon-button profile-trigger" data-dialog="profile-dialog" title="Профиль" aria-label="Профиль"><span class="avatar avatar-tiny">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span></button></div>
				</header>
				<div class="message-scroll" id="message-scroll" data-updates-url="{{ route('chats.updates', $selected) }}" data-current-user-id="{{ $user->id }}" data-is-group="{{ $selected->is_group ? 'true' : 'false' }}"><div class="message-date"><span>ИСТОРИЯ ПЕРЕПИСКИ</span></div>
					@forelse ($messages as $message)
						<article class="message-row {{ (int) $message->user_id === (int) $user->id ? 'message-own' : '' }}" data-message-id="{{ $message->id }}" @if ($loop->last) id="latest-message" @endif>
							@if ($selected->is_group && (int) $message->user_id !== (int) $user->id)<span class="avatar avatar-mini">{{ mb_strtoupper(mb_substr($message->author->name, 0, 1)) }}</span>@endif
							<div class="message-content">
								@if ($selected->is_group && (int) $message->user_id !== (int) $user->id)
									<span class="message-author">{{ $message->author->name }}</span>
								@endif
								<div class="message-bubble">{{ $message->body }}</div>
								<div class="message-meta">
									<time class="message-time">{{ $message->created_at->format('H:i') }}</time>
									<div class="message-tools">
										@foreach (['👍','❤️','😂'] as $emoji)
											@php $reactionUsers = $message->reactions[$emoji] ?? []; @endphp
											<form method="POST" action="{{ route('messages.reactions', $message) }}">
												@csrf
												<button name="reaction" value="{{ $emoji }}" class="reaction-button {{ in_array($user->id, $reactionUsers) ? 'reacted' : '' }}" title="Реакция {{ $emoji }}">
													{{ $emoji }}@if (count($reactionUsers) > 0)<span>{{ count($reactionUsers) }}</span>@endif
												</button>
											</form>
										@endforeach
										@if ((int) $message->user_id === (int) $user->id)
											<form method="POST" action="{{ route('messages.destroy', $message) }}" onsubmit="return confirm('Удалить это сообщение?')">
												@csrf
												@method('DELETE')
												<button class="delete-message" title="Удалить сообщение" aria-label="Удалить сообщение">×</button>
											</form>
										@endif
									</div>
								</div>
							</div>
						</article>
					@empty
						<div class="conversation-welcome"><span class="welcome-spark">✦</span><h3>Ваш диалог начинается здесь</h3><p>Поздоровайтесь и отправьте первое сообщение.</p></div>
					@endforelse
				</div>
				<form class="composer" method="POST" action="{{ route('messages.store', $selected) }}">@csrf
					<div class="composer-tools"><button class="icon-button emoji-toggle" type="button" aria-label="Вставить эмодзи" title="Эмодзи">☺</button><div class="emoji-picker" id="emoji-picker" hidden>@foreach (['😀','😂','🥰','😍','🤔','👀','👍','🎉','🔥','💜','✨','🙌'] as $emoji)<button type="button" class="emoji-option" data-emoji="{{ $emoji }}">{{ $emoji }}</button>@endforeach</div></div>
					<textarea name="body" id="message-input" rows="1" maxlength="4000" placeholder="Написать сообщение..." required>{{ old('body') }}</textarea>
					<div class="composer-footer"><span><kbd>Enter</kbd> отправить · <kbd>Shift + Enter</kbd> новая строка</span><button class="send-button" type="submit" aria-label="Отправить сообщение">↑</button></div>
				</form>
			@else
				<div class="welcome-screen"><img class="welcome-orb" src="{{ asset('dulevibecord-mark.svg') }}" alt=""><p class="eyebrow">РАДЫ ВАС ВИДЕТЬ, {{ mb_strtoupper($user->name) }}</p><h2>Ваши разговоры.<br><span>Ваши люди.</span></h2><p>DuLeVibeCord — простое пространство для общения с друзьями. Найдите знакомых или создайте групповой чат.</p><button class="primary-button" data-dialog="friends-dialog">Начать общение <span>→</span></button><div class="welcome-stats"><span><i></i> Личные сообщения</span><span><i></i> Групповые чаты</span><span><i></i> Ваши друзья</span></div></div>
			@endif
		</main>

		<aside class="details-panel">
			<div class="details-topline"><span>ВАШ ПРОФИЛЬ</span><button class="icon-button" data-dialog="profile-dialog" aria-label="Настройки профиля">•••</button></div>
			<div class="profile-card"><div class="profile-cover"><span class="cover-orb"></span></div><div class="profile-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}<span class="online-dot"></span></div><div class="profile-name">{{ $user->name }}</div><div class="profile-handle">{{ '@'.$user->username }}</div><div class="profile-status"><span></span> В сети</div><p class="profile-about">{{ $user->about ?: 'Расскажите немного о себе.' }}</p><button class="secondary-button" data-dialog="profile-dialog">Редактировать профиль</button></div>
			<div class="details-section"><div class="details-section-heading"><span>ВАШИ ДРУЗЬЯ</span><button data-dialog="friends-dialog">{{ $friends->count() }} <span>→</span></button></div>
				@forelse ($friends->take(5) as $friend)
					<div class="friend-preview"><span class="avatar avatar-small">{{ mb_strtoupper(mb_substr($friend->name, 0, 1)) }}</span><span><strong>{{ $friend->name }}</strong><small>{{ '@'.$friend->username }}</small></span><form method="POST" action="{{ route('chats.direct', $friend) }}">@csrf<button class="mini-action" aria-label="Написать {{ $friend->name }}" title="Написать">↗</button></form></div>
				@empty<p class="muted-copy">Добавьте друзей, чтобы они появились здесь.</p>@endforelse
				@if ($requests->isNotEmpty())<button class="pending-link" data-dialog="friends-dialog">{{ $requests->count() }} новых заявок <span>→</span></button>@endif
			</div>
			<div class="details-footer"><span class="brand-mini">DuLe<span>Vibe</span>Cord</span><span>создан для общения</span></div>
		</aside>
	</div>

	<dialog class="app-dialog" id="friends-dialog">
		<div class="dialog-heading"><div><p class="eyebrow">ВАШ КРУГ ОБЩЕНИЯ</p><h2>Друзья</h2></div><button class="dialog-close" data-close-dialog aria-label="Закрыть">×</button></div>
		<form class="add-friend-form" method="POST" action="{{ route('friends.store') }}">@csrf<label for="friend-username">Найти по имени пользователя</label><div class="inline-form"><span>@</span><input id="friend-username" name="username" placeholder="username" required><button class="primary-button" type="submit">Добавить</button></div></form>
		@if ($requests->isNotEmpty())<div class="dialog-section"><div class="dialog-section-title">Входящие заявки <span>{{ $requests->count() }}</span></div>
			@foreach ($requests as $requestItem)<div class="friend-row"><span class="avatar avatar-small">{{ mb_strtoupper(mb_substr($requestItem->sender->name, 0, 1)) }}</span><span class="friend-row-copy"><strong>{{ $requestItem->sender->name }}</strong><small>{{ '@'.$requestItem->sender->username }}</small></span><form class="request-actions" method="POST" action="{{ route('friends.respond', $requestItem) }}">@csrf<button name="action" value="accept" class="accept-button" aria-label="Принять заявку">✓</button><button name="action" value="decline" class="decline-button" aria-label="Отклонить заявку">×</button></form></div>@endforeach
		</div>@endif
		<div class="dialog-section"><div class="dialog-section-title">Мои друзья <span>{{ $friends->count() }}</span></div>
			@forelse ($friends as $friend)<div class="friend-row"><span class="avatar avatar-small">{{ mb_strtoupper(mb_substr($friend->name, 0, 1)) }}</span><span class="friend-row-copy"><strong>{{ $friend->name }}</strong><small>{{ '@'.$friend->username }}</small></span><form method="POST" action="{{ route('chats.direct', $friend) }}">@csrf<button class="secondary-button" type="submit">Написать</button></form></div>
			@empty<p class="muted-copy">Пока нет друзей. Найдите их по username выше.</p>@endforelse
		</div>
		@if ($outgoingRequests->isNotEmpty())<div class="dialog-section"><div class="dialog-section-title">Отправленные заявки</div>@foreach ($outgoingRequests as $outgoing)<div class="friend-row"><span class="avatar avatar-small">{{ mb_strtoupper(mb_substr($outgoing->recipient->name, 0, 1)) }}</span><span class="friend-row-copy"><strong>{{ $outgoing->recipient->name }}</strong><small>Ожидает ответа</small></span></div>@endforeach</div>@endif
		@if ($friends->count() >= 2)<details class="group-creator"><summary>＋ Создать групповой чат</summary><form method="POST" action="{{ route('chats.group') }}">@csrf<label for="group-title">Название группы</label><input id="group-title" name="title" maxlength="60" placeholder="Например, Команда" required><p class="muted-copy">Выберите минимум двух друзей.</p><div class="group-members">@foreach ($friends as $friend)<label><input type="checkbox" name="members[]" value="{{ $friend->id }}"><span class="avatar avatar-tiny">{{ mb_strtoupper(mb_substr($friend->name, 0, 1)) }}</span>{{ $friend->name }}</label>@endforeach</div><button class="primary-button" type="submit">Создать группу</button></form></details>@endif
	</dialog>

	<dialog class="app-dialog profile-dialog" id="profile-dialog">
		<div class="dialog-heading"><div><p class="eyebrow">ВАШ АККАУНТ</p><h2>Профиль и настройки</h2></div><button class="dialog-close" data-close-dialog aria-label="Закрыть">×</button></div>
		<div class="profile-dialog-user"><span class="profile-avatar profile-avatar-small">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><span><strong>{{ $user->name }}</strong><small>{{ '@'.$user->username }} · {{ $user->email }}</small></span></div>
		<form class="profile-form" method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')<label for="display-name">Отображаемое имя</label><input id="display-name" name="name" maxlength="50" value="{{ old('name', $user->name) }}" required><label for="profile-about">О себе</label><textarea id="profile-about" name="about" maxlength="160" rows="3" placeholder="Чем вы увлекаетесь?">{{ old('about', $user->about) }}</textarea><button class="primary-button" type="submit">Сохранить изменения</button></form>
		<div class="theme-settings"><strong>Тема оформления</strong><div class="theme-options"><button data-set-theme="dark"><i class="swatch swatch-dark"></i>Ночная</button><button data-set-theme="grape"><i class="swatch swatch-grape"></i>Грейп</button><button data-set-theme="aqua"><i class="swatch swatch-aqua"></i>Аква</button></div></div>
		<div class="project-about"><strong>О DuLeVibeCord</strong><p>Open-source мессенджер для простого и комфортного общения. Общайтесь с друзьями, обменивайтесь сообщениями и помогайте развивать проект.</p></div>
	</dialog>
</x-layout>
