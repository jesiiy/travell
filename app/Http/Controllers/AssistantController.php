<?php

namespace App\Http\Controllers;

use App\Services\AssistantParser;
use App\Services\RecommendationService;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function handle(Request $request, AssistantParser $parser, RecommendationService $recommender)
    {
        $message = (string)$request->input('message', '');
        $prefs = $parser->parse($message);
        $limit = (int)$request->input('limit', 10);
        $result = $recommender->recommend($prefs, $limit);

        return response()->json([
            'preferences' => $prefs,
            'recommendations' => $result,
        ]);
    }
}

