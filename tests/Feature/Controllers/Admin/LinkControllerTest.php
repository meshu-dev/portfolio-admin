<?php

use App\Enums\{FlashTypeEnum, UserEnum};
use App\Models\{Site, Type, User};
use Illuminate\Http\UploadedFile;
use Inertia\Testing\AssertableInertia as Assert;

describe('LinkController tests', function () {
    beforeEach(function () {
        $this->actingAs(User::find(UserEnum::ADMIN));
    });

    it('loads links list page', function () {
        // Arrange
        $links = Site::where('user_id', UserEnum::ADMIN)->get();

        // Act
        $response = $this->get(route('links.list'));

        // Assert
        $response->assertInertia(
            fn (Assert $page) => $page->component('Link/Links')
                                      ->where('links', $links)
        );
    });

    it('loads view link page', function () {
        // Arrange
        $link = Site::where('user_id', UserEnum::ADMIN)->firstOrFail();

        // Act
        $response = $this->get(route('links.view', ['id' => $link->id]));

        // Assert
        $response->assertInertia(
            fn (Assert $page) => $page->component('Link/Link')
                                      ->where('link.data.id', $link->id)
                                      ->where('link.data.name', $link->name)
                                      ->where('link.data.url', $link->url)
                                      ->where('link.data.types.0.id', $link->types->first()->id)
                                      ->where('link.data.types.0.name', $link->types->first()->name)
        );
    });

    it('loads new link page', function () {
        // Act
        $response = $this->get(route('links.new'));

        // Assert
        $response->assertInertia(
            fn (Assert $page) => $page->component('Link/Link')
        );
    });

    it('adds new link', function () {
        // Arrange
        $type = Type::where('name', 'CV')->firstOrFail();

        $params = [
            'name'  => 'Laravel',
            'url'   => 'https://laravel.com',
            'icons' => ['laravel-icon'],
            'types' => [$type->id],
            'image' => UploadedFile::fake(),
        ];

        // Act
        $response = $this->post(route('links.add', $params));

        // Assert
        $response->assertRedirect(route('links.list'))
                ->assertInertiaFlash('message', 'Link has been added')
                ->assertInertiaFlash('type', FlashTypeEnum::SUCCESS);
    });

    it('edits existing link', function () {
        // Arrange
        $link = Site::where('user_id', UserEnum::ADMIN)->firstOrFail();
        $type = Type::where('name', 'CV')->firstOrFail();

        $params = [
            'id'    => $link->id,
            'name'  => 'Laravel',
            'url'   => 'https://laravel.com',
            'icons' => ['laravel-icon'],
            'types' => [$type->id],
            'image' => UploadedFile::fake(),
        ];

        // Act
        $response = $this->put(route('links.edit', $params));

        // Assert
        $response->assertRedirect(route('links.list'))
                ->assertInertiaFlash('message', 'Link has been updated')
                ->assertInertiaFlash('type', FlashTypeEnum::SUCCESS);
    });

    it('deletes an existing link', function () {
        // Arrange
        $params = ['id' => Site::where('user_id', UserEnum::ADMIN)->where('name', 'Website')->firstOrFail()->id];

        // Act
        $response = $this->delete(route('links.delete', $params));

        // Assert
        $response->assertRedirect(route('links.list'))
                ->assertInertiaFlash('message', 'Link has been deleted')
                ->assertInertiaFlash('type', FlashTypeEnum::SUCCESS);
    });
});
