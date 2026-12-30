<?php

use App\Enums\UserEnum;
use App\Models\{Profile, User};

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('shows the profile', function () {
    // Act
    $page = visit('/');

    // Assert
    $page
        ->assertSee('The introduction at the top of your CV.')
        ->assertValue('location', 'Sample City, UK')
        ->assertNoSmoke();
});

it('saves a change to the profile', function () {
    // Arrange
    $page = visit('/')
        ->fill('location', 'Leeds, UK');

    // Act
    $page->press('Save changes');

    // Assert
    $page->assertSee('Profile has been updated');
    expect(Profile::where('user_id', UserEnum::ADMIN)->value('location'))->toBe('Leeds, UK');
});
