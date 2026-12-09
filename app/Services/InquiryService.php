<?php

namespace App\Services;

use App\Mail\InquiryAcknowledgement;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryService
{
    /**
     * Persist the inquiry first (the source of truth), then attempt mail.
     * A mail failure never loses the lead: it is logged and recorded on the row.
     */
    public function submit(array $data, ?string $ip, ?string $userAgent): Inquiry
    {
        $inquiry = Inquiry::create($data + [
            'ip_address' => $ip,
            'user_agent' => $userAgent ? mb_substr($userAgent, 0, 512) : null,
            'consent' => true,
        ]);

        $errors = [];

        try {
            Mail::to(config('brand.inquiry_recipient'))->send(new InquiryReceived($inquiry));
            $inquiry->admin_notified_at = now();
        } catch (Throwable $e) {
            $errors[] = 'admin: '.$e->getMessage();
            Log::error('Inquiry admin notification failed', ['inquiry' => $inquiry->id, 'error' => $e->getMessage()]);
        }

        try {
            Mail::to($inquiry->email, $inquiry->fullName())->send(new InquiryAcknowledgement($inquiry));
            $inquiry->acknowledged_at = now();
        } catch (Throwable $e) {
            $errors[] = 'ack: '.$e->getMessage();
            Log::warning('Inquiry acknowledgement failed', ['inquiry' => $inquiry->id, 'error' => $e->getMessage()]);
        }

        $inquiry->mail_error = $errors ? mb_substr(implode(' | ', $errors), 0, 2000) : null;
        $inquiry->save();

        return $inquiry;
    }
}
