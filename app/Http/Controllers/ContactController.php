<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable', 'string', 'max:0'],
        ], [
            'name.required' => 'اكتب اسمك رجاءً.',
            'email.required' => 'اكتب بريدك الإلكتروني.',
            'email.email' => 'اكتب بريداً إلكترونياً صحيحاً.',
            'message.required' => 'اكتب رسالتك رجاءً.',
            'message.min' => 'الرسالة يجب أن تحتوي على 10 أحرف على الأقل.',
            'message.max' => 'الرسالة يجب ألا تتجاوز 3000 حرف.',
            'website.max' => 'تعذّر إرسال الرسالة.',
        ]);

        $recipient = config('contact.email');
        if (! is_string($recipient) || ! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages([
                'contact' => 'بريد الإدارة غير مهيأ حالياً. حاول لاحقاً.',
            ]);
        }

        $body = "رسالة من نموذج التواصل في عُهدة\n\n"
            . "الاسم: {$data['name']}\nالبريد: {$data['email']}\n\n{$data['message']}";

        try {
            Mail::raw($body, function ($mail) use ($recipient, $data) {
                $mail->to($recipient)
                    ->replyTo($data['email'])
                    ->subject('رسالة تواصل من موقع عُهدة');
            });
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect()->to(route('home').'#contact')
                ->withInput($request->only('name', 'email', 'message'))
                ->withErrors(['contact' => 'تعذّر إرسال الرسالة الآن. حاول مرة أخرى لاحقاً.']);
        }

        return redirect()->to(route('home').'#contact')
            ->with('contact_success', 'تم إرسال رسالتك للإدارة. شكراً لتواصلك ويانا.');
    }
}
