<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FrontFormController extends Controller
{
    public function contactStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => 'الاسم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صالح.',
            'message.required' => 'الرسالة مطلوبة.',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('contact')->with('success', 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.');
    }

    public function bookingStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_name' => ['required', 'string', 'max:255'],
            'patient_phone' => ['required', 'string', 'max:20'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'patient_name.required' => 'اسم المريض مطلوب.',
            'patient_phone.required' => 'رقم الهاتف مطلوب.',
            'appointment_date.required' => 'التاريخ مطلوب.',
            'appointment_time.required' => 'الوقت مطلوب.',
        ]);

        $validated['status'] = Appointment::STATUS_PENDING;
        // Normalize time to H:i:s if needed
        if (isset($validated['appointment_time']) && strlen($validated['appointment_time']) === 5) {
            $validated['appointment_time'] .= ':00';
        }
        Appointment::create($validated);

        return redirect()->route('booking')->with('booking_success', true);
    }

    public function newsletterStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'unique:newsletter_subscribers,email'],
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صالح.',
            'email.unique' => 'هذا البريد مسجل مسبقاً في النشرة.',
        ]);

        NewsletterSubscriber::create($validated);

        $redirect = $request->get('redirect', route('blog'));

        return redirect($redirect)->with('success', 'تم الاشتراك في النشرة بنجاح.');
    }
}

