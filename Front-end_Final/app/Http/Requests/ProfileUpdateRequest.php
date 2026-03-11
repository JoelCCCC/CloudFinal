<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
// in app/Http/Requests/ProfileUpdateRequest.php

public function rules(): array
{
    return [
        'name' => ['string', 'max:255'],
        'email' => ['email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
        // Add these two lines
        'date_of_birth' => ['nullable', 'date'],
        'address' => ['nullable', 'string', 'max:255'],
        // ADD THIS LINE FOR THE PHOTO
        'profile_photo' => ['nullable', 'image', 'max:1024'], // e.g., max 1MB image
    ];
}
}
