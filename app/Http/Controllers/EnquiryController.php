<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Mail\NewEnquiry;
use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request)
    {
        $data = collect($request->validated())->except(['consent', 'website', 'started_at'])->all();
        $data['source_page'] = Str::limit((string) ($data['source_page'] ?? $request->headers->get('referer')), 250, '');
        $data['ip_address'] = $request->ip();
        $data['user_agent'] = Str::limit((string) $request->userAgent(), 250, '');

        $enquiry = Enquiry::create($data);

        if ($to = Setting::get('enquiry_notify_email')) {
            try {
                Mail::to($to)->send(new NewEnquiry($enquiry));
            } catch (\Throwable $e) {
                Log::warning('Enquiry notification email failed', ['enquiry' => $enquiry->id, 'error' => $e->getMessage()]);
            }
        }

        $message = $enquiry->type === 'consultation_call'
            ? "Thank you. Dr. Zohaib's assistant will contact you to confirm a time for your call."
            : "Thank you. Dr. Zohaib's assistant will call you to understand your concern and guide you on the next step.";

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 201);
        }

        return back()->with('enquiry_sent', $message)->withFragment('enquiry-sent');
    }
}
