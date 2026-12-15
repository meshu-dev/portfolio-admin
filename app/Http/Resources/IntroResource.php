<?php

namespace App\Http\Resources;

use App\Actions\Link\GetLinksByTypeAction;
use App\Enums\TypeEnum;
use App\Http\Resources\Portfolio\LinkResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class IntroResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $links = resolve(GetLinksByTypeAction::class)->execute((int) Auth::id(), TypeEnum::PORTFOLIO);

        return [
            'line1' => $this->line1,
            'line2' => $this->formattedLine2,
            'sites' => LinkResource::collection($links)
        ];
    }
}
