<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BannerPositionSearchRequest;
use App\Http\Resources\Api\BannerPositionResource;
use App\Models\BannerPosition;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class BannerPositionController extends Controller
{
    #[OAT\Get(
        path: '/api/banner-positions',
        operationId: 'get-banner-positions',
        summary: 'Get list of banner positions',
        tags: ['Banner Positions'],
        parameters: [
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'List of banner positions',
                content: new OAT\JsonContent(
                    type: 'array',
                    items: new OAT\Items(ref: '#/components/schemas/BannerPositionResource')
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
    public function index(BannerPositionSearchRequest $request)
    {
        $positions = BannerPosition::query()
            ->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }])
            ->get();

        return BannerPositionResource::collection($positions)->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }
}
