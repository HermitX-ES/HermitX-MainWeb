<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact.index');
    }

    public function send(Request $request)
    {
        // Honeypot: si viene relleno es un bot
        if ($request->filled('website')) {
            return back()->with('success', __('app.contact.sent'));
        }

        // Turnstile CAPTCHA
        $turnstile = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'secret'   => env('TURNSTILE_SECRET_KEY'),
            'response' => $request->input('cf-turnstile-response'),
            'remoteip' => $request->ip(),
        ]);

        if (! ($turnstile->json('success') ?? false)) {
            return back()->withInput()->withErrors([
                'cf-turnstile-response' => __('app.contact.captcha_error'),
            ]);
        }

        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:5000',
            'type'    => 'nullable|in:general,quote,support',
        ]);

        // Guardar en BD
        ContactMessage::create([
            ...$validated,
            'locale' => app()->getLocale(),
        ]);

        // Enviar email de notificación
        try {
            Mail::to(env('MAIL_TO_ADDRESS', config('mail.from.address')))
                ->send(new ContactMessageMail(
                    senderName:  $validated['name'],
                    senderEmail: $validated['email'],
                    msgType:     $validated['type']    ?? 'general',
                    msgSubject:  $validated['subject'] ?? '',
                    msgBody:     $validated['message'],
                    msgLocale:   app()->getLocale(),
                ));
        } catch (\Throwable $e) {
            Log::error('ContactMessageMail failed: ' . $e->getMessage());
        }

        return back()->with('success', __('app.contact.sent'));
    }
}
