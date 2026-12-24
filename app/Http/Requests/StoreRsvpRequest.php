<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Rsvp;
use App\Models\WeddingSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRsvpRequest extends FormRequest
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
        $maxPax = max(1, (int) (WeddingSetting::query()->value('rsvp_max_pax') ?? 5));

        return [
            'website' => ['nullable', 'string', 'max:200'], // honeypot
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'attendance_status' => ['required', 'string', Rule::in([
                Rsvp::STATUS_HADIR,
                Rsvp::STATUS_TIDAK_HADIR,
                Rsvp::STATUS_RAGU,
            ])],
            'guest_count' => ['nullable', 'integer', 'min:0', "max:{$maxPax}"],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $maxPax = max(1, (int) (WeddingSetting::query()->value('rsvp_max_pax') ?? 5));

        return [
            'name.required' => 'Mohon tuliskan nama lengkap Anda.',
            'name.min' => 'Nama minimal terdiri dari 2 karakter.',
            'attendance_status.required' => 'Mohon pilih status kehadiran Anda.',
            'attendance_status.in' => 'Status kehadiran tidak valid.',
            'guest_count.max' => "Jumlah tamu maksimal {$maxPax} orang.",
            'guest_count.integer' => 'Jumlah tamu harus berupa angka.',
            'message.max' => 'Ucapan maksimal 1000 karakter.',
        ];
    }
}
