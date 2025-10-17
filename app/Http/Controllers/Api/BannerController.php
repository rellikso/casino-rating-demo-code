<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BannerResource;
use App\Models\Banner;
use App\Models\BannerPosition;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class BannerController extends Controller
{
    #[OAT\Get(
        path: '/api/banner/{positionSlug}',
        operationId: 'get-banner-by-position',
        summary: 'Get active banner by position slug',
        tags: ['Banners'],
        parameters: [
            new OAT\Parameter(
                name: 'positionSlug',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'string', example: 'header')
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Active banner for the specified position',
                content: new OAT\JsonContent(ref: '#/components/schemas/BannerResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Banner not found'
            ),
            new OAT\Response(
                response: Response::HTTP_INTERNAL_SERVER_ERROR,
                description: 'Internal server error'
            ),
            new OAT\Response(
                response: Response::HTTP_SERVICE_UNAVAILABLE,
                description: 'Service unavailable'
            ),
            new OAT\Response(
                response: Response::HTTP_TOO_MANY_REQUESTS,
                description: 'Rate limit exceeded'
            ),
        ]
    )]
    public function show(string $positionSlug, Request $request)
    {
        $position = BannerPosition::where('slug', $positionSlug)->first();

        if (! $position) {
            return response()->json(['message' => 'Position not found'], Response::HTTP_NOT_FOUND);
        }

        $banner = Banner::active()
            ->where('position_id', $position->id)
            ->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }, 'casino' => function ($query) use ($request) {
                $query->with(['translations' => function ($query) use ($request) {
                    $query->where('locale', $request->session()->get('locale', config('app.locale')));
                }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
                    'bonuses' => function ($query) {
                        $query->active();
                    }, 'bonuses.translations', 'bonuses.bonusType.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations',
                    'languages', 'badges.translations', 'currencies.translations', 'pros.translations', 'contras.translations', 'owner', 'platform',
                    'similarCasinos',
                ]);
            }, 'position',
            ])
            ->first();

        if (! $banner) {
            return response()->json(['message' => 'Active banner not found for this position'], Response::HTTP_NOT_FOUND);
        }

        return (new BannerResource($banner))->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }
}
