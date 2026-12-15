<?php

namespace App\Actions\Link;

use App\Models\Link;
use Illuminate\Support\Facades\Auth;

class GetLinkAction
{
    /**
     * @return Link
     */
    public function execute(string $id): Link
    {
        return Link::where('user_id', (int) Auth::id())
                   ->where('id', $id)
                   ->firstOrFail();
    }
}
