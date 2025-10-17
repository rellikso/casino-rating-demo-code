<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BonusBadgeSearchRequest;
use App\Http\Resources\Api\BonusBadgeResource;
use App\Models\BonusBadge;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class BonusBadgeController extends Controller
{
    #[OAT\Get(
        path: '/api/bonus-badges',
        operationId: 'get-bonus-badges',
        summary: 'Get paginated list of bonus badges',
        tags: ['Bonus Badges'],
        parameters: [
            new OAT\Parameter(name: 'title', in: 'query', required: false, schema: new OAT\Schema(type: 'string', maxLength: 255)),

            // Pagination
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1, maximum: 100)),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'List of bonus badges',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(
                            property: 'data',
                            type: 'array',
                            items: new OAT\Items(ref: '#/components/schemas/BonusBadgeResource')
                        ),
                        new OAT\Property(
                            property: 'links',
                            type: 'object',
                            properties: [
                                new OAT\Property(property: 'first', type: 'string', format: 'uri', nullable: true),
                                new OAT\Property(property: 'last', type: 'string', format: 'uri', nullable: true),
                                new OAT\Property(property: 'prev', type: 'string', format: 'uri', nullable: true),
                                new OAT\Property(property: 'next', type: 'string', format: 'uri', nullable: true),
                            ]
                        ),
                        new OAT\Property(
                            property: 'meta',
                            type: 'object',
                            properties: [
                                new OAT\Property(property: 'current_page', type: 'integer'),
                                new OAT\Property(property: 'from', type: 'integer'),
                                new OAT\Property(property: 'last_page', type: 'integer'),
                                new OAT\Property(
                                    property: 'links',
                                    type: 'array',
                                    items: new OAT\Items(
                                        type: 'object',
                                        properties: [
                                            new OAT\Property(property: 'url', type: 'string', format: 'uri', nullable: true),
                                            new OAT\Property(property: 'label', type: 'string'),
                                            new OAT\Property(property: 'page', type: 'integer', nullable: true),
                                            new OAT\Property(property: 'active', type: 'boolean'),
                                        ]
                                    )
                                ),
                                new OAT\Property(property: 'path', type: 'string', format: 'uri'),
                                new OAT\Property(property: 'per_page', type: 'integer'),
                                new OAT\Property(property: 'to', type: 'integer'),
                                new OAT\Property(property: 'total', type: 'integer'),
                            ]
                        ),
                    ]
                )
            ),
            new OAT\Response(
                response: Response::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation errors',
                content: new OAT\JsonContent(properties: [
                    new OAT\Property(property: 'message', description: 'General error message', type: 'string'),
                    new OAT\Property(property: 'errors', type: 'object', anyOf: [
                        new OAT\Schema,
                        new OAT\Schema(properties: [
                            new OAT\Property('title', type: 'array', items: new OAT\Items(type: 'string')),
                        ]),
                    ]),
                ]),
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
    public function index(BonusBadgeSearchRequest $request)
    {
        $bonusBadges = BonusBadge::query()
            ->active()
            ->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }]);

        // Filters
        if ($request->filled('title')) {
            $bonusBadges->whereHas('translations', fn ($q) => $q->where('title', 'like', "%{$request->title}%"));
        }

        // Pagination
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $bonusBadges = $bonusBadges->limit($limit)->get();
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 10);
            $bonusBadges = $bonusBadges->paginate($perPage);
        }

        return BonusBadgeResource::collection($bonusBadges)->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }

    #[OAT\Get(
        path: '/api/bonus-badges/{bonusBadge}',
        operationId: 'get-bonus-badge',
        summary: 'Get single bonus badge by ID',
        tags: ['Bonus Badges'],
        parameters: [
            new OAT\Parameter(
                name: 'bonusBadge',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Bonus badge details',
                content: new OAT\JsonContent(ref: '#/components/schemas/BonusBadgeResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Bonus badge not found'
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
    public function show(BonusBadge $bonusBadge, Request $request)
    {
        $bonusBadge->load(['translations' => function ($query) use ($request) {
            $query->where('locale', $request->session()->get('locale', config('app.locale')));
        }]);

        return (new BonusBadgeResource($bonusBadge))->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }
}