<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $clean = fn ($v) => is_string($v) ? trim(strip_tags($v)) : $v;

        $website = $clean($this->input('website'));
        if ($website && ! preg_match('#^https?://#i', $website)) {
            $website = 'https://'.$website;
        }

        $this->merge([
            'first_name' => $clean($this->input('first_name')),
            'last_name' => $clean($this->input('last_name')),
            'email' => is_string($this->input('email')) ? strtolower(trim($this->input('email'))) : $this->input('email'),
            'phone' => $clean($this->input('phone')),
            'company' => $clean($this->input('company')),
            'website' => $website ?: null,
            'message' => $clean($this->input('message')),
        ]);
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+().\-\s]{6,40}$/'],
            'company' => ['nullable', 'string', 'max:150'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'service' => ['nullable', 'string', Rule::exists('services', 'slug')],
            'budget' => ['required', Rule::in(array_keys(config('content.form.budgets')))],
            'message' => ['nullable', 'string', 'max:5000'],
            'consent' => ['accepted'],
            'source_page' => ['nullable', 'string', 'max:255'],
            // Honeypot: real people never see or fill this field.
            'company_url' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Please tell us your first name.',
            'last_name.required' => 'Please tell us your last name.',
            'email.required' => 'We need an email address to reply.',
            'email.email' => 'That email address does not look quite right.',
            'website.url' => 'Please enter a valid website address.',
            'phone.regex' => 'Please enter a valid phone number.',
            'budget.required' => 'Please choose a monthly budget range.',
            'budget.in' => 'Please choose one of the budget options.',
            'consent.accepted' => 'Please confirm you are happy for us to contact you.',
            'company_url.prohibited' => 'Your submission could not be processed.',
        ];
    }
}
