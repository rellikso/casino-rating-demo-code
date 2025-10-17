<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\FooterBlockSearchRequest;
use App\Http\Resources\Api\FooterBlockResource;
use App\Models\FooterBlock;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class FooterBlockController extends Controller
{
    #[OAT\Get(
        path: '/api/footer-blocks',
        operationId: 'get-footer-blocks',
        summary: 'Get paginated list of footer blocks',
        tags: ['Footer Blocks'],
        parameters: [
            // Поля перевода
            new OAT\Parameter(name: 'title', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),
            new OAT\Parameter(name: 'footer_block_type_id', in: 'query', required: false, schema: new OAT\Schema(type: 'integer')),

            // Пагинация
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1, maximum: 100)),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Paginated or limited list of footer blocks',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(
                            property: 'data',
                            type: 'array',
                            items: new OAT\Items(ref: '#/components/schemas/FooterBlockResource')
                        ),
                        new OAT\Property(
                            property: 'links',
                            type: 'object',
                            properties: [
                                new OAT\Property(property: 'first', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/footer-blocks?page=1'),
                                new OAT\Property(property: 'last', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/footer-blocks?page=2'),
                                new OAT\Property(property: 'prev', type: 'string', format: 'uri', nullable: true, example: null),
                                new OAT\Property(property: 'next', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/footer-blocks?page=2'),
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
                                            new OAT\Property(property: 'url', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/footer-blocks?page=2'),
                                            new OAT\Property(property: 'label', type: 'string', example: '2'),
                                            new OAT\Property(property: 'page', type: 'integer', nullable: true, example: 2),
                                            new OAT\Property(property: 'active', type: 'boolean', example: false),
                                        ]
                                    )
                                ),
                                new OAT\Property(property: 'path', type: 'string', format: 'uri', example: 'https://casino-rating.local/api/footer-blocks'),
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
    public function index(FooterBlockSearchRequest $request)
    {
        $footerBlocks = FooterBlock::query()
            ->active()
            ->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }, 'footerBlockType' => function ($query) use ($request) {
                $query->with(['translations' => function ($query) use ($request) {
                    $query->where('locale', $request->session()->get('locale', config('app.locale')));
                }]);
            }]);

        if ($request->filled('footer_block_type_id')) {
            $footerBlocks->where('footer_block_type_id', $request->input('footer_block_type_id', 1));
        }

        // --- Поиск по переводам ---
        if ($request->filled('title')) {
            $footerBlocks->whereHas('translations', fn (Builder $q) => $q->where('title', 'like', "%{$request->title}%"));
        }

        $footerBlocks
            ->orderBy('sort_order', 'asc')
            ->orderBy('updated_at', 'desc');

        // --- Пагинация ---
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $footerBlocks = $footerBlocks->limit($limit)->get();
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 10);
            $footerBlocks = $footerBlocks->paginate($perPage);
        }

        return FooterBlockResource::collection($footerBlocks)->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }

    #[OAT\Get(
        path: '/api/footer-blocks/{footerBlock}',
        operationId: 'get-footer-block',
        summary: 'Get single footer block by ID',
        tags: ['Footer Blocks'],
        parameters: [
            new OAT\Parameter(
                name: 'footerBlock',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Footer block details',
                content: new OAT\JsonContent(ref: '#/components/schemas/FooterBlockResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Footer block not found'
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
    public function show(FooterBlock $footerBlock, Request $request)
    {
        $footerBlock->load(['translations' => function ($query) use ($request) {
            $query->where('locale', $request->session()->get('locale', config('app.locale')));
        }, 'footerBlockType' => function ($query) use ($request) {
            $query->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }]);
        }]);

        return (new FooterBlockResource($footerBlock))->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }
}
