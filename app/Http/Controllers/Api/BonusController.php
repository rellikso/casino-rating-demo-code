<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BonusSearchRequest;
use App\Http\Resources\Api\BonusResource;
use App\Models\Bonus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class BonusController extends Controller
{
    #[OAT\Get(
        path: '/api/bonuses',
        operationId: 'get-bonuses',
        summary: 'Get paginated list of bonuses',
        tags: ['Bonuses'],
        parameters: [
            // Поля перевода
            new OAT\Parameter(name: 'title', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),

            new OAT\Parameter(name: 'promocode', in: 'query', required: false, schema: new OAT\Schema(type: 'string', maxLength: 255)),
            new OAT\Parameter(name: 'slug', in: 'query', required: false, schema: new OAT\Schema(type: 'string', maxLength: 255)),
            new OAT\Parameter(name: 'bonus_type_id', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),

            // Ordering
            new OAT\Parameter(name: 'order_by', in: 'query', required: false, schema: new OAT\Schema(type: 'string', enum: ['wagering', 'created_at'])),
            new OAT\Parameter(name: 'order_direction', in: 'query', required: false, schema: new OAT\Schema(type: 'string', enum: ['asc', 'desc'])),

            new OAT\Parameter(name: 'in_stories_presence', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', enum: [0, 1])),

            // Пагинация
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1, maximum: 100)),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'List of bonuses',
                content: new OAT\JsonContent(
                    oneOf: [
                        // Standard format
                        new OAT\Schema(
                            type: 'object',
                            properties: [
                                new OAT\Property(
                                    property: 'data',
                                    type: 'array',
                                    items: new OAT\Items(ref: '#/components/schemas/BonusResource')
                                ),
                                new OAT\Property(
                                    property: 'links',
                                    type: 'object',
                                    properties: [
                                        new OAT\Property(property: 'first', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/bonuses?page=1'),
                                        new OAT\Property(property: 'last', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/bonuses?page=2'),
                                        new OAT\Property(property: 'prev', type: 'string', format: 'uri', nullable: true, example: null),
                                        new OAT\Property(property: 'next', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/bonuses?page=2'),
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
                                                    new OAT\Property(property: 'url', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/bonuses?page=2'),
                                                    new OAT\Property(property: 'label', type: 'string', example: '2'),
                                                    new OAT\Property(property: 'page', type: 'integer', nullable: true, example: 2),
                                                    new OAT\Property(property: 'active', type: 'boolean', example: false),
                                                ]
                                            )
                                        ),
                                        new OAT\Property(property: 'path', type: 'string', format: 'uri', example: 'https://casino-rating.local/api/bonuses'),
                                        new OAT\Property(property: 'per_page', type: 'integer', example: 10),
                                        new OAT\Property(property: 'to', type: 'integer', example: 10),
                                        new OAT\Property(property: 'total', type: 'integer', example: 12),
                                    ]
                                ),
                            ]
                        ),
                        // Stories format
                        new OAT\Schema(
                            type: 'object',
                            properties: [
                                new OAT\Property(
                                    property: 'data',
                                    type: 'array',
                                    items: new OAT\Items(
                                        type: 'object',
                                        properties: [
                                            new OAT\Property(
                                                property: 'casino',
                                                type: 'object',
                                                properties: [
                                                    new OAT\Property(property: 'logo', type: 'string', format: 'uri', example: 'https://casino-rating.local/storage/casino-logo.jpg'),
                                                    new OAT\Property(property: 'name', type: 'string', example: 'Casino 1'),
                                                    new OAT\Property(property: 'slug', type: 'string', example: 'casino-1'),
                                                    new OAT\Property(property: 'url', type: 'string', format: 'uri', example: 'https://casino-1.com'),
                                                    new OAT\Property(property: 'theme_color', type: 'string', example: '#123123'),
                                                    new OAT\Property(property: 'title', type: 'string', example: 'Best Bonus Offer'),
                                                ]
                                            ),
                                            new OAT\Property(
                                                property: 'bonuses',
                                                type: 'array',
                                                items: new OAT\Items(
                                                    type: 'object',
                                                    properties: [
                                                        new OAT\Property(property: 'image', type: 'string', format: 'uri', example: 'https://casino-rating.local/storage/bonus-image.jpg'),
                                                        new OAT\Property(property: 'description', type: 'string', example: 'Get 100% up to $200'),
                                                    ]
                                                )
                                            ),
                                        ]
                                    )
                                ),
                            ]
                        ),
                    ],
                    description: 'Response format depends on the in_stories_presence parameter. When in_stories_presence=1 is provided, the stories format is returned.'
                )
            ),
            new OAT\Response(
                response: Response::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation errors',
                content: new OAT\JsonContent(properties: [
                    new OAT\Property(property: 'message', description: 'General error message', type: 'string'),
                    new OAT\Property(property: 'errors', type: 'object', properties: [
                        new OAT\Property('promocode', type: 'array', items: new OAT\Items(type: 'string')),
                        new OAT\Property('order_by', type: 'array', items: new OAT\Items(type: 'string')),
                        new OAT\Property('order_direction', type: 'array', items: new OAT\Items(type: 'string')),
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
    public function index(BonusSearchRequest $request)
    {
        // Check if in_stories_presence parameter is present and true
        if ($request->filled('in_stories_presence') && $request->boolean('in_stories_presence')) {
            return $this->getStoriesFormat($request);
        }

        $bonuses = Bonus::query()
            ->active()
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
            }, 'bonusType' => function ($query) use ($request) {
                $query->with(['translations' => function ($query) use ($request) {
                    $query->where('locale', $request->session()->get('locale', config('app.locale')));
                }]);
            }]);

        // --- Фильтры по основным полям ---
        if ($request->filled('promocode')) {
            $bonuses->where('promocode', 'like', "%{$request->promocode}%");
        }

        // --- Поиск по переводам ---
        if ($request->filled('title')) {
            $bonuses->whereHas('translations', fn (Builder $q) => $q->where('title', 'like', "%{$request->title}%"));
        }

        if ($request->filled('slug')) {
            $bonuses->whereHas('translations', fn (Builder $q) => $q->where('slug', 'like', "%{$request->slug}%"));
        }

        if ($request->filled('bonus_type_id')) {
            $bonuses->where('bonus_type_id', $request->bonus_type_id);
        }

        if ($request->filled('order_by') && in_array($request->order_by, ['wagering'])) {
            $orderDirection = $request->input('order_direction', 'asc');
            $bonuses->orderBy($request->order_by, $orderDirection);
        }

        // --- Пагинация ---
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $bonuses = $bonuses->limit($limit)->get();
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 10);
            $bonuses = $bonuses->paginate($perPage);
        }

        return BonusResource::collection($bonuses)->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }

    /**
     * Get bonuses in stories format
     */
    private function getStoriesFormat(BonusSearchRequest $request)
    {
        $bonuses = Bonus::query()
            ->active()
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
            },
            ])
            ->where('in_stories_presence', true);

        // --- Фильтры по основным полям ---
        if ($request->filled('promocode')) {
            $bonuses->where('promocode', 'like', "%{$request->promocode}%");
        }

        // --- Поиск по переводам ---
        if ($request->filled('title')) {
            $bonuses->whereHas('translations', fn (Builder $q) => $q->where('title', 'like', "%{$request->title}%"));
        }

        // Get all bonuses (no pagination for stories format)
        $bonuses = $bonuses->get();

        // Transform to stories format
        $storiesData = $bonuses->map(function ($bonus) {
            $casino = $bonus->casino;
            $translation = $bonus->translations->firstWhere('locale', app()->getLocale())
                          ?? $bonus->translations->first();

            return [
                'casino' => [
                    'logo' => $casino->logo ? Storage::disk('public')->url($casino->logo) : null,
                    'name' => $casino->name,
                    'slug' => $casino->slug,
                    'url' => $casino->url,
                ],
                'bonuses' => [
                    [
                        'theme_color' => $bonus->shadow_color ?? '#000000',
                        'image' => $bonus->story_image ? Storage::disk('public')->url($bonus->story_image) : null,
                        'title' => $translation->title ?? '',
                    ],
                ],
            ];
        });

        return response()->json(['data' => $storiesData]);
    }

    #[OAT\Get(
        path: '/api/bonuses/{bonus}',
        operationId: 'get-bonus',
        summary: 'Get single bonus by ID',
        tags: ['Bonuses'],
        parameters: [
            new OAT\Parameter(
                name: 'bonus',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Bonus details',
                content: new OAT\JsonContent(ref: '#/components/schemas/BonusResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Bonus not found'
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
    public function show(Bonus $bonus, Request $request)
    {
        $bonus->load(['translations' => function ($query) use ($request) {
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
        }, 'bonusType' => function ($query) use ($request) {
            $query->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }]);
        }]);

        return (new BonusResource($bonus))->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }

    #[OAT\Post(
        path: '/api/bonuses/{bonus}/like',
        operationId: 'like-bonus',
        summary: 'Like or dislike a bonus',
        tags: ['Bonuses'],
        parameters: [
            new OAT\Parameter(
                name: 'bonus',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        requestBody: new OAT\RequestBody(
            content: new OAT\JsonContent(
                type: 'object',
                properties: [
                    new OAT\Property(
                        property: 'action',
                        type: 'string',
                        enum: ['like', 'unlike'],
                        example: 'like'
                    ),
                    new OAT\Property(property: 'locale', enum: ['en', 'ru', 'tr'], example: 'en'),
                ],
                required: ['action']
            )
        ),
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Bonus likes updated',
                content: new OAT\JsonContent(ref: '#/components/schemas/BonusResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Bonus not found'
            ),
            new OAT\Response(
                response: Response::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation error'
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
    public function like(Request $request, Bonus $bonus)
    {
        $request->validate([
            'action' => 'required|in:like,unlike',
            'locale' => ['nullable', 'string', 'in:'.implode(',', config('languages'))],
        ]);

        if ($request->action === 'like') {
            $bonus->increment('likes_count');
        } else {
            // Unlike - decrement but don't go below 0
            if ($bonus->likes_count > 0) {
                $bonus->decrement('likes_count');
            }
        }

        // Reload the bonus to get updated likes_count
        $bonus->refresh();

        $bonus->load(['translations' => function ($query) use ($request) {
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
        }, 'bonusType' => function ($query) use ($request) {
            $query->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }]);
        }]);

        return new BonusResource($bonus);
    }
}
