<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Link\{DeleteLinkAction, GetAllLinksAction, GetLinkAction, UpsertLinkAction};
use App\Enums\FlashTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\LinkRequest;
use App\Http\Resources\Admin\LinkResource;
use Inertia\{Inertia, Response};
use Symfony\Component\HttpFoundation\RedirectResponse;

class LinkController extends Controller
{
    public function list(): Response
    {
        $links = resolve(GetAllLinksAction::class)->execute();
        return Inertia::render('Link/Links', ['links' => $links]);
    }

    public function view(string $id): Response
    {
        $link = resolve(GetLinkAction::class)->execute($id);
        return Inertia::render('Link/Link', ['link' => resolve(LinkResource::class, ['resource' => $link])]);
    }

    public function new(): Response
    {
        return Inertia::render('Link/Link');
    }

    public function add(LinkRequest $request): RedirectResponse
    {
        resolve(UpsertLinkAction::class)->execute($request->all());

        Inertia::flash([
            'message' => 'Link has been added',
            'type'    => FlashTypeEnum::SUCCESS,
        ]);

        return to_route('links.list');
    }

    public function edit(LinkRequest $request, string $id): RedirectResponse
    {
        $request->merge(['id' => $id]);
        resolve(UpsertLinkAction::class)->execute($request->all());

        Inertia::flash([
            'message' => 'Link has been updated',
            'type'    => FlashTypeEnum::SUCCESS,
        ]);

        return to_route('links.list');
    }

    public function delete(string $id): RedirectResponse
    {
        resolve(DeleteLinkAction::class)->execute($id);

        Inertia::flash([
            'message' => 'Link has been deleted',
            'type'    => FlashTypeEnum::SUCCESS,
        ]);

        return to_route('links.list');
    }
}
