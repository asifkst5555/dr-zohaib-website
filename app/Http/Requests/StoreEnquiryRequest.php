<?php

namespace App\Http\Requests;

use App\Models\Enquiry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim(strip_tags((string) $this->input('name'))),
            'phone' => preg_replace('/[^\d+\-\s()]/', '', (string) $this->input('phone')),
            'message' => $this->filled('message') ? trim(strip_tags((string) $this->input('message'))) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys(Enquiry::TYPES))],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            // Pakistani or international numbers: 7–20 characters of digits, spaces, +, -, ( )
            'phone' => ['required', 'string', 'min:7', 'max:20', 'regex:/^\+?[\d\s\-()]{7,20}$/'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'concern' => ['nullable', 'required_if:type,symptom_callback', Rule::in(Enquiry::CONCERNS)],
            'patient_type' => ['nullable', Rule::in(['local', 'travel', 'abroad'])],
            'preferred_day' => ['nullable', Rule::in(Enquiry::DAYS)],
            'preferred_time' => ['nullable', Rule::in(Enquiry::TIMES)],
            'city' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:2000'],
            'source_page' => ['nullable', 'string', 'max:255'],
            'consent' => ['accepted'],
            // Spam protection: hidden honeypot must stay empty; form must not be submitted instantly.
            'website' => ['nullable', 'max:0'],
            'started_at' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone or WhatsApp number.',
            'concern.required_if' => 'Please choose what is troubling you (or "Not sure yet").',
            'consent.accepted' => 'Please agree to be contacted about your inquiry.',
            'website.max' => 'Your inquiry could not be sent. Please call us instead.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $v) {
            $started = (int) $this->input('started_at');
            if ($started && (now()->timestamp - $started) < 3) {
                $v->errors()->add('website', 'Your inquiry could not be sent. Please try again.');
            }
        }];
    }
}
