<?php

namespace App\Services;

use App\Models\Package;

class AssistantParser
{
    public function parse(string $message): array
    {
        $text = strtolower($message);

        $budgetMin = null;
        $budgetMax = null;
        if (preg_match('/(\d+[\.,]?\d*)\s*(jt|juta|m)/', $text, $m)) {
            $val = (float)str_replace(',', '.', $m[1]);
            $budgetMax = (int)round($val * 1_000_000);
        } elseif (preg_match('/(\d{6,})/', $text, $m)) {
            $budgetMax = (int)$m[1];
        }

        $durationDays = null;
        if (preg_match('/(\d+)\s*hari/', $text, $m)) {
            $durationDays = (int)$m[1];
        } elseif (preg_match('/(\d+)d(\d+)n/', $text, $m)) {
            $durationDays = (int)$m[1] + (int)$m[2];
        } elseif (preg_match('/(\d+)d/', $text, $m)) {
            $durationDays = (int)$m[1];
        }

        $knownTags = [
            'pantai', 'kuliner', 'budaya', 'sejarah', 'petualangan', 'snorkeling', 'pulau', 'keluarga', 'belanja',
        ];
        $tags = [];
        foreach ($knownTags as $t) {
            if (str_contains($text, $t)) {
                $tags[] = $t;
            }
        }

        $dest = null;
        $destinations = Package::query()->select('destination')->distinct()->pluck('destination')->all();
        foreach ($destinations as $d) {
            if (str_contains($text, strtolower($d))) {
                $dest = $d;
                break;
            }
        }

        return [
            'destination' => $dest,
            'budget_min' => $budgetMin,
            'budget_max' => $budgetMax,
            'duration_days' => $durationDays,
            'tags' => $tags,
        ];
    }
}

