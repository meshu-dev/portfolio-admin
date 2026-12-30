<?php

use App\Enums\UserEnum;
use App\Models\{Intro, User};

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('shows the intro', function () {
    // Act
    $page = visit('/portfolio/intro');

    // Assert
    $page
        ->assertValue('line1', "Hello, I'm John")
        ->assertNoSmoke();
});

it('saves a change to the intro', function () {
    // Arrange
    $page = visit('/portfolio/intro')
        ->fill('line1', "Hello, I'm Jane");

    // Act
    $page->press('Save changes');

    // Assert
    $page->assertSee('Intro has been updated');
    expect(Intro::where('user_id', UserEnum::ADMIN)->value('line1'))->toBe("Hello, I'm Jane");
});
