<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Friendship;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessengerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_and_authenticates_a_user(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Nikita',
            'username' => 'nikita_dev',
            'email' => 'nikita@example.com',
            'password' => 'strong-pass-123',
            'password_confirmation' => 'strong-pass-123',
            'privacy_policy' => '1',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['username' => 'nikita_dev', 'name' => 'Nikita']);
    }

    public function test_friends_can_send_messages_and_non_participants_cannot_read_them(): void
    {
        $sender = User::factory()->create();
        $friend = User::factory()->create();
        $outsider = User::factory()->create();
        Friendship::create([
            'sender_id' => $sender->id,
            'recipient_id' => $friend->id,
            'status' => 'accepted',
        ]);
        $conversation = Conversation::create(['created_by' => $sender->id]);
        $conversation->participants()->attach([$sender->id, $friend->id]);

        $this->actingAs($sender)
            ->post(route('messages.store', $conversation), ['body' => 'Привет!'])
            ->assertRedirect(route('home', ['chat' => $conversation->id]).'#latest-message');

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'user_id' => $sender->id,
            'body' => 'Привет!',
        ]);
        $this->get(route('home', ['chat' => $conversation->id]))->assertOk()->assertSee('Привет!');

        $this->actingAs($outsider)->get(route('home', ['chat' => $conversation->id]))->assertNotFound();

        $message = Message::query()->firstOrFail();
        $this->actingAs($friend)
            ->get(route('chats.updates', $conversation).'?after=0')
            ->assertOk()
            ->assertJsonPath('messages.0.body', 'Привет!')
            ->assertJsonPath('messages.0.author', $sender->name);

        $this->actingAs($friend)
            ->post(route('messages.reactions', $message), ['reaction' => '👍'])
            ->assertRedirect();
        $this->assertSame([$friend->id], $message->fresh()->reactions['👍']);

        $this->actingAs($sender)->delete(route('messages.destroy', $message))->assertRedirect();
        $this->assertDatabaseMissing('messages', ['id' => $message->id]);
    }

    public function test_friend_request_can_be_accepted(): void
    {
        $sender = User::factory()->create();
        $recipient = User::factory()->create();
        $friendship = Friendship::create([
            'sender_id' => $sender->id,
            'recipient_id' => $recipient->id,
            'status' => 'pending',
        ]);

        $this->actingAs($recipient)
            ->post(route('friends.respond', $friendship), ['action' => 'accept'])
            ->assertRedirect();

        $this->assertDatabaseHas('friendships', ['id' => $friendship->id, 'status' => 'accepted']);
    }
}
