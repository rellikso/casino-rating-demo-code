<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CasinoSearchRequest;
use App\Http\Resources\Api\CasinoResource;
use App\Models\Casino;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class CasinoController extends Controller
{
    #[OAT\Get(
        path: '/api/casinos',
        operationId: 'get-casinos',
        summary: 'List and filter casinos',
        tags: ['Casinos'],
        parameters: [
            new OAT\Parameter(name: 'name', in: 'query', required: false, schema: new OAT\Schema(type: 'string', example: 'Test Casino')),
            new OAT\Parameter(name: 'slug', in: 'query', required: false, schema: new OAT\Schema(type: 'string', example: 'test-casino')),
            new OAT\Parameter(name: 'url', in: 'query', required: false, schema: new OAT\Schema(type: 'string', format: 'url', example: 'https://testcasino.com')),
            new OAT\Parameter(name: 'bonus_title', in: 'query', required: false, schema: new OAT\Schema(type: 'string', example: 'Best Bonus')),
            new OAT\Parameter(name: 'created_at', in: 'query', required: false, schema: new OAT\Schema(type: 'string', example: '2025-09-24')),

            new OAT\Parameter(name: 'min_deposit', in: 'query', required: false, schema: new OAT\Schema(type: 'number', example: 100)),
            new OAT\Parameter(name: 'max_deposit', in: 'query', required: false, schema: new OAT\Schema(type: 'number', example: 5000)),

            new OAT\Parameter(name: 'min_withdrawal', in: 'query', required: false, schema: new OAT\Schema(type: 'number', example: 100)),
            new OAT\Parameter(name: 'max_withdrawal', in: 'query', required: false, schema: new OAT\Schema(type: 'number', example: 5000)),
            new OAT\Parameter(name: 'wagering', in: 'query', required: false, schema: new OAT\Schema(type: 'number', example: 100)),
            new OAT\Parameter(name: 'rating_editors', in: 'query', required: false, schema: new OAT\Schema(type: 'number', example: 4.9)),
            new OAT\Parameter(name: 'rating_speed', in: 'query', required: false, schema: new OAT\Schema(type: 'number', example: 4.8)),
            new OAT\Parameter(name: 'rating_reliability', in: 'query', required: false, schema: new OAT\Schema(type: 'number', example: 4.8)),
            new OAT\Parameter(name: 'games_number', in: 'query', required: false, schema: new OAT\Schema(type: 'string', example: '8000+')),

            new OAT\Parameter(name: 'is_blacklisted', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', enum: [0, 1])),
            new OAT\Parameter(name: 'for_highrollers', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', enum: [0, 1])),
            new OAT\Parameter(name: 'mobile_version', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', enum: [0, 1])),
            new OAT\Parameter(name: 'affiliate_program', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', enum: [0, 1])),
            new OAT\Parameter(name: 'bookmaker', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', enum: [0, 1])),
            new OAT\Parameter(name: 'bount_bonuses', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', enum: [0, 1])),

            // Массивные фильтры
            new OAT\Parameter(
                name: 'providers[]',
                in: 'query',
                required: false,
                description: 'Filter by provider IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'payment_systems[]',
                in: 'query',
                required: false,
                description: 'Filter by payment system IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'devices[]',
                in: 'query',
                required: false,
                description: 'Filter by device IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'games[]',
                in: 'query',
                required: false,
                description: 'Filter by game IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'game_types[]',
                in: 'query',
                required: false,
                description: 'Filter by game type IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'currencies[]',
                in: 'query',
                required: false,
                description: 'Filter by currency IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'pros[]',
                in: 'query',
                required: false,
                description: 'Filter by pro IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'contras[]',
                in: 'query',
                required: false,
                description: 'Filter by contra IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'bonuses[]',
                in: 'query',
                required: false,
                description: 'Filter by bonus IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'bonus_types[]',
                in: 'query',
                required: false,
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'blacklist_reasons[]',
                in: 'query',
                required: false,
                description: 'Filter by blacklist reason IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'similar_casinos[]',
                in: 'query',
                required: false,
                description: 'Filter by similar casino IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'languages[]',
                in: 'query',
                required: false,
                description: 'Filter by language IDs',
                schema: new OAT\Schema(type: 'array', items: new OAT\Items(type: 'integer', example: 1)),
                style: 'form',
                explode: true,
            ),
            new OAT\Parameter(
                name: 'owner_id',
                in: 'query',
                required: false,
                schema: new OAT\Schema(type: 'integer', example: 1),
            ),
            new OAT\Parameter(
                name: 'platform_id',
                in: 'query',
                required: false,
                schema: new OAT\Schema(type: 'integer', example: 1),
            ),

            // Сортировка
            new OAT\Parameter(
                name: 'sort_by',
                in: 'query',
                required: false,
                description: 'Field to sort by',
                schema: new OAT\Schema(
                    type: 'string',
                    enum: [
                        'id', 'name', 'slug', 'url', 'min_deposit', 'wagering',
                        'rating_editors', 'rating_speed', 'rating_reliability',
                        'payout_min', 'payout_max', 'min_withdrawal', 'max_withdrawal',
                        'win_rate', 'games_number', 'bount_bonuses',
                    ],
                    example: 'name'
                )
            ),
            new OAT\Parameter(
                name: 'sort_direction',
                in: 'query',
                required: false,
                description: 'Sort direction',
                schema: new OAT\Schema(type: 'string', enum: ['asc', 'desc'], example: 'asc')
            ),

            // Пагинация
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', example: 1)),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', example: 10)),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', example: 10)),
        ],
        responses: [
            new OAT\Response(
                response: 200,
                description: 'Paginated list of casinos',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(
                            property: 'data',
                            type: 'array',
                            items: new OAT\Items(ref: '#/components/schemas/CasinoResource')
                        ),
                        new OAT\Property(
                            property: 'links',
                            type: 'object',
                            properties: [
                                new OAT\Property(property: 'first', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/casinos?page=1'),
                                new OAT\Property(property: 'last', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/casinos?page=2'),
                                new OAT\Property(property: 'prev', type: 'string', format: 'uri', nullable: true, example: null),
                                new OAT\Property(property: 'next', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/casinos?page=2'),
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
                                            new OAT\Property(property: 'url', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/casinos?page=2'),
                                            new OAT\Property(property: 'label', type: 'string', example: '2'),
                                            new OAT\Property(property: 'page', type: 'integer', nullable: true, example: 2),
                                            new OAT\Property(property: 'active', type: 'boolean', example: false),
                                        ]
                                    )
                                ),
                                new OAT\Property(property: 'path', type: 'string', format: 'uri', example: 'https://casino-rating.local/api/casinos'),
                                new OAT\Property(property: 'per_page', type: 'integer', example: 10),
                                new OAT\Property(property: 'to', type: 'integer', example: 10),
                                new OAT\Property(property: 'total', type: 'integer', example: 12),
                            ]
                        ),
                    ]
                )
            ),
            new OAT\Response(
                response: Response::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation errors'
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
    public function index(CasinoSearchRequest $request)
    {
        $casinos = Casino::query()
            ->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
                'bonuses' => function ($query) {
                    $query->active();
                }, 'bonuses.translations', 'bonuses.bonusType.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations',
                'languages', 'badges.translations', 'currencies.translations', 'pros.translations', 'contras.translations', 'owner', 'platform',
                'similarCasinos' => function ($query) use ($request) {
                    $query->with(['translations' => function ($query) use ($request) {
                        $query->where('locale', $request->session()->get('locale', config('app.locale')));
                    }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
                        'bonuses' => function ($query) {
                            $query->active();
                        }, 'bonuses.translations', 'bonuses.bonusType.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations',
                        'languages', 'badges.translations', 'currencies.translations', 'pros.translations', 'contras.translations', 'owner', 'platform',
                    ]);
                },
            ]);

        // --- Фильтры по основным полям ---
        if ($request->filled('name')) {
            $casinos->where('name', 'like', "%{$request->name}%");
        }

        if ($request->filled('slug')) {
            $casinos->where('slug', $request->slug);
        }

        if ($request->filled('url')) {
            $casinos->where('url', 'like', "%{$request->url}%");
        }

        if ($request->filled('bonus_title')) {
            $casinos->whereHas('translations', fn (Builder $q) => $q->where('bonus_title', 'like', "%{$request->bonus_title}%"));
        }

        if ($request->filled('bonus_types')) {
            $casinos->whereHas('bonuses', fn (Builder $q) => $q->whereIn('bonus_type_id', $request->bonus_types));
        }

        if ($request->filled('games_number')) {
            $casinos->where('games_number', 'like', "%{$request->games_number}%");
        }

        if ($request->filled('min_deposit')) {
            $casinos->where('min_deposit', '>=', $request->min_deposit);
        }

        if ($request->filled('max_deposit')) {
            $casinos->where('min_deposit', '<=', $request->max_deposit);
        }

        if ($request->filled('min_withdrawal')) {
            $casinos->where('min_withdrawal', '>=', $request->min_withdrawal);
        }

        if ($request->filled('max_withdrawal')) {
            $casinos->where('min_withdrawal', '<=', $request->max_withdrawal);
        }

        if ($request->filled('created_at')) {
            $casinos->where('created_at', '>=', $request->created_at.' 00:00:00');
        }

        if ($request->filled('wagering')) {
            $casinos->where('wagering', $request->wagering);
        }

        if ($request->filled('rating_editors')) {
            $casinos->where('rating_editors', '>=', $request->rating_editors);
        }

        if ($request->filled('rating_speed')) {
            $casinos->where('rating_speed', '>=', $request->rating_speed);
        }

        if ($request->filled('rating_reliability')) {
            $casinos->where('rating_reliability', '>=', $request->rating_reliability);
        }

        if ($request->filled('is_blacklisted')) {
            $casinos->where('is_blacklisted', $request->boolean('is_blacklisted'));
        }

        if ($request->filled('for_highrollers')) {
            $casinos->where('for_highrollers', $request->boolean('for_highrollers'));
        }

        if ($request->filled('mobile_version')) {
            $casinos->where('mobile_version', $request->boolean('mobile_version'));
        }

        if ($request->filled('affiliate_program')) {
            $casinos->where('affiliate_program', $request->boolean('affiliate_program'));
        }

        if ($request->filled('bookmaker')) {
            $casinos->where('bookmaker', $request->boolean('bookmaker'));
        }

        if ($request->filled('bount_bonuses')) {
            $casinos->where('bount_bonuses', $request->boolean('bount_bonuses'));
        }

        if ($request->filled('owner')) {
            $casinos->where('owner_id', $request->owner);
        }

        if ($request->filled('platform')) {
            $casinos->where('platform_id', $request->platform);
        }

        // --- Фильтры по связям ---
        if ($request->filled('providers')) {
            $casinos->whereHas('providers', fn (Builder $q) => $q->whereIn('providers.id', (array) $request->providers));
        }

        if ($request->filled('payment_systems')) {
            $casinos->whereHas('paymentSystems', fn (Builder $q) => $q->whereIn('payment_systems.id', (array) $request->payment_systems));
        }

        if ($request->filled('devices')) {
            $casinos->whereHas('devices', fn (Builder $q) => $q->whereIn('devices.id', (array) $request->devices));
        }

        if ($request->filled('games')) {
            $casinos->whereHas('games', fn (Builder $q) => $q->whereIn('games.id', (array) $request->games));
        }

        if ($request->filled('game_types')) {
            $casinos->whereHas('games', fn (Builder $q) => $q->whereHas('gameType', fn (Builder $qt) => $qt->whereIn('game_types.id', (array) $request->game_types)));
        }

        if ($request->filled('currencies')) {
            $casinos->whereHas('currencies', fn (Builder $q) => $q->whereIn('currencies.id', (array) $request->currencies));
        }

        if ($request->filled('pros')) {
            $casinos->whereHas('pros', fn (Builder $q) => $q->whereIn('pros.id', (array) $request->pros));
        }

        if ($request->filled('contras')) {
            $casinos->whereHas('contras', fn (Builder $q) => $q->whereIn('contras.id', (array) $request->contras));
        }

        if ($request->filled('blacklist_reasons')) {
            $casinos->whereHas('blacklistReasons', fn (Builder $q) => $q->whereIn('blacklisting_reasons.id', (array) $request->blacklist_reasons));
        }

        if ($request->filled('similar_casinos')) {
            $casinos->whereHas('similarCasinos', fn (Builder $q) => $q->whereIn('casinos.id', (array) $request->similar_casinos));
        }

        if ($request->filled('languages')) {
            $casinos->whereHas('languages', fn (Builder $q) => $q->whereIn('languages.id', (array) $request->languages));
        }

        // --- Сортировка ---
        $sortBy = $request->input('sort_by', 'id');
        $sortDirection = $request->input('sort_direction', 'desc');

        // Проверяем, что поле для сортировки допустимо
        $allowedSortFields = [
            'id', 'name', 'slug', 'url', 'min_deposit', 'wagering',
            'rating_editors', 'rating_speed', 'rating_reliability',
            'payout_min', 'payout_max', 'min_withdrawal', 'max_withdrawal',
            'win_rate', 'games_number', 'bount_bonuses',
        ];

        if (in_array($sortBy, $allowedSortFields)) {
            $casinos->orderBy($sortBy, $sortDirection);
        } else {
            // Сортировка по умолчанию, если указано недопустимое поле
            $casinos->orderBy('id', 'desc');
        }

        // --- Пагинация ---
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $casinos = $casinos->limit($limit)->get();

            return CasinoResource::collection($casinos);
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 10);
            $casinos = $casinos->paginate($perPage);

            return CasinoResource::collection($casinos)->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
        }
    }

    #[OAT\Get(
        path: '/api/casinos/{casino}',
        operationId: 'get-casino',
        summary: 'Get single casino by ID',
        tags: ['Casinos'],
        parameters: [
            new OAT\Parameter(
                name: 'casino',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Casino details',
                content: new OAT\JsonContent(ref: '#/components/schemas/CasinoResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Casino not found'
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
    public function show(Casino $casino, Request $request)
    {
        $casino->load(['translations' => function ($query) use ($request) {
            $query->where('locale', $request->session()->get('locale', config('app.locale')));
        }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
            'bonuses' => function ($query) {
                $query->active();
            }, 'bonuses.translations', 'bonuses.bonusType.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations', 'languages', 'badges.translations', 'currencies.translations', 'pros.translations', 'contras.translations', 'owner', 'platform',
            'similarCasinos' => function ($query) use ($request) {
                $query->with(['translations' => function ($query) use ($request) {
                    $query->where('locale', $request->session()->get('locale', config('app.locale')));
                }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
                    'bonuses' => function ($query) {
                        $query->active();
                    }, 'bonuses.translations', 'bonuses.bonusType.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations',
                    'languages', 'badges.translations', 'currencies.translations', 'pros.translations', 'contras.translations', 'owner', 'platform',
                ]);
            },
        ]);

        return (new CasinoResource($casino))->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }

    #[OAT\Get(
        path: '/api/casinos/deposit-withdrawal-ranges',
        operationId: 'get-deposit-withdrawal-ranges',
        summary: 'Get min/max deposit and withdrawal ranges across all casinos',
        tags: ['Casinos'],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Deposit and withdrawal ranges',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'min_deposit', type: 'number', format: 'float', example: 100.00),
                        new OAT\Property(property: 'max_deposit', type: 'number', format: 'float', example: 100.00),
                        new OAT\Property(property: 'min_withdrawal', type: 'number', format: 'float', example: 100.00),
                        new OAT\Property(property: 'max_withdrawal', type: 'number', format: 'float', example: 2000.00),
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
    public function depositWithdrawalRanges(Request $request)
    {
        $ranges = Casino::select(
            DB::raw('MIN(min_deposit) as min_deposit'),
            DB::raw('MAX(min_deposit) as max_deposit'),
            DB::raw('MIN(min_withdrawal) as min_withdrawal'),
            DB::raw('MAX(max_withdrawal) as max_withdrawal')
        )
            ->first();

        return response()->json([
            'min_deposit' => $ranges->min_deposit ?? 0,
            'max_deposit' => $ranges->max_deposit ?? 0,
            'min_withdrawal' => $ranges->min_withdrawal ?? 0,
            'max_withdrawal' => $ranges->max_withdrawal ?? 0,
        ]);
    }
}
