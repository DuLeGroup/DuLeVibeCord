<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Friendship;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class MessengerController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $conversations = $user->conversations()
            ->with(['participants', 'messages' => fn ($query) => $query->latest()->limit(1)])
            ->withMax('messages', 'created_at')
            ->orderByDesc('messages_max_created_at')
            ->orderByDesc('conversations.updated_at')
            ->get();

        $friendships = Friendship::query()
            ->where('status', 'accepted')
            ->where(fn ($query) => $query->where('sender_id', $user->id)->orWhere('recipient_id', $user->id))
            ->with(['sender', 'recipient'])
            ->get();

        $friends = $friendships->map(fn (Friendship $friendship) => (int) $friendship->sender_id === (int) $user->id
            ? $friendship->recipient
            : $friendship->sender);

        $requests = $user->receivedFriendRequests()->where('status', 'pending')->with('sender')->latest()->get();
        $outgoingRequests = $user->sentFriendRequests()->where('status', 'pending')->with('recipient')->latest()->get();
        $selected = $request->filled('chat')
            ? $conversations->firstWhere('id', (int) $request->query('chat'))
            : $conversations->first();
        abort_if($request->filled('chat') && ! $selected, 404);

        $messages = collect();
        if ($selected) {
            $selected->participants->contains('id', $user->id) || abort(404);
            $messages = $selected->messages()->with('author')->latest()->limit(100)->get()->reverse()->values();
            $user->conversations()->updateExistingPivot($selected->id, ['last_read_at' => now()]);
        }

        return view('messenger', compact(
            'user',
            'conversations',
            'selected',
            'messages',
            'friends',
            'requests',
            'outgoingRequests',
        ));
    }

    public function sendMessage(Request $request, Conversation $conversation): RedirectResponse
    {
        abort_unless($conversation->participants()->whereKey($request->user()->id)->exists(), 404);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:4000'],
        ]);

        $conversation->messages()->create([
            'user_id' => $request->user()->id,
            'body' => trim($data['body']),
        ]);
        $conversation->touch();
        $request->user()->conversations()->updateExistingPivot($conversation->id, ['last_read_at' => now()]);

        return redirect()->to(route('home', ['chat' => $conversation->id]).'#latest-message');
    }

    public function messageUpdates(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        abort_unless($conversation->participants()->whereKey($user->id)->exists(), 404);

        $data = $request->validate([
            'after' => ['nullable', 'integer', 'min:0'],
        ]);
        $messages = $conversation->messages()
            ->where('id', '>', $data['after'] ?? 0)
            ->with('author:id,name')
            ->oldest('id')
            ->limit(50)
            ->get()
            ->map(fn (Message $message) => [
                'id' => $message->id,
                'user_id' => $message->user_id,
                'author' => $message->author->name,
                'body' => $message->body,
                'time' => $message->created_at->format('H:i'),
            ]);

        if ($messages->contains(fn (array $message) => (int) $message['user_id'] !== (int) $user->id)) {
            $user->conversations()->updateExistingPivot($conversation->id, ['last_read_at' => now()]);
        }

        return response()->json(['messages' => $messages]);
    }

    public function toggleReaction(Request $request, Message $message): RedirectResponse
    {
        $user = $request->user();
        abort_unless($message->conversation->participants()->whereKey($user->id)->exists(), 404);

        $data = $request->validate([
            'reaction' => ['required', 'in:👍,❤️,😂,🎉,🔥'],
        ]);

        $reactions = $message->reactions ?? [];
        $users = $reactions[$data['reaction']] ?? [];
        if (in_array($user->id, $users)) {
            $reactions[$data['reaction']] = array_values(array_diff($users, [$user->id]));
            if ($reactions[$data['reaction']] === []) {
                unset($reactions[$data['reaction']]);
            }
        } else {
            $reactions[$data['reaction']] = [...$users, $user->id];
        }

        $message->update(['reactions' => $reactions]);

        return redirect()->route('home', ['chat' => $message->conversation_id]);
    }

    public function deleteMessage(Request $request, Message $message): RedirectResponse
    {
        abort_unless((int) $message->user_id === (int) $request->user()->id, 403);
        abort_unless($message->conversation->participants()->whereKey($request->user()->id)->exists(), 404);

        $conversationId = $message->conversation_id;
        $message->delete();

        return redirect()->route('home', ['chat' => $conversationId]);
    }

    public function createDirect(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 404);
        abort_unless($this->areFriends($request->user(), $user), 403, 'Сначала добавьте пользователя в друзья.');

        $conversation = Conversation::query()
            ->where('is_group', false)
            ->whereHas('participants', fn ($query) => $query->whereKey($request->user()->id))
            ->whereHas('participants', fn ($query) => $query->whereKey($user->id))
            ->withCount('participants')
            ->get()
            ->firstWhere('participants_count', 2);

        if (! $conversation) {
            $conversation = DB::transaction(function () use ($request, $user) {
                $conversation = Conversation::create(['created_by' => $request->user()->id]);
                $conversation->participants()->attach([$request->user()->id, $user->id]);

                return $conversation;
            });
        }

        return redirect()->route('home', ['chat' => $conversation->id]);
    }

    public function createGroup(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:60'],
            'members' => ['required', 'array', 'min:2'],
            'members.*' => ['integer', 'distinct', 'exists:users,id'],
        ]);

        $members = User::query()->whereIn('id', $data['members'])->get();
        abort_if($members->count() !== count($data['members']), 422);
        abort_if($members->contains(fn (User $member) => ! $this->areFriends($request->user(), $member)), 403, 'В группу можно добавить только друзей.');

        $conversation = DB::transaction(function () use ($request, $members, $data) {
            $conversation = Conversation::create([
                'title' => $data['title'],
                'is_group' => true,
                'created_by' => $request->user()->id,
            ]);
            $conversation->participants()->attach($members->pluck('id')->push($request->user()->id)->unique());

            return $conversation;
        });

        return redirect()->route('home', ['chat' => $conversation->id]);
    }

    public function addFriend(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:32'],
        ]);

        $friend = User::query()->where('username', ltrim($data['username'], '@'))->first();
        if (! $friend || $friend->is($request->user())) {
            return back()->withErrors(['username' => 'Пользователь не найден.'])->withInput();
        }

        $current = $request->user();
        $existing = Friendship::query()
            ->where(fn ($query) => $query
                ->where(fn ($pair) => $pair->where('sender_id', $current->id)->where('recipient_id', $friend->id))
                ->orWhere(fn ($pair) => $pair->where('sender_id', $friend->id)->where('recipient_id', $current->id)))
            ->first();

        if ($existing) {
            if ($existing->status === 'accepted') {
                return back()->with('notice', 'Вы уже друзья.');
            }
            if ((int) $existing->sender_id === (int) $friend->id) {
                $existing->update(['status' => 'accepted']);

                return back()->with('notice', 'Заявка принята. Теперь вы друзья!');
            }

            return back()->with('notice', 'Заявка уже отправлена.');
        }

        Friendship::create([
            'sender_id' => $current->id,
            'recipient_id' => $friend->id,
            'status' => 'pending',
        ]);

        return back()->with('notice', 'Заявка отправлена.');
    }

    public function respondToFriend(Request $request, Friendship $friendship): RedirectResponse
    {
        abort_unless((int) $friendship->recipient_id === (int) $request->user()->id && $friendship->status === 'pending', 404);

        $data = $request->validate(['action' => ['required', 'in:accept,decline']]);
        if ($data['action'] === 'accept') {
            $friendship->update(['status' => 'accepted']);
        } else {
            $friendship->delete();
        }

        return back()->with('notice', $data['action'] === 'accept' ? 'Заявка принята.' : 'Заявка отклонена.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:50'],
            'about' => ['nullable', 'string', 'max:160'],
        ]);

        $request->user()->update($data);

        return back()->with('notice', 'Профиль обновлён.');
    }

    private function areFriends(User $first, User $second): bool
    {
        return Friendship::query()->where('status', 'accepted')->where(function ($query) use ($first, $second) {
            $query->where(fn ($pair) => $pair->where('sender_id', $first->id)->where('recipient_id', $second->id))
                ->orWhere(fn ($pair) => $pair->where('sender_id', $second->id)->where('recipient_id', $first->id));
        })->exists();
    }
}
