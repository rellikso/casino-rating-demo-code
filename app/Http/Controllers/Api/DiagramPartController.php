<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\DiagramPartResource;
use App\Models\DiagramPart;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;
use Symfony\Component\HttpFoundation\Response;

class DiagramPartController extends Controller
{
    #[OAT\Get(
        path: '/api/diagram-parts',
        operationId: 'get-diagram-parts',
        summary: 'Get list of diagram parts',
        tags: ['Diagram Parts'],
        parameters: [
        ],
        responses: [
            new OAT\Response(
                response: Response::HTTP_OK,
                description: 'List of diagram parts',
                content: new OAT\JsonContent(
                    type: 'array',
                    items: new OAT\Items(ref: '#/components/schemas/DiagramPartResource')
                )
            ),
        ]
    )]
    public function index(Request $request)
    {
        $diagramParts = DiagramPart::query()
            ->active()
            ->ordered()
            ->with(['translations' => function ($query) use ($request) {
                $query->where('locale', $request->session()->get('locale', config('app.locale')));
            }]);

        return DiagramPartResource::collection($diagramParts->get())->additional(['locale' => $request->session()->get('locale', config('app.locale'))]);
    }
}
