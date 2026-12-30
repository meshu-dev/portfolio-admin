<?php

use App\Enums\UserEnum;
use App\Models\{Repository, User};

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('lists the repositories', function () {
    // Act
    $page = visit('/portfolio/repositories');

    // Assert
    $page
        ->assertSee('Analytics Service')
        ->assertNoSmoke();
});

it('adds a repository', function () {
    // Arrange
    $page = visit('/portfolio/repositories')
        ->press('Add a repository')
        ->fill('name', 'Browser Test Repo')
        ->fill('url', 'https://github.com/example/browser-test');

    // Act
    $page->press('Add repository');

    // Assert
    $page
        ->assertSee('Repository has been added')
        ->assertSee('Browser Test Repo');
    expect(Repository::where('user_id', UserEnum::ADMIN)->where('name', 'Browser Test Repo')->exists())->toBeTrue();
});

it('deletes a repository after asking', function () {
    // Arrange
    $page = visit('/portfolio/repositories')
        ->click('[aria-label="Delete CMS Adapter"]')
        ->assertSee('Delete CMS Adapter?');

    // Act
    $page->press('Delete');

    // Assert
    $page->assertSee('Repository has been deleted');
    expect(Repository::where('user_id', UserEnum::ADMIN)->where('name', 'CMS Adapter')->exists())->toBeFalse();
});
