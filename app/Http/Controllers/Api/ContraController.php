<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ContraSearchRequest;
use App\Http\Resources\Api\ContraResource;
use App\Models\Contra;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class ContraController extends Controller
{
    #[OAT\Get(
        path: '/api/contras',
        operationId: 'get-contras',
        summary: 'Get paginated list of contras',
        tags: ['Contras'],
        parameters: [
            new OAT\Parameter(name: 'name', in: 'query', required: false, schema: new OAT\Schema(type: 'string', maxLength: 255)),

            // Pagination
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1, maximum: 100)),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'List of contras',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(
                            property: 'data',
                            type: 'array',
                            items: new OAT\Items(ref: '#/components/schemas/ContraResource')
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
                            new OAT\Property('name', type: 'array', items: new OAT\Items(type: 'string')),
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
    public function index(ContraSearchRequest $request)
    {
        $contras = Contra::query()
            ->active()
            ->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }]);

        // Filters
        if ($request->filled('name')) {
            $contras->whereHas('translations', fn ($q) => $q->where('name', 'like', "%{$request->name}%"));
        }

        $contras = $contras->ordered();

        // Pagination
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $contras = $contras->limit($limit)->get();
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 10);
            $contras = $contras->paginate($perPage);
        }

        return ContraResource::collection($contras)->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }

    #[OAT\Get(
        path: '/api/contras/{contra}',
        operationId: 'get-contra',
        summary: 'Get single contra by ID',
        tags: ['Contras'],
        parameters: [
            new OAT\Parameter(
                name: 'contra',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Contra details',
                content: new OAT\JsonContent(ref: '#/components/schemas/ContraResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Contra not found'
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
    public function show(Contra $contra, Request $request)
    {
        $contra->load(['translations' => function ($query) use ($request) {
            $query->where('locale', $request->session()->get('locale', config('app.locale')));
        }]);

        return (new ContraResource($contra))->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }
}
