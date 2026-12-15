<?php

namespace App\Actions\Link;

use App\Models\Link;
use Illuminate\Support\Facades\Auth;

class UpsertLinkAction
{
    /**
     * @param array<string, mixed> $params
     */
    public function execute(array $params): void
    {
        $userId = Auth::id();

        if (isset($params['id'])) {
            $id = $params['id'];
            unset($params['id']);

            $link = Link::where('user_id', $userId)
                        ->where('id', $id)
                        ->firstOrFail();

            $link->update([
                'name'  => $params['name'],
                'url'   => $params['url'],
                'icons' => $params['icons'],
            ]);
        } else {
            $params['user_id'] = $userId;
            $link = Link::create($params);
        }
        $link->types()->sync($params['types']);
    }
}
