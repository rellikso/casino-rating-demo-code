<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OAT;

#[OAT\Schema(
    schema: 'CategoryResource',
    properties: [
        new OAT\Property(property: 'id', type: 'integer', example: 1),
        new OAT\Property(property: 'icon', type: 'string', example: 'heroicon-o-star', nullable: true),
        new OAT\Property(property: 'filter_field', type: 'string', example: 'min_deposit', nullable: true),
        new OAT\Property(property: 'filter_value', type: 'string', example: '100', nullable: true),
        new OAT\Property(property: 'sort_order', type: 'integer', example: 1),
        new OAT\Property(property: 'active', type: 'boolean', example: true),
        new OAT\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2025-09-18T10:00:00.000000Z'),
        new OAT\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2025-09-18T10:00:00.000000Z'),
        new OAT\Property(property: 'translations', type: 'array', items: new OAT\Items(ref: '#/components/schemas/CategoryTranslationResource'), nullable: true),
        new OAT\Property(property: 'name', type: 'string', example: 'Popular Casinos', nullable: true),
        new OAT\Property(property: 'slug', type: 'string', example: 'popular-casinos', nullable: true),
    ]
)]
class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        if ($request->has('locale')) {
            $locale = $request->input('locale');
        }

        $filterField = $this->filter_field;
        if ($filterField && ($colonPos = strpos($filterField, ':')) !== false) {
            $filterField = substr($filterField, $colonPos + 1);
        }

        $filterValue = $this->filter_value;
        if (is_string($filterValue) && (str_contains($filterValue, '[') || str_contains($filterValue, '{'))) {
            $decodedValue = json_decode($filterValue, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $filterValue = $decodedValue;

                foreach ($filterValue as $key => $filterValueItem) {
                    $filterValue[$key] = (int) $filterValueItem;
                }
            }
        }

        $data = [
            'id' => $this->id,
            'icon' => $this->icon ? Storage::disk('public')->url($this->icon) : null,
            'filter_field' => $filterField,
            'filter_value' => $filterValue,
            'sort_order' => $this->sort_order,
            'active' => $this->active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];

        if ($locale) {
            $translation = $this->translations->where('locale', $locale)->first();

            if ($translation) {
                $data = array_merge($data, [
                    'name' => $translation->dynamic_name,
                    'slug' => $translation->dynamic_slug,
                ]);
            }
        } else {
            $data['translations'] = CategoryTranslationResource::collection($this->whenLoaded('translations'));
        }

        return $data;
    }
}
