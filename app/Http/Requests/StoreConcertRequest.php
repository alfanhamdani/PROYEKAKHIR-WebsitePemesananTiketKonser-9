<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConcertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date', 'after_or_equal:now'],
            'description' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'tiers' => ['required', 'array'],
            'tiers.Reguler.price' => ['required', 'numeric', 'min:1000'],
            'tiers.Reguler.total_quota' => ['required', 'integer', 'min:1'],
            'tiers.VIP.price' => ['required', 'numeric', 'min:1000'],
            'tiers.VIP.total_quota' => ['required', 'integer', 'min:1'],
            'tiers.VVIP.price' => ['required', 'numeric', 'min:1000'],
            'tiers.VVIP.total_quota' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'event_date.required' => 'Jadwal konser wajib diisi.',
            'event_date.date' => 'Format jadwal konser tidak valid.',
            'event_date.after_or_equal' => 'Tanggal dan waktu konser tidak boleh sudah terlewat. Pilih waktu saat ini atau ke depan.',
        ];
    }
    
    public function attributes(): array
    {
        return [
            'title' => 'judul konser',
            'artist' => 'artis/penampil',
            'venue' => 'lokasi konser',
            'event_date' => 'jadwal konser',
            'description' => 'deskripsi konser',
            'tiers.Reguler.price' => 'harga tiket Reguler',
            'tiers.Reguler.total_quota' => 'kuota tiket Reguler',
            'tiers.VIP.price' => 'harga tiket VIP',
            'tiers.VIP.total_quota' => 'kuota tiket VIP',
            'tiers.VVIP.price' => 'harga tiket VVIP',
            'tiers.VVIP.total_quota' => 'kuota tiket VVIP',
        ];
    }
}