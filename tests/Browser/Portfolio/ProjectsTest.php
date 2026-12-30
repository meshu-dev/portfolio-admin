<?php

use App\Enums\UserEnum;
use App\Models\{Project, User};

beforeEach(function () {
    $this->actingAs(User::findOrFail(UserEnum::ADMIN));
});

it('lists the projects', function () {
    // Act
    $page = visit('/portfolio/projects');

    // Assert
    $page
        ->assertSee('Starter Portfolio')
        ->assertSee('Learning Lab')
        ->assertNoSmoke();
});

it('shows the form for a new project', function () {
    // Arrange
    $page = visit('/portfolio/projects');

    // Act
    $page->click('Add a project');

    // Assert
    $page
        ->assertPathIs('/portfolio/projects/new')
        ->assertSee('Repositories')
        ->assertNoSmoke();
});

it('edits a project', function () {
    // Arrange
    $project = Project::where('user_id', UserEnum::ADMIN)->where('name', 'Learning Lab')->firstOrFail();
    $page = visit("/portfolio/projects/{$project->id}")
        ->assertValue('name', 'Learning Lab')
        ->fill('description', 'Changed in the browser.');

    // Act
    $page->press('Save changes');

    // Assert
    $page->assertSee('Project has been updated');
    expect($project->refresh()->description)->toBe('Changed in the browser.');
});

it('deletes a project after asking', function () {
    // Arrange
    $page = visit('/portfolio/projects')
        ->click('[aria-label="Delete Learning Lab"]')
        ->assertSee('Delete Learning Lab?');

    // Act
    $page->press('Delete');

    // Assert
    $page->assertSee('Project has been deleted');
    expect(Project::where('user_id', UserEnum::ADMIN)->where('name', 'Learning Lab')->exists())->toBeFalse();
});
