<?php

use App\Enums\UserEnum;
use App\Models\{About, User};

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('shows the about page', function () {
    // Act
    $page = visit('/portfolio/about');

    // Assert
    $page
        ->assertSee('Your About page: a short bio, your skills and a photo.')
        ->assertNoSmoke();
});

it('saves a change to the bio', function () {
    // Arrange
    $page = visit('/portfolio/about')
        ->fill('text', 'A new bio written in the browser.');

    // Act
    $page->press('Save changes');

    // Assert
    $page->assertSee('About has been updated');
    expect(About::where('user_id', UserEnum::ADMIN)->value('text'))->toContain('A new bio written in the browser.');
});
