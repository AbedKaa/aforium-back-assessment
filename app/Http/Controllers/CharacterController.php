<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CharacterController extends Controller
{
    public function index(Request $request, ApiService $service)
    {
        $validator = Validator::make($request->query(), [
            'page' => ['integer', 'min:1'],
            'name' => ['string', 'min:1', 'max:50'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'eroor' => [
                    'message' => 'validation fail',
                    'details' => $validator->errors(),
                ],
            ]);
        }

        $page = ($request->query('page', 1));
        $name = $request->query('name');

        $result = $service->getCharacters($page, $name);

        if (($result['ok'] ?? false) === false && ($result['status'] ?? 0) === 404) {
            return response()->json([
                'data' => [],
                'meta' => [
                    'page' => $page,
                    'pages' => 0,
                    'count' => 0,
                    'has_next' => false,
                    'has_prev' => false,
                ]
            ]);
        }

        if (($result['ok'] ?? false) === false) {
            return response()->json([
                'error' => [
                    'message' => 'service unavailable',
                ],
            ]);
        }

        $api = $result['data'];
        $info = $api['info'] ?? [];
        $results = $api['results'] ?? [];

        return response()->json([
            'meta' => [
                'page' => request('page', 1),
                'pages' => $info['pages'] ?? 0,
                'count' => $info['count'] ?? 0,
                'has_next' => !empty($info['next']),
                'has_prev' => !empty($info['prev']),
            ],
            'data' => array_map(function ($f) {
                return [
                    'id' => $f['id'],
                    'name' => $f['name'],
                    'status' => $f['status'],
                    'species' => $f['species'],
                    'image' => $f['image'],
                ];
            }, $results),
        ]);
    }


    public function show(int $id, ApiService $service)
    {
        if ($id <= 0) {
            return response()->json([
                'error' => [
                    'message' => 'failed',
                    'detail' => 'id must be positive',
                ],
            ], 422);
        }

        $result = $service->getCharacterById($id);

        if (($result['ok'] ?? false) === false && ($result['ok'] ?? 0) === 404) {
            return response()->json([
                'error' => [
                    'message' => 'Character not found',
                ],
            ]);
        }

        if (($result['ok'] ?? false) === false) {
            return response()->json([
                'error' => [
                    'message' => 'sevice unavailable',
                ],
            ]);
        }

        $ch = $result['data'];

        return response()->json([
            'id' => $ch['id'],
            'name' => $ch['name'],
            'status' => $ch['status'],
            'species' => $ch['species'],
            'gender' => $ch['gender'],
            'origin' => $ch['origin'],
            'location' => $ch['location'],
            'image' => $ch['image'],
            'episode_count' => count($ch['episode']),
        ]);
    }
}
