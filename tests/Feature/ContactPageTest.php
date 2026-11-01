<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['contact.email' => 'admin@example.com']);
    }

    private function validMessage(): array
    {
        return [
            'name' => 'Rania',
            'email' => 'member@example.com',
            'message' => 'أرغب بمعرفة المزيد عن استعارة الأدوات.',
            'website' => '',
        ];
    }

    public function test_contact_message_goes_to_admin_with_visitors_reply_address(): void
    {
        Mail::shouldReceive('raw')->once()->withArgs(function ($body, $callback) {
            $email = new Email();
            $callback(new Message($email));
            $this->assertSame('admin@example.com', $email->getTo()[0]->getAddress());
            $this->assertSame('member@example.com', $email->getReplyTo()[0]->getAddress());
            $this->assertStringContainsString('Rania', $body);
            $this->assertStringContainsString($this->validMessage()['message'], $body);
            return true;
        });

        $this->post(route('contact.store'), $this->validMessage())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_success');
    }

    public function test_invalid_message_does_not_send_email(): void
    {
        Mail::shouldReceive('raw')->never();
        $this->from(route('home'))->post(route('contact.store'), [
            'name' => '', 'email' => 'invalid', 'message' => 'short',
        ])->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_honeypot_prevents_sending(): void
    {
        Mail::shouldReceive('raw')->never();
        $data = $this->validMessage();
        $data['website'] = 'spam';
        $this->post(route('contact.store'), $data)->assertSessionHasErrors('website');
    }

    public function test_missing_admin_email_does_not_report_success(): void
    {
        config(['contact.email' => null]);
        Mail::shouldReceive('raw')->never();
        $this->post(route('contact.store'), $this->validMessage())
            ->assertSessionHasErrors('contact')->assertSessionMissing('contact_success');
    }
}
