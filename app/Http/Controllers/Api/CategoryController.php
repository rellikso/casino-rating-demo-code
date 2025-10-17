<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CategorySearchRequest;
use App\Http\Resources\Api\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
    #[OAT\Get(
        path: '/api/categories',
        operationId: 'get-categories',
        summary: 'List and filter categories',
        tags: ['Categories'],
        parameters: [
            new OAT\Parameter(name: 'filter_field', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),
            new OAT\Parameter(name: 'filter_value', in: 'query', required: false, schema: new OAT\Schema(type: 'string')),
            new OAT\Parameter(name: 'page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer')),
            new OAT\Parameter(name: 'per_page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer')),
            new OAT\Parameter(name: 'limit', in: 'query', required: false, schema: new OAT\Schema(type: 'integer')),
            new OAT\Parameter(name: 'locale', in: 'query', required: false, schema: new OAT\Schema(type: 'string', enum: ['en', 'ru', 'tr'])),
        ],
        responses: [
            new OAT\Response(
                response: 200,
                description: 'List of categories',
                content: new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(
                            property: 'data',
                            type: 'array',
                            items: new OAT\Items(ref: '#/components/schemas/CategoryResource')
                        ),
                        new OAT\Property(
                            property: 'links',
                            type: 'object',
                            properties: [
                                new OAT\Property(property: 'first', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/categories?page=1'),
                                new OAT\Property(property: 'last', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/categories?page=2'),
                                new OAT\Property(property: 'prev', type: 'string', format: 'uri', nullable: true, example: null),
                                new OAT\Property(property: 'next', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/categories?page=2'),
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
                                            new OAT\Property(property: 'url', type: 'string', format: 'uri', nullable: true, example: 'https://casino-rating.local/api/categories?page=2'),
                                            new OAT\Property(property: 'label', type: 'string', example: '2'),
                                            new OAT\Property(property: 'page', type: 'integer', nullable: true, example: 2),
                                            new OAT\Property(property: 'active', type: 'boolean', example: false),
                                        ]
                                    )
                                ),
                                new OAT\Property(property: 'path', type: 'string', format: 'uri', example: 'https://casino-rating.local/api/categories'),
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
    public function index(CategorySearchRequest $request)
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        if ($request->has('locale')) {
            $locale = $request->input('locale');
        }

        $categories = Category::query()
            ->active()
            ->with(['translations' => function ($query) use ($locale) {
                $query->where('locale', $locale);
            }]);

        // Apply filters
        $categories->when($request->filled('filter_field'), function ($query) use ($request) {
            $query->where('filter_field', $request->filter_field);
        })
            ->when($request->filled('filter_value'), function ($query) use ($request) {
                $query->where('filter_value', $request->filter_value);
            })
            ->ordered();

        // Apply pagination or limit
        if ($request->filled('limit')) {
            // Return simple list with limited items
            $limit = $request->input('limit', 10);
            $categories = $categories->limit($limit)->get();
        } else {
            // Return paginated list
            $perPage = $request->input('per_page', 15);
            $categories = $categories->paginate($perPage);
        }

        return CategoryResource::collection($categories)->additional(['locale' => $locale]);
    }

    #[OAT\Get(
        path: '/api/categories/{category}',
        operationId: 'get-category',
        summary: 'Get single category by ID',
        tags: ['Categories'],
        parameters: [
            new OAT\Parameter(
                name: 'category',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer', example: 1)
            ),
            new OAT\Parameter(
                name: 'locale',
                in: 'query',
                required: false,
                schema: new OAT\Schema(type: 'string', enum: ['en', 'ru', 'tr'])
            ),
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'Category details',
                content: new OAT\JsonContent(ref: '#/components/schemas/CategoryResource')
            ),
            new OAT\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Category not found'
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
    public function show(Category $category, Request $request)
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        if ($request->has('locale')) {
            $locale = $request->input('locale');
        }

        $category->load(['translations' => function ($query) use ($locale) {
            $query->where('locale', $locale);
        }]);

        return (new CategoryResource($category))->additional(['locale' => $locale]);
    }
}
