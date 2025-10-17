<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\OwnerSearchRequest;
use App\Http\Resources\Api\OwnerResource;
use App\Models\Owner;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class OwnerController extends Controller
{
    #[OAT\Get(
        path: '/api/owners',
        operationId: 'get-owners',
        summary: 'Get paginated list of owners',
        tags: ['Owners'],
        parameters: [
            new OAT\Parameter(name: 'name', in: 'query', required: false, schema: new OAT\Schema(type: 'string', maxLength: 255)),
            new OAT\Parameter(name: 'active', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', enum: [0, 1])),

            // Pagination
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1, maximum: 100)),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'List of owners',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(
                            property: 'data',
                            type: 'array',
                            items: new OAT\Items(ref: '#/components/schemas/OwnerResource')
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
    public function index(OwnerSearchRequest $request)
    {
        $owners = Owner::query()
            ->active()
            ->ordered();

        // Filters
        if ($request->filled('name')) {
            $owners->where('name', 'like', "%{$request->name}%");
        }

        // Pagination
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $owners = $owners->limit($limit)->get();
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 10);
            $owners = $owners->paginate($perPage);
        }

        return OwnerResource::collection($owners);
    }

    #[OAT\Get(
        path: '/api/owners/{owner}',
        operationId: 'get-owner',
        summary: 'Get single owner by ID',
        tags: ['Owners'],
        parameters: [
            new OAT\Parameter(
                name: 'owner',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Owner details',
                content: new OAT\JsonContent(ref: '#/components/schemas/OwnerResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Owner not found'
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
    public function show(Owner $owner)
    {
        return new OwnerResource($owner);
    }
}
