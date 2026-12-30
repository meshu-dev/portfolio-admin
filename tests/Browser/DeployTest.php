<?php

use App\Enums\UserEnum;
use App\Models\User;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('starts a deploy', function (string $site, string $button) {
    // Arrange
    config(['services.github.deploy_token' => 'test-token']);
    Http::fake(['api.github.com/*' => Http::response(null, 204)]);
    $page = visit("/{$site}/deploy")
        ->assertNoSmoke();

    // Act
    $page->press($button);

    // Assert
    $page->assertSee('Deploy has started');
    Http::assertSentCount(1);
})->with([
    'CV'        => ['cv', 'Deploy CV'],
    'portfolio' => ['portfolio', 'Deploy portfolio'],
]);
