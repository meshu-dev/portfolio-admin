<?php

use App\Enums\UserEnum;
use App\Models\User;

it('shows the skills page to a signed in user', function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));

    visit('/cv/skills')
        ->assertSee('The technologies listed under each heading on your CV.')
        ->assertSee('Save changes')
        ->assertNoSmoke();
});

it('sends a visitor to the sign in page', function () {
    visit('/cv/skills')
        ->assertPathIs('/login')
        ->assertSee('Sign in');
});
