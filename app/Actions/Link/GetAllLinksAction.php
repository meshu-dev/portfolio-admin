<?php

namespace App\Actions\Link;

use App\Models\Link;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class GetAllLinksAction
{
    /**
     * @return Collection<int, Link>
     */
    public function execute(): Collection
    {
        return Link::where('user_id', Auth::id())->get();
    }
}
