<?php

namespace App\Actions\Deploy;

use App\Exceptions\SiteDeployException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeploySiteAction
{
    /**
     * Starts a public site's deploy workflow on GitHub Actions.
     *
     * @param string $site A key of `services.github.sites`, e.g. 'cv' or 'portfolio'
     * @throws SiteDeployException
     */
    public function execute(string $site): void
    {
        $token = config('services.github.deploy_token');

        throw_unless($token, SiteDeployException::class, 'GitHub deploy token is not set');

        $repository = config("services.github.sites.{$site}.repository");
        $workflow   = config("services.github.sites.{$site}.workflow");

        $response = Http::withToken($token)
            ->withHeaders(['X-GitHub-Api-Version' => '2022-11-28'])
            ->acceptJson()
            ->post(
                config('services.github.api_url') . "/repos/{$repository}/actions/workflows/{$workflow}/dispatches",
                ['ref' => config("services.github.sites.{$site}.ref")]
            );

        if ($response->failed()) {
            Log::error('DeploySiteAction', ['site' => $site, 'status' => $response->status(), 'body' => $response->json()]);

            throw new SiteDeployException("GitHub answered with status {$response->status()}");
        }
    }
}
