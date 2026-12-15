<?php

use App\Enums\{FlashTypeEnum, UserEnum};
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;

describe('DeployController tests', function () {
    beforeEach(function () {
        config([
            'services.github.deploy_token'                  => 'test-token',
            'services.github.sites.portfolio.repository'    => 'owner/portfolio',
            'services.github.sites.portfolio.workflow'      => 'deploy.yml',
            'services.github.sites.portfolio.ref'           => 'main',
            'services.github.sites.cv.repository'           => 'owner/cv',
            'services.github.sites.cv.workflow'             => 'deploy.yml',
            'services.github.sites.cv.ref'                  => 'main',
        ]);
    });

    it('loads deploy page for each site', function (string $site) {
        // Arrange
        $this->actingAs(User::find(UserEnum::ADMIN));

        // Act
        $response = $this->get(route("{$site}-deploy.view"));

        // Assert
        $response->assertInertia(
            fn (Assert $page) => $page->component('Deploy')
                                      ->where('site', $site)
                                      ->where('canDeploy', true)
                                      ->where('actionsUrl', "https://github.com/owner/{$site}/actions/workflows/deploy.yml")
        );
    })->with(['cv', 'portfolio']);

    it('does not let the demo user deploy from the page', function () {
        // Arrange
        $this->actingAs(User::find(UserEnum::DEMO));

        // Act
        $response = $this->get(route('cv-deploy.view'));

        // Assert
        $response->assertInertia(fn (Assert $page) => $page->where('canDeploy', false));
    });

    it('starts the deploy workflow of each site', function (string $site) {
        // Arrange
        $this->actingAs(User::find(UserEnum::ADMIN));
        Http::fake(['api.github.com/*' => Http::response(null, 204)]);

        // Act
        $response = $this->post(route("{$site}-deploy.run"));

        // Assert
        $response->assertRedirect(route("{$site}-deploy.view"))
                ->assertInertiaFlash('message', 'Deploy has started and will complete in the next few minutes')
                ->assertInertiaFlash('type', FlashTypeEnum::SUCCESS);

        Http::assertSent(
            fn (Request $request) => $request->url() === "https://api.github.com/repos/owner/{$site}/actions/workflows/deploy.yml/dispatches"
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && $request['ref'] === 'main'
        );
    })->with(['cv', 'portfolio']);

    it('shows an error when GitHub refuses the deploy', function () {
        // Arrange
        $this->actingAs(User::find(UserEnum::ADMIN));
        Http::fake(['api.github.com/*' => Http::response(['message' => 'Not Found'], 404)]);

        // Act
        $response = $this->post(route('cv-deploy.run'));

        // Assert
        $response->assertRedirect(route('cv-deploy.view'))
                ->assertInertiaFlash('message', 'The deploy could not be started: GitHub answered with status 404')
                ->assertInertiaFlash('type', FlashTypeEnum::ERROR);
    });

    it('shows an error when no GitHub token is set', function () {
        // Arrange
        $this->actingAs(User::find(UserEnum::ADMIN));
        config(['services.github.deploy_token' => null]);
        Http::fake();

        // Act
        $response = $this->post(route('portfolio-deploy.run'));

        // Assert
        $response->assertRedirect(route('portfolio-deploy.view'))
                ->assertInertiaFlash('type', FlashTypeEnum::ERROR);
        Http::assertNothingSent();
    });

    it('does not let the demo user deploy', function () {
        // Arrange
        $this->actingAs(User::find(UserEnum::DEMO));
        Http::fake();

        // Act
        $response = $this->post(route('cv-deploy.run'));

        // Assert
        $response->assertForbidden();
        Http::assertNothingSent();
    });
});
