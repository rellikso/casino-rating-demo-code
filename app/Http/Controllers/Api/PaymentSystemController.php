<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PaymentSystemSearchRequest;
use App\Http\Resources\Api\PaymentSystemResource;
use App\Models\PaymentSystem;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class PaymentSystemController extends Controller
{
    #[OAT\Get(
        path: '/api/payment-systems',
        operationId: 'get-payment-systems',
        summary: 'Get paginated list of payment systems',
        tags: ['Payment Systems'],
        parameters: [
            // Filters
            new OAT\Parameter(name: 'title', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),

            // Pagination
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1, maximum: 100)),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Paginated or limited list of payment systems',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(
                            property: 'data',
                            type: 'array',
                            items: new OAT\Items(ref: '#/components/schemas/PaymentSystemResource')
                        ),
                        new OAT\Property(
                            property: 'links',
                            type: 'object',
                            properties: [
                                new OAT\Property(property: 'first', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/payment-systems?page=1'),
                                new OAT\Property(property: 'last', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/payment-systems?page=2'),
                                new OAT\Property(property: 'prev', type: 'string', format: 'uri', nullable: true, example: null),
                                new OAT\Property(property: 'next', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/payment-systems?page=2'),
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
                                            new OAT\Property(property: 'url', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/payment-systems?page=2'),
                                            new OAT\Property(property: 'label', type: 'string', example: '2'),
                                            new OAT\Property(property: 'page', type: 'integer', nullable: true, example: 2),
                                            new OAT\Property(property: 'active', type: 'boolean', example: false),
                                        ]
                                    )
                                ),
                                new OAT\Property(property: 'path', type: 'string', format: 'uri', example: 'https://casino-rating.local/api/payment-systems'),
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
    public function index(PaymentSystemSearchRequest $request)
    {
        $paymentSystems = PaymentSystem::query();

        // --- Filters ---
        if ($request->filled('title')) {
            $paymentSystems->where('title', 'like', "%{$request->title}%");
        }

        // --- Eager load casinos with all relations ---
        $paymentSystems->with(['casinos' => function ($query) use ($request) {
            $query->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
                'bonuses.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations',
                'languages',
            ]);
        }]);

        // --- Pagination ---
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $paymentSystems = $paymentSystems->limit($limit)->get();

            return PaymentSystemResource::collection($paymentSystems);
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 10);
            $paymentSystems = $paymentSystems->paginate($perPage);

            return PaymentSystemResource::collection($paymentSystems);
        }
    }

    #[OAT\Get(
        path: '/api/payment-systems/{paymentSystem}',
        operationId: 'get-payment-system',
        summary: 'Get single payment system by ID',
        tags: ['Payment Systems'],
        parameters: [
            new OAT\Parameter(
                name: 'paymentSystem',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Payment system details',
                content: new OAT\JsonContent(ref: '#/components/schemas/PaymentSystemResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Payment system not found'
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
    public function show(PaymentSystem $paymentSystem, Request $request)
    {
        $paymentSystem->load(['casinos' => function ($query) use ($request) {
            $query->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }, 'providers', 'paymentSystems', 'devices', 'games', 'games.gameType.translation',
                'bonuses.translations', 'blacklistReasons.translations', 'affiliatePrograms.translations',
                'languages',
            ]);
        }]);

        return new PaymentSystemResource($paymentSystem);
    }
}
