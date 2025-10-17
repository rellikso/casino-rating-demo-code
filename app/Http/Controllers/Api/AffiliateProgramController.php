<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AffiliateProgramSearchRequest;
use App\Http\Resources\Api\AffiliateProgramResource;
use App\Models\AffiliateProgram;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class AffiliateProgramController extends Controller
{
    #[OAT\Get(
        path: '/api/affiliate-programs',
        operationId: 'get-affiliate-programs',
        summary: 'Get paginated list of affiliate programs',
        tags: ['Affiliate Programs'],
        parameters: [
            // Поля перевода
            new OAT\Parameter(name: 'name', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),
            new OAT\Parameter(name: 'payment_term', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),
            new OAT\Parameter(name: 'reporting_period', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),
            new OAT\Parameter(name: 'hold', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),

            // Пагинация
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1, maximum: 100)),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Paginated or limited list of affiliate programs',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(
                            property: 'data',
                            type: 'array',
                            items: new OAT\Items(ref: '#/components/schemas/AffiliateProgramResource')
                        ),
                        new OAT\Property(
                            property: 'links',
                            type: 'object',
                            properties: [
                                new OAT\Property(property: 'first', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/affiliate-programs?page=1'),
                                new OAT\Property(property: 'last', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/affiliate-programs?page=2'),
                                new OAT\Property(property: 'prev', type: 'string', format: 'uri', nullable: true, example: null),
                                new OAT\Property(property: 'next', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/affiliate-programs?page=2'),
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
                                            new OAT\Property(property: 'url', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/affiliate-programs?page=2'),
                                            new OAT\Property(property: 'label', type: 'string', example: '2'),
                                            new OAT\Property(property: 'page', type: 'integer', nullable: true, example: 2),
                                            new OAT\Property(property: 'active', type: 'boolean', example: false),
                                        ]
                                    )
                                ),
                                new OAT\Property(property: 'path', type: 'string', format: 'uri', example: 'https://casino-rating.local/api/affiliate-programs'),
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
                description: 'Validation errors',
                content: new OAT\JsonContent(properties: [
                    new OAT\Property(property: 'message', description: 'General error message', type: 'string'),
                    new OAT\Property(property: 'errors', type: 'object', anyOf: [
                        new OAT\Schema,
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
    public function index(AffiliateProgramSearchRequest $request)
    {
        $affiliatePrograms = AffiliateProgram::query()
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
            }, 'paymentSystems']);

        // --- Поиск по переводам ---
        if ($request->filled('name')) {
            $affiliatePrograms->whereHas('translations', fn (Builder $q) => $q->where('name', 'like', "%{$request->name}%"));
        }

        if ($request->filled('payment_term')) {
            $affiliatePrograms->whereHas('translations', fn (Builder $q) => $q->where('payment_term', 'like', "%{$request->payment_term}%"));
        }

        if ($request->filled('reporting_period')) {
            $affiliatePrograms->whereHas('translations', fn (Builder $q) => $q->where('reporting_period', 'like', "%{$request->reporting_period}%"));
        }

        if ($request->filled('hold')) {
            $affiliatePrograms->whereHas('translations', fn (Builder $q) => $q->where('hold', 'like', "%{$request->hold}%"));
        }

        // --- Пагинация ---
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $affiliatePrograms = $affiliatePrograms->limit($limit)->get();

            return AffiliateProgramResource::collection($affiliatePrograms)->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 10);
            $affiliatePrograms = $affiliatePrograms->paginate($perPage);

            return AffiliateProgramResource::collection($affiliatePrograms)->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
        }
    }

    #[OAT\Get(
        path: '/api/affiliate-programs/{affiliateProgram}',
        operationId: 'get-affiliate-program',
        summary: 'Get single affiliate program by ID',
        tags: ['Affiliate Programs'],
        parameters: [
            new OAT\Parameter(
                name: 'affiliateProgram',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Affiliate program details',
                content: new OAT\JsonContent(ref: '#/components/schemas/AffiliateProgramResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Affiliate program not found'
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
    public function show(AffiliateProgram $affiliateProgram, Request $request)
    {
        $affiliateProgram->load(['translations' => function ($query) use ($request) {
            $query->where('locale', $request->session()->get('locale', config('app.locale')));
        }, 'casino' => function ($query) use ($request) {
            $query->with->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
                'bonuses' => function ($query) {
                    $query->active();
                }, 'bonuses.translations', 'bonuses.bonusType.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations',
                'languages', 'badges.translations', 'currencies.translations', 'pros.translations', 'contras.translations', 'owner', 'platform',
                'similarCasinos',
            ]);
        }, 'paymentSystems']);

        return (new AffiliateProgramResource($affiliateProgram))->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }
}
