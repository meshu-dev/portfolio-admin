<?php

use App\Enums\UserEnum;
use App\Models\{User, WorkExperience};

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('lists the roles', function () {
    // Act
    $page = visit('/cv/work-experiences');

    // Assert
    $page
        ->assertSee('Senior Software Engineer')
        ->assertSee('Junior Web Developer')
        ->assertNoSmoke();
});

it('adds a role', function () {
    // Arrange
    $page = visit('/cv/work-experiences')
        ->click('Add a role')
        ->assertPathIs('/cv/work-experiences/new')
        ->fill('title', 'Platform Engineer')
        ->fill('company', 'Browser Test Ltd')
        ->fill('location', 'Leeds')
        ->fill('description', 'Looked after the build pipeline.')
        ->press('Add a responsibility')
        ->fill('[aria-label="Responsibility 1"]', 'Kept the builds fast.');

    // Act
    $page->press('Save changes');

    // Assert
    $page
        ->assertSee('Work experience has been added')
        ->assertPathIs('/cv/work-experiences');
    expect(WorkExperience::where('user_id', UserEnum::ADMIN)->where('company', 'Browser Test Ltd')->exists())->toBeTrue();
});

it('edits a role', function () {
    // Arrange
    $role = WorkExperience::where('user_id', UserEnum::ADMIN)->where('company', 'Acme Solutions')->firstOrFail();
    $page = visit("/cv/work-experiences/{$role->id}")
        ->assertValue('title', 'Software Developer')
        ->assertNoSmoke()
        ->fill('title', 'Lead Developer');

    // Act
    $page->press('Save changes');

    // Assert
    $page->assertSee('Work experience has been updated');
    expect($role->refresh()->title)->toBe('Lead Developer');
});

it('deletes a role after asking', function () {
    // Arrange
    $page = visit('/cv/work-experiences')
        ->click('[aria-label="Delete Junior Web Developer"]')
        ->assertSee('Delete Junior Web Developer?');

    // Act
    $page->press('Delete');

    // Assert
    $page->assertSee('Work experience has been deleted');
    expect(WorkExperience::where('user_id', UserEnum::ADMIN)->where('title', 'Junior Web Developer')->exists())->toBeFalse();
});
