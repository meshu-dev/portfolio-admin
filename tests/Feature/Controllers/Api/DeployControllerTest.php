<?php

use App\Jobs\DeployTagJob;
use Illuminate\Support\Facades\Queue;

describe('Api\DeployController tests', function () {
    beforeEach(function () {
        config(['deploy.webhook_secret' => 'webhook-secret']);
        Queue::fake();
    });

    it('queues the deploy of a tag', function () {
        // Act
        $response = $this->withToken('webhook-secret')->postJson(route('deploy'), ['tag' => 'v4.3.0']);

        // Assert
        $response->assertAccepted()->assertJson(['success' => true]);
        Queue::assertPushed(fn (DeployTagJob $job) => $job->tag === 'v4.3.0');
    });

    it('refuses a wrong or missing secret', function (?string $token) {
        // Arrange
        if ($token) {
            $this->withToken($token);
        }

        // Act
        $response = $this->postJson(route('deploy'), ['tag' => 'v4.3.0']);

        // Assert
        $response->assertForbidden();
        Queue::assertNothingPushed();
    })->with(['wrong secret' => 'not-the-secret', 'no secret' => null]);

    it('refuses every request when no secret is configured', function () {
        // Arrange
        config(['deploy.webhook_secret' => null]);

        // Act
        $response = $this->postJson(route('deploy'), ['tag' => 'v4.3.0']);

        // Assert
        $response->assertForbidden();
        Queue::assertNothingPushed();
    });

    it('refuses anything that is not a version tag', function (string $tag) {
        // Act
        $response = $this->withToken('webhook-secret')->postJson(route('deploy'), ['tag' => $tag]);

        // Assert
        $response->assertJsonValidationErrorFor('tag');
        Queue::assertNothingPushed();
    })->with(['', 'main', 'v4.3', '--force', 'v4.3.0; rm -rf .']);
});
