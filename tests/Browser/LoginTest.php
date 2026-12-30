<?php

it('signs in with an email and password', function () {
    // Arrange
    $page = visit('/login')
        ->fill('email', config('users.main.email'))
        ->fill('password', config('users.main.password'));

    // Act
    $page->click('button[type="submit"]');

    // Assert
    $page
        ->assertPathIs('/')
        ->assertNoSmoke();
    $this->assertAuthenticated();
});

it('stays on the sign in page when the password is wrong', function () {
    // Arrange
    $page = visit('/login')
        ->fill('email', config('users.main.email'))
        ->fill('password', 'not-the-password');

    // Act
    $page->click('button[type="submit"]');

    // Assert
    $page
        ->assertSee('An error occurred logging into the user account')
        ->assertPathIs('/login');
    $this->assertGuest();
});

it('signs in with the demo account', function () {
    // Arrange
    $page = visit('/login');

    // Act
    $page->press('Try the demo account');

    // Assert
    $page
        ->assertPathIs('/')
        ->assertNoSmoke();
    $this->assertAuthenticated();
});

it('fits a phone screen without sideways scrolling', function () {
    // Act
    $page = visit('/login')
        ->on()->mobile();

    // Assert
    $page
        ->assertSee('Sign in')
        ->assertScript('document.documentElement.scrollWidth <= window.innerWidth');
});

it('sends a visitor to the sign in page', function () {
    // Act
    $page = visit('/cv/skills');

    // Assert
    $page
        ->assertPathIs('/login')
        ->assertSee('Sign in');
});
