<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationDeletionTest extends TestCase
{
    use RefreshDatabase;

    private function notificationId(User $user, bool $read = false): string
    {
        $id = (string) Str::uuid();
        $user->notifications()->create([
            'id' => $id,
            'type' => 'Tests\\NotificationDeletion',
            'data' => ['message' => 'Test notification'],
            'read_at' => $read ? now() : null,
        ]);

        return $id;
    }

    public function test_user_can_delete_one_notification_without_deleting_others(): void
    {
        $user = User::factory()->create();
        $deleted = $this->notificationId($user);
        $retained = $this->notificationId($user, true);

        $this->actingAs($user)->delete(route('notifications.destroy', $deleted))
            ->assertRedirect(route('notifications.index'));

        $this->assertDatabaseMissing('notifications', ['id' => $deleted]);
        $this->assertDatabaseHas('notifications', ['id' => $retained]);
    }

    public function test_user_cannot_delete_another_users_notification(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $id = $this->notificationId($other);

        $this->actingAs($user)->delete(route('notifications.destroy', $id))
            ->assertNotFound();

        $this->assertDatabaseHas('notifications', ['id' => $id]);
    }

    public function test_delete_all_covers_all_pages_and_preserves_other_accounts(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $retained = $this->notificationId($other);
        for ($i = 0; $i < 18; $i++) {
            $this->notificationId($user, $i % 2 === 0);
        }

        $this->actingAs($user)->delete(route('notifications.destroy-all'))
            ->assertRedirect(route('notifications.index'));

        $this->assertSame(0, $user->notifications()->count());
        $this->assertDatabaseHas('notifications', ['id' => $retained]);
    }

    public function test_guests_cannot_delete_notifications(): void
    {
        $id = $this->notificationId(User::factory()->create());

        $this->delete(route('notifications.destroy', $id))
            ->assertRedirect(route('login'));
        $this->delete(route('notifications.destroy-all'))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('notifications', ['id' => $id]);
    }
}
