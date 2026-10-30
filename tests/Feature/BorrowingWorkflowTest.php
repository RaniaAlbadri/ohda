<?php

namespace Tests\Feature;

use App\Models\BorrowRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $borrower;
    private Item $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();
        $this->borrower = User::factory()->create();

        $category = Category::create([
            'name' => 'تصوير',
            'slug' => 'photography-test',
            'is_active' => true,
        ]);

        $this->item = $this->owner->items()->create([
            'category_id' => $category->id,
            'name' => 'كاميرا تجريبية',
            'description' => 'أداة خاصة بالاختبارات.',
            'condition' => 'good',
            'status' => 'published',
            'pickup_area' => 'الحرم الجامعي',
            'max_borrow_days' => 7,
        ]);
    }

    public function test_member_cannot_access_admin_dashboard(): void
    {
        $this->actingAs($this->borrower)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $this->owner->role = 'admin';
        $this->owner->save();

        $this->actingAs($this->owner)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_user_cannot_edit_another_users_item(): void
    {
        $this->actingAs($this->borrower)
            ->get(route('items.edit', $this->item))
            ->assertForbidden();

        $this->actingAs($this->borrower)
            ->patch(route('items.update', $this->item), [
                'name' => 'اسم غير مسموح',
                'category_id' => $this->item->category_id,
                'description' => 'محاولة تعديل أداة مستخدم آخر.',
                'condition' => 'good',
                'pickup_area' => 'مكان آخر',
                'max_borrow_days' => 3,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('items', [
            'id' => $this->item->id,
            'name' => 'كاميرا تجريبية',
            'owner_id' => $this->owner->id,
        ]);
    }

    public function test_owner_cannot_borrow_their_own_item(): void
    {
        $this->actingAs($this->owner)
            ->post(route('borrow-requests.store', $this->item), [
                'start_date' => today()->toDateString(),
                'end_date' => today()->addDays(2)->toDateString(),
                'purpose' => 'اختبار منع استعارة الأداة الخاصة.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('borrow_requests', 0);
    }

    public function test_approval_rejects_overlapping_pending_requests(): void
    {
        $firstRequest = $this->createBorrowRequest();

        $anotherBorrower = User::factory()->create();

        $secondRequest = $this->createBorrowRequest(
            borrower: $anotherBorrower
        );

        $this->actingAs($this->owner)
            ->patch(route('borrow-requests.approve', $firstRequest))
            ->assertRedirect(route('borrow-requests.incoming'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('borrow_requests', [
            'id' => $firstRequest->id,
            'status' => 'approved',
        ]);

        $this->assertDatabaseHas('borrow_requests', [
            'id' => $secondRequest->id,
            'status' => 'rejected',
        ]);

        // الطلب المرفوض لا يمكن قبوله لاحقاً بنفس الإجراء.
        $this->actingAs($this->owner)
            ->patch(route('borrow-requests.approve', $secondRequest))
            ->assertSessionHasErrors('decision');

        $this->assertSame(
            1,
            BorrowRequest::where('status', 'approved')->count()
        );
    }

    public function test_active_borrowing_cannot_be_cancelled(): void
    {
        $borrowRequest = $this->createBorrowRequest(status: 'active');

        $this->actingAs($this->borrower)
            ->patch(route('borrow-requests.cancel', $borrowRequest), [
                'cancellation_reason' => 'محاولة إلغاء بعد التسليم.',
            ])
            ->assertForbidden();

        $this->actingAs($this->owner)
            ->patch(route('borrow-requests.cancel', $borrowRequest), [
                'cancellation_reason' => 'محاولة إلغاء من المالك.',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('borrow_requests', [
            'id' => $borrowRequest->id,
            'status' => 'active',
            'cancelled_at' => null,
        ]);
    }

    public function test_review_requires_completion_and_can_only_be_added_once(): void
    {
        $borrowRequest = $this->createBorrowRequest(status: 'active');

        // قبل اكتمال الاستعارة، التقييم ممنوع.
        $this->actingAs($this->borrower)
            ->post(route('reviews.store', $borrowRequest), [
                'rating' => 5,
                'comment' => 'تقييم مبكر.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('reviews', 0);

        // نجهز حالة مكتملة لاختبار التقييم تحديداً.
        $borrowRequest->status = 'completed';
        $borrowRequest->save();

        // المالك لا يستطيع تقييم الطلب بدلاً من المستعير.
        $this->actingAs($this->owner)
            ->post(route('reviews.store', $borrowRequest), [
                'rating' => 5,
                'comment' => 'تقييم من المالك.',
            ])
            ->assertForbidden();

        $this->actingAs($this->borrower)
            ->post(route('reviews.store', $borrowRequest), [
                'rating' => 5,
                'comment' => 'تجربة جيدة.',
            ])
            ->assertRedirect(route('borrow-requests.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('reviews', [
            'borrow_request_id' => $borrowRequest->id,
            'rating' => 5,
            'comment' => 'تجربة جيدة.',
        ]);

        // إعادة الإرسال لا تنشئ تقييماً ثانياً.
        $this->actingAs($this->borrower)
            ->post(route('reviews.store', $borrowRequest), [
                'rating' => 1,
                'comment' => 'تقييم مكرر.',
            ])
            ->assertSessionHasErrors('rating');

        $this->assertDatabaseCount('reviews', 1);
    }

    private function createBorrowRequest(
        string $status = 'pending',
        ?User $borrower = null
    ): BorrowRequest {
        $borrowRequest = new BorrowRequest([
            'start_date' => today()->toDateString(),
            'end_date' => today()->addDays(2)->toDateString(),
            'purpose' => 'طلب تجريبي للاختبارات.',
        ]);

        $borrowRequest->item_id = $this->item->id;
        $borrowRequest->borrower_id = ($borrower ?? $this->borrower)->id;
        $borrowRequest->status = $status;
        $borrowRequest->save();

        return $borrowRequest;
    }
}
