<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Deploy\DeploySiteAction;
use App\Enums\{FlashTypeEnum, UserEnum};
use App\Exceptions\SiteDeployException;
use App\Http\Controllers\Controller;
use App\Http\Requests\DeployRequest;
use Illuminate\Http\Request;
use Inertia\{Inertia, Response};
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * The routes pass the site ('cv' or 'portfolio') as a route default.
 */
class DeployController extends Controller
{
    public function view(Request $request, string $site): Response
    {
        return Inertia::render('Deploy', [
            'site'       => $site,
            'canDeploy'  => $request->user()?->id === UserEnum::ADMIN->value,
            'actionsUrl' => 'https://github.com/' . config("services.github.sites.{$site}.repository")
                . '/actions/workflows/' . config("services.github.sites.{$site}.workflow"),
        ]);
    }

    public function deploy(DeployRequest $request, string $site): RedirectResponse
    {
        try {
            resolve(DeploySiteAction::class)->execute($site);
        } catch (SiteDeployException $exception) {
            Inertia::flash([
                'message' => "The deploy could not be started: {$exception->getMessage()}",
                'type'    => FlashTypeEnum::ERROR,
            ]);

            return to_route("{$site}-deploy.view");
        }

        Inertia::flash([
            'message' => 'Deploy has started and will complete in the next few minutes',
            'type'    => FlashTypeEnum::SUCCESS,
        ]);

        return to_route("{$site}-deploy.view");
    }
}
