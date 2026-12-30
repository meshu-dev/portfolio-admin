<?php

use App\Enums\UserEnum;
use App\Models\{Technology, User};

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('lists the technologies', function () {
    // Act
    $page = visit('/technologies');

    // Assert
    $page
        ->assertSee('Terraform')
        ->assertNoSmoke();
});

it('adds a technology', function () {
    // Arrange
    $page = visit('/technologies')
        ->press('Add a technology')
        ->fill('name', 'Elixir');

    // Act
    $page->press('Add technology');

    // Assert
    $page
        ->assertSee('Technology has been added')
        ->assertSee('Elixir');
    expect(Technology::where('user_id', UserEnum::ADMIN)->where('name', 'Elixir')->exists())->toBeTrue();
});

it('deletes a technology after asking', function () {
    // Arrange
    $page = visit('/technologies')
        ->click('[aria-label="Delete Terraform"]')
        ->assertSee('Delete Terraform?');

    // Act
    $page->press('Delete');

    // Assert
    $page->assertSee('Technology has been deleted');
    expect(Technology::where('user_id', UserEnum::ADMIN)->where('name', 'Terraform')->exists())->toBeFalse();
});
