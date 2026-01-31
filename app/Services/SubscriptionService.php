<?php

namespace App\Services;

use App\Models\Subscription;

class SubscriptionService
{
    public function getAllWithFeatures(?string $currentSubscriptionName = null)
    {
        $query = Subscription::with(['features:id,name,type'])->orderBy('id');

        if (!is_null($currentSubscriptionName)) {
            // Define tier order (lower => lower tier). Adjust or extend as needed.
            $tiers = [
                'Silver' => 1,
                'Gold' => 2,
                'Platinum' => 3,
            ];

            $currentNameNormalized = trim($currentSubscriptionName);
            $currentRank = $tiers[$currentNameNormalized] ?? null;

            if (!is_null($currentRank)) {
                // Build allowed names: those with rank >= currentRank
                $allowed = array_filter($tiers, function ($rank) use ($currentRank) {
                    return $rank >= $currentRank;
                });

                $allowedNames = array_keys($allowed);

                $query->whereIn('name', $allowedNames);
            }
            // If current subscription name not in tier map, fall back to no filtering
        }

        return $query->get();
    }
}
