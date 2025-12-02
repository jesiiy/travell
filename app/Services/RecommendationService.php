<?php

namespace App\Services;

use App\Models\Package;

class RecommendationService
{
    /**
     * Recommend tour packages based on simple content-based scoring.
     *
     * Preferences keys: destination (string|null), budget_min (float|null), budget_max (float|null),
     * duration_days (int|null), tags (array<string>|null).
     *
     * @param array $preferences
     * @param int $limit
     * @return array{data: array<int, array>, meta: array}
     */
    public function recommend(array $preferences, int $limit = 10): array
    {
        $destination = $preferences['destination'] ?? null;
        $budgetMin = $preferences['budget_min'] ?? null;
        $budgetMax = $preferences['budget_max'] ?? null;
        $durationPref = $preferences['duration_days'] ?? null;
        $prefTags = array_map('strtolower', $preferences['tags'] ?? []);

        $query = Package::query();

        if ($destination) {
            $query->where('destination', 'LIKE', "%$destination%");
        }
        if ($budgetMin !== null) {
            $query->where('price', '>=', $budgetMin);
        }
        if ($budgetMax !== null) {
            $query->where('price', '<=', $budgetMax);
        }

        $packages = $query->get();

        $scored = $packages->map(function (Package $p) use ($destination, $budgetMin, $budgetMax, $durationPref, $prefTags) {
            $score = 0.0;

            if ($destination) {
                $score += str_contains(strtolower($p->destination), strtolower($destination)) ? 3.0 : 0.0;
            }

            if ($budgetMin !== null && $budgetMax !== null) {
                $rangeMid = ($budgetMin + $budgetMax) / 2.0;
                $budgetDiff = abs($p->price - $rangeMid);
                $score += max(0.0, 3.0 - ($budgetDiff / max(1.0, $rangeMid)) * 3.0);
            } elseif ($budgetMin !== null) {
                $score += $p->price >= $budgetMin ? 1.0 : 0.0;
            } elseif ($budgetMax !== null) {
                $score += $p->price <= $budgetMax ? 1.0 : 0.0;
            }

            if ($durationPref !== null) {
                $durationDiff = abs($p->duration_days - (int)$durationPref);
                $score += max(0.0, 2.0 - ($durationDiff / max(1, (int)$durationPref)) * 2.0);
            }

            if (!empty($prefTags)) {
                $pkgTags = array_map('strtolower', $p->tags ?? []);
                $overlap = array_intersect($prefTags, $pkgTags);
                $score += min(2.0, count($overlap) * 0.5);
            }

            if ($p->rating !== null) {
                $score += min(1.5, (float)$p->rating / 5.0 * 1.5);
            }

            return [
                'package' => $p,
                'score' => round($score, 4),
            ];
        })
        ->sortByDesc('score')
        ->take($limit)
        ->values();

        return [
            'data' => $scored->map(function ($item) {
                /** @var Package $p */
                $p = $item['package'];
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'destination' => $p->destination,
                    'price' => $p->price,
                    'duration_days' => $p->duration_days,
                    'rating' => $p->rating,
                    'tags' => $p->tags,
                    'description' => $p->description,
                    'score' => $item['score'],
                ];
            })->toArray(),
            'meta' => [
                'count' => $scored->count(),
            ],
        ];
    }
}

