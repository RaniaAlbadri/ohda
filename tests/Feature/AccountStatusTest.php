<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_user_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk();
    }

    public function test_suspended_user_cannot_log_in(): void
    {
        $user = User::factory()->create();

        $user->status = 'suspended';
        $user->save();

        // كلمة مرور UserFactory الافتراضية هي password.
        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_suspended_user_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $user->status = 'suspended';
        $user->save();

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_status_change_requires_reason_and_records_action(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $member = User::factory()->create();

        // بدون سبب، تبقى حالة الحساب كما هي.
        $this->actingAs($admin)
            ->patch(route('admin.users.status', $member), [
                'status' => 'suspended',
            ])
            ->assertSessionHasErrors('reason');

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'status' => 'active',
        ]);

        $this->assertDatabaseCount('admin_actions', 0);

        // التعليق مع سبب ينشئ سجل إدارة.
        $this->actingAs($admin)
            ->patch(route('admin.users.status', $member), [
                'status' => 'suspended',
                'reason' => 'تعليق تجريبي للمراجعة.',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'status' => 'suspended',
        ]);

        $this->assertDatabaseHas('admin_actions', [
            'admin_id' => $admin->id,
            'target_user_id' => $member->id,
            'action' => 'suspend_user',
            'reason' => 'تعليق تجريبي للمراجعة.',
        ]);

        // إعادة التفعيل تحفظ إجراءً مستقلاً.
        $this->actingAs($admin)
            ->patch(route('admin.users.status', $member), [
                'status' => 'active',
                'reason' => 'اكتملت المراجعة.',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('admin_actions', [
            'target_user_id' => $member->id,
            'action' => 'activate_user',
            'reason' => 'اكتملت المراجعة.',
        ]);

        $this->assertDatabaseCount('admin_actions', 2);
    }
}
