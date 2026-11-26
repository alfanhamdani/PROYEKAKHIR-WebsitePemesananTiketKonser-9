<?php

namespace App\Http\Requests;

use App\Models\Concert;

class UpdateConcertRequest extends StoreConcertRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $concert = $this->route('concert');
        if ($concert instanceof Concert) {
            $concert->load('ticketCategories');

            foreach (['Reguler', 'VIP', 'VVIP'] as $tierName) {
                $existingTier = $concert->ticketCategories->firstWhere('name', $tierName);
                if ($existingTier) {
                    $soldCount = max(0, $existingTier->total_quota - $existingTier->available_quota);
                    $minQuota = max(1, $soldCount);
                    $rules["tiers.{$tierName}.total_quota"] = ['required', 'integer', "min:{$minQuota}"];
                }
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        $messages = parent::messages();
        $messages['tiers.*.total_quota.min'] = ':attribute tidak boleh kurang dari jumlah tiket yang sudah terjual.';

        return $messages;
    }
}