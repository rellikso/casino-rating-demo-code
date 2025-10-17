<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BadgeSearchRequest;
use App\Http\Resources\Api\BadgeResource;
use App\Models\Badge;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class BadgeController extends Controller
{
    #[OAT\Get(
        path: '/api/badges',
        operationId: 'get-badges',
        summary: 'List and filter badges',
        tags: ['Badges'],
        parameters: [
            new OAT\Parameter(name: 'title', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer')),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer')),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer')),
        ],
        responses: [
            new OAT\Response(
                response: 200,
                description: 'List of badges',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(
                            property: 'data',
                            type: 'array',
                            items: new OAT\Items(ref: '#/components/schemas/BadgeResource')
                        ),
                        new OAT\Property(
                            property: 'links',
                            type: 'object',
                            properties: [
                                new OAT\Property(property: 'first', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/badges?page=1'),
                                new OAT\Property(property: 'last', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/badges?page=2'),
                                new OAT\Property(property: 'prev', type: 'string', format: 'uri', nullable: true, example: null),
                                new OAT\Property(property: 'next', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/badges?page=2'),
                            ]
                        ),
                        new OAT\Property(
                            property: 'meta',
                            type: 'object',
                            properties: [
                                new OAT\Property(property: 'current_page', type: 'integer', example: 1),
                                new OAT\Property(property: 'from', type: 'integer', example: 1),
                                new OAT\Property(property: 'last_page', type: 'integer', example: 2),
                                new OAT\Property(
                                    property: 'links',
                                    type: 'array',
                                    items: new OAT\Items(
                                        type: 'object',
                                        properties: [
                                            new OAT\Property(property: 'url', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/badges?page=2'),
                                            new OAT\Property(property: 'label', type: 'string', example: '2'),
                                            new OAT\Property(property: 'page', type: 'integer', nullable: true, example: 2),
                                            new OAT\Property(property: 'active', type: 'boolean', example: false),
                                        ]
                                    )
                                ),
                                new OAT\Property(property: 'path', type: 'string', format: 'uri', example: 'https://casino-rating.local/api/badges'),
                                new OAT\Property(property: 'per_page', type: 'integer', example: 10),
                                new OAT\Property(property: 'to', type: 'integer', example: 10),
                                new OAT\Property(property: 'total', type: 'integer', example: 12),
                            ]
                        ),
                    ]
                )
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
    public function index(BadgeSearchRequest $request)
    {
        $badges = Badge::query()
            ->active()
            ->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }, 'casinos' => function ($query) use ($request) {
                $query->with(['translations' => function ($query) use ($request) {
                    $query->where('locale', $request->session()->get('locale', config('app.locale')));
                }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
                    'bonuses.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations',
                    'languages',
                ]);
            }]);

        // --- Поиск по переводам ---
        if ($request->filled('title')) {
            $badges->whereHas('translations', fn (Builder $q) => $q->where('title', 'like', "%{$request->title}%"));
        }

        // Apply pagination or limit
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $badges = $badges->limit($limit)->get();
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 15);
            $badges = $badges->paginate($perPage);
        }

        return BadgeResource::collection($badges)->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }

    #[OAT\Get(
        path: '/api/badges/{badge}',
        operationId: 'get-badge',
        summary: 'Get single badge by ID',
        tags: ['Badges'],
        parameters: [
            new OAT\Parameter(
                name: 'badge',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Badge details',
                content: new OAT\JsonContent(ref: '#/components/schemas/BadgeResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Badge not found'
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
    public function show(Badge $badge, Request $request)
    {
        $badge->load(['translations' => function ($query) use ($request) {
            $query->where('locale', $request->session()->get('locale', config('app.locale')));
        }, 'casinos' => function ($query) use ($request) {
            $query->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
                'bonuses.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations',
                'languages',
            ]);
        }]);

        return (new BadgeResource($badge))->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }
}
