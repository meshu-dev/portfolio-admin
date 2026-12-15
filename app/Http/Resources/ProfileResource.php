<?php

namespace App\Http\Resources;

use App\Actions\Link\GetLinksByTypeAction;
use App\Enums\TypeEnum;
use App\Http\Resources\Cv\LinkResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $links = resolve(GetLinksByTypeAction::class)->execute((int) Auth::id(), TypeEnum::CV);

        return [
            'fullname' => $this->fullname,
            'intro'    => $this->formattedIntro,
            'location' => $this->location,
            'sites'    => LinkResource::collection($links)
        ];
    }
}
