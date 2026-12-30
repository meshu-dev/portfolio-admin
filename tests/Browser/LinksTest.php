<?php

use App\Enums\UserEnum;
use App\Models\{Link, User};

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('lists the links', function () {
    // Act
    $page = visit('/links');

    // Assert
    $page
        ->assertSee('GitHub')
        ->assertSee('LinkedIn')
        ->assertNoSmoke();
});

it('shows the form for a new link', function () {
    // Arrange
    $page = visit('/links');

    // Act
    $page->click('Add a link');

    // Assert
    $page
        ->assertPathIs('/links/new')
        ->assertSee('Profile URL')
        ->assertNoSmoke();
});

it('edits a link', function () {
    // Arrange
    $link = Link::where('user_id', UserEnum::ADMIN)->where('name', 'GitHub')->firstOrFail();
    $page = visit("/links/{$link->id}")
        ->assertValue('name', 'GitHub')
        ->fill('url', 'https://github.com/browser-test');

    // Act
    $page->press('Save changes');

    // Assert
    $page->assertSee('Link has been updated');
    expect($link->refresh()->url)->toBe('https://github.com/browser-test');
});

it('deletes a link after asking', function () {
    // Arrange
    $page = visit('/links')
        ->click('[aria-label="Delete Website"]')
        ->assertSee('Delete Website?');

    // Act
    $page->press('Delete');

    // Assert
    $page->assertSee('Link has been deleted');
    expect(Link::where('user_id', UserEnum::ADMIN)->where('name', 'Website')->exists())->toBeFalse();
});
