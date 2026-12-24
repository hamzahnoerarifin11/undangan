<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Rsvp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'website' => ['nullable', 'string', 'max:200'], // honeypot
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'attendance_status' => ['nullable', 'string', Rule::in([
                Rsvp::STATUS_HADIR,
                Rsvp::STATUS_TIDAK_HADIR,
                Rsvp::STATUS_RAGU,
            ])],
            'message' => ['required', 'string', 'min:3', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Mohon tuliskan nama Anda.',
            'message.required' => 'Mohon tuliskan ucapan atau doa terbaik Anda.',
            'message.min' => 'Ucapan minimal 3 karakter.',
            'message.max' => 'Ucapan maksimal 1000 karakter.',
        ];
    }
}
