<?php

namespace App\Actions\Cv\Pdf;

use App\Actions\Cv\Profile\GetProfileAction;
use App\Actions\Link\GetLinksByTypeAction;
use App\Enums\TypeEnum;

class GetProfileForPdfAction
{
    /**
     * @param int $userId
     * @return array<string, mixed>
     */
    public function execute(int $userId): array
    {
        $profile = resolve(GetProfileAction::class)->execute($userId);
        $links   = resolve(GetLinksByTypeAction::class)->execute($userId, TypeEnum::CV);

        return [
            'fullname' => $profile->fullname,
            'intro'    => $profile->formattedIntro,
            'location' => $profile->location,
            'links'    => $links,
        ];
    }
}
