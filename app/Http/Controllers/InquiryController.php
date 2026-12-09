<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Services\InquiryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request, InquiryService $inquiries): JsonResponse|RedirectResponse
    {
        try {
            $inquiries->submit(
                collect($request->validated())->except(['consent', 'company_url'])->all(),
                $request->ip(),
                $request->userAgent(),
            );
        } catch (Throwable $e) {
            // Storage failed: never pretend the submission worked.
            Log::error('Inquiry could not be stored', ['error' => $e->getMessage()]);
            $message = 'Sorry, something went wrong on our side and your message was not sent. Please try again or email us directly.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 500)
                : back()->withInput()->with('inquiry_error', $message);
        }

        return $request->expectsJson()
            ? response()->json(['message' => config('content.form.success_body')])
            : back()->with('inquiry_success', true);
    }
}
