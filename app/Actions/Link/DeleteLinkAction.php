<?php

namespace App\Actions\Link;

use App\Models\Link;
use Illuminate\Support\Facades\Auth;

class DeleteLinkAction
{
    /**
     * @param string $id
     * @return bool
     */
    public function execute(string $id): bool
    {
        return Link::where('user_id', Auth::id())
                   ->where('id', $id)
                   ->delete();
    }
}
