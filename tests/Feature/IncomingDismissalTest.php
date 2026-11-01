<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class IncomingDismissalTest extends TestCase
{
    use RefreshDatabase;

    private function makeRequest(User $owner, User $borrower, string $status): int
    {
        $category = DB::table('categories')->insertGetId([
            'name' => 'Tools', 'slug' => (string) Str::uuid(), 'is_active' => true,
        ]);
        $item = DB::table('items')->insertGetId([
            'owner_id' => $owner->id, 'category_id' => $category,
            'name' => 'Test item', 'description' => 'Test description',
            'condition' => 'good', 'status' => 'published',
            'pickup_area' => 'Campus', 'max_borrow_days' => 7,
        ]);
        return DB::table('borrow_requests')->insertGetId([
            'item_id' => $item, 'borrower_id' => $borrower->id,
            'start_date' => today()->toDateString(),
            'end_date' => today()->addDay()->toDateString(),
            'status' => $status, 'purpose' => 'Test purpose',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_owner_can_dismiss_terminal_requests_and_preserve_history_and_borrower_view(): void
    {
        $owner = User::factory()->create();
        $borrower = User::factory()->create();
        foreach (['rejected', 'expired', 'completed', 'cancelled'] as $status) {
            $id = $this->makeRequest($owner, $borrower, $status);
            $event = DB::table('request_events')->insertGetId([
                'borrow_request_id' => $id, 'actor_id' => $owner->id,
                'event_type' => 'status_changed', 'from_status' => 'pending',
                'to_status' => $status, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->actingAs($owner)
                ->delete(route('borrow-requests.incoming.dismiss', $id))
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('borrow-requests.incoming'));
            $this->assertNotNull(DB::table('borrow_requests')->where('id', $id)->value('owner_dismissed_at'));
            $this->assertDatabaseHas('borrow_requests', ['id' => $id, 'status' => $status]);
            $this->assertDatabaseHas('request_events', ['id' => $event]);
            $this->actingAs($borrower)->get(route('borrow-requests.index'))
                ->assertOk()->assertViewHas('borrowRequests', fn ($rows) => $rows->contains('id', $id));
            $this->actingAs($owner)->get(route('borrow-requests.incoming'))
                ->assertOk()->assertViewHas('borrowRequests', fn ($rows) => ! $rows->contains('id', $id));
        }
    }

    public function test_other_statuses_cannot_be_dismissed_even_with_direct_requests(): void
    {
        $owner = User::factory()->create();
        $borrower = User::factory()->create();
        foreach (['pending', 'approved', 'active'] as $status) {
            $id = $this->makeRequest($owner, $borrower, $status);
            $this->actingAs($owner)->from(route('borrow-requests.incoming'))
                ->delete(route('borrow-requests.incoming.dismiss', $id))
                ->assertSessionHasErrors('dismiss');
            $this->assertDatabaseHas('borrow_requests', ['id' => $id, 'owner_dismissed_at' => null]);
        }
    }

    public function test_bulk_dismissal_covers_all_pages_and_only_owners_eligible_requests(): void
    {
        $owner = User::factory()->create();
        $borrower = User::factory()->create();
        $otherOwner = User::factory()->create();
        $eligible = [];
        for ($i = 0; $i < 12; $i++) {
            $statuses = ['rejected', 'expired', 'completed', 'cancelled'];
            $eligible[] = $this->makeRequest(
                $owner,
                $borrower,
                $statuses[$i % 4]
            );
        }
        $protected = [];
        foreach (['pending', 'approved', 'active'] as $status) {
            $protected[] = $this->makeRequest($owner, $borrower, $status);
        }
        $protected[] = $this->makeRequest($otherOwner, $borrower, 'rejected');
        $protected[] = $this->makeRequest($otherOwner, $borrower, 'expired');
        $this->actingAs($owner)->delete(route('borrow-requests.incoming.dismiss-all'))
            ->assertRedirect(route('borrow-requests.incoming'));
        $this->assertSame(12, DB::table('borrow_requests')->whereIn('id', $eligible)->whereNotNull('owner_dismissed_at')->count());
        foreach ($protected as $id) {
            $this->assertDatabaseHas('borrow_requests', ['id' => $id, 'owner_dismissed_at' => null]);
        }
        $this->assertDatabaseCount('borrow_requests', 17);
        // Repeating the bulk operation is harmless.
        $this->delete(route('borrow-requests.incoming.dismiss-all'))->assertSessionHas('success');
        $this->assertDatabaseCount('borrow_requests', 17);
    }

    public function test_borrower_cannot_dismiss_from_another_owners_inbox(): void
    {
        $owner = User::factory()->create();
        $borrower = User::factory()->create();
        $id = $this->makeRequest($owner, $borrower, 'rejected');
        $this->actingAs($borrower)->delete(route('borrow-requests.incoming.dismiss', $id))->assertForbidden();
        $this->assertDatabaseHas('borrow_requests', ['id' => $id, 'owner_dismissed_at' => null]);
    }

    public function test_guests_cannot_dismiss_requests(): void
    {
        $id = $this->makeRequest(User::factory()->create(), User::factory()->create(), 'expired');
        $this->delete(route('borrow-requests.incoming.dismiss', $id))->assertRedirect(route('login'));
        $this->delete(route('borrow-requests.incoming.dismiss-all'))->assertRedirect(route('login'));
        $this->assertDatabaseHas('borrow_requests', ['id' => $id, 'owner_dismissed_at' => null]);
    }
}
