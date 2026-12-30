<?php

use App\Enums\UserEnum;
use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('offers to create a PDF when there is none', function () {
    // Act
    $page = visit('/cv/pdf');

    // Assert
    $page
        ->assertSee("There's no PDF of your CV yet.")
        ->assertSee('Create PDF')
        ->assertNoSmoke();
});
