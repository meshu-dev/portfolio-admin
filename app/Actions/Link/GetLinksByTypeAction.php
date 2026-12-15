<?php

namespace App\Actions\Link;

use App\Enums\TypeEnum;
use App\Models\Link;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class GetLinksByTypeAction
{
    /**
     * @return Collection<int, Link>
     */
    public function execute(int $userId, TypeEnum $type): Collection
    {
        return Link::where('user_id', $userId)
                   ->whereHas('types', function (Builder $query) use ($type) {
                       $query->where('types.id', $type->value);
                   })
                   ->get();
    }
}
