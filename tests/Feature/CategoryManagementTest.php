<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_categories_by_name(): void
    {
        $match = $this->category('معدات تصوير');
        $this->category('معدات حديقة');

        $this->actingAs($this->admin())
            ->get(route('admin.categories.index', ['search' => 'تصوير']))
            ->assertOk()
            ->assertViewHas('categories', function ($rows) use ($match) {
                return $rows->total() === 1
                    && $rows->getCollection()->modelKeys() === [$match->id];
            });

        $this->get(route('admin.categories.index', ['search' => 'غير موجود']))
            ->assertOk()
            ->assertViewHas('categories', fn ($rows) => $rows->total() === 0);
    }

    public function test_search_is_preserved_when_moving_to_the_next_page(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->category(sprintf('Camera %02d', $i));
        }
        $this->category('Garden');

        $this->actingAs($this->admin())
            ->get(route('admin.categories.index', ['search' => 'Camera']))
            ->assertOk()
            ->assertViewHas('categories', function ($rows) {
                parse_str(parse_url($rows->nextPageUrl(), PHP_URL_QUERY), $query);

                return $rows->total() === 12
                    && $rows->count() === 10
                    && ($query['search'] ?? null) === 'Camera';
            });

        $this->get(route('admin.categories.index', ['search' => 'Camera', 'page' => 2]))
            ->assertOk()
            ->assertViewHas('categories', fn ($rows) =>
                $rows->total() === 12 && $rows->count() === 2
            );
    }

    public function test_admin_can_delete_one_unused_category_only(): void
    {
        $target = $this->category('Delete me');
        $other = $this->category('Keep me');

        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy', $target))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $target->id]);
        $this->assertDatabaseHas('categories', ['id' => $other->id]);
    }

    public function test_direct_deletion_of_a_linked_category_is_rejected(): void
    {
        $category = $this->category('Linked');
        $itemId = $this->item($category, User::factory()->create(), 'archived', true);

        $this->actingAs($this->admin())
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('items', ['id' => $itemId, 'category_id' => $category->id]);
    }

    public function test_bulk_delete_covers_all_pages_and_preserves_every_linked_category(): void
    {
        $unusedIds = [];
        for ($i = 1; $i <= 12; $i++) {
            $unusedIds[] = $this->category('Unused ' . $i, $i % 2 === 0)->id;
        }

        $owner = User::factory()->create();
        $linked = [];
        foreach (['published', 'paused', 'archived'] as $status) {
            $category = $this->category('Linked ' . $status, false);
            $linked[$category->id] = $this->item($category, $owner, $status, true);
        }

        // Search and page parameters must not restrict the bulk action.
        $this->actingAs($this->admin())
            ->delete(route('admin.categories.destroy-unused', [
                'search' => 'Unused 1', 'page' => 2,
            ]))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertSame(0, Category::whereIn('id', $unusedIds)->count());
        $this->assertDatabaseCount('categories', 3);
        $this->assertDatabaseCount('items', 3);
        foreach ($linked as $categoryId => $itemId) {
            $this->assertDatabaseHas('categories', ['id' => $categoryId]);
            $this->assertDatabaseHas('items', ['id' => $itemId, 'category_id' => $categoryId]);
        }

        // Repeating the action must leave all protected records intact.
        $this->delete(route('admin.categories.destroy-unused'))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('categories', 3);
        $this->assertDatabaseCount('items', 3);
    }

    public function test_member_cannot_view_or_delete_categories(): void
    {
        $category = $this->category('Protected');
        $member = User::factory()->create();
        $member->role = 'member';
        $member->save();

        $this->actingAs($member)->get(route('admin.categories.index'))->assertForbidden();
        $this->delete(route('admin.categories.destroy', $category))->assertForbidden();
        $this->delete(route('admin.categories.destroy-unused'))->assertForbidden();
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_guest_cannot_view_or_delete_categories(): void
    {
        $category = $this->category('Protected');

        $this->get(route('admin.categories.index'))->assertRedirect(route('login'));
        $this->delete(route('admin.categories.destroy', $category))->assertRedirect(route('login'));
        $this->delete(route('admin.categories.destroy-unused'))->assertRedirect(route('login'));
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->role = 'admin';
        $user->status = 'active';
        $user->save();

        return $user;
    }

    private function category(string $name, bool $active = true): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => (string) Str::uuid(),
            'description' => null,
            'is_active' => $active,
        ]);
    }

    private function item(Category $category, User $owner, string $status, bool $hidden): int
    {
        return DB::table('items')->insertGetId([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'name' => 'Test equipment',
            'description' => 'Equipment for category protection tests.',
            'condition' => 'good',
            'status' => $status,
            'pickup_area' => 'Baghdad',
            'max_borrow_days' => 7,
            'hidden_at' => $hidden ? now() : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
