<?php

use App\Enums\UserEnum;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('shows the skills', function () {
    // Act
    $page = visit('/cv/skills');

    // Assert
    $page
        ->assertSee('The technologies listed under each heading on your CV.')
        ->assertSee('Backend')
        ->assertSee('Frontend')
        ->assertNoSmoke();
});

it('saves the skills', function () {
    // Arrange
    $page = visit('/cv/skills');

    // Act
    $page->press('Save changes');

    // Assert
    $page->assertSee('Skills have been updated');
});
