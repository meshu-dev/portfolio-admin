<?php

it('signs in with an email and password', function () {
    visit('/login')
        ->fill('email', config('users.main.email'))
        ->fill('password', config('users.main.password'))
        ->click('button[type="submit"]')
        ->assertPathIs('/')
        ->assertNoSmoke();

    $this->assertAuthenticated();
});

it('stays on the sign in page when the password is wrong', function () {
    visit('/login')
        ->fill('email', config('users.main.email'))
        ->fill('password', 'not-the-password')
        ->click('button[type="submit"]')
        ->assertSee('An error occurred logging into the user account')
        ->assertPathIs('/login');

    $this->assertGuest();
});

it('signs in with the demo account', function () {
    visit('/login')
        ->press('Try the demo account')
        ->assertPathIs('/')
        ->assertNoSmoke();

    $this->assertAuthenticated();
});

it('fits a phone screen without sideways scrolling', function () {
    visit('/login')
        ->on()->mobile()
        ->assertSee('Sign in')
        ->assertScript('document.documentElement.scrollWidth <= window.innerWidth');
});
