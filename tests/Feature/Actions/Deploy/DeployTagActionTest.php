<?php

use App\Actions\Deploy\DeployTagAction;
use Illuminate\Process\Exceptions\ProcessFailedException;
use Illuminate\Support\Facades\Process;

describe('DeployTagAction tests', function () {
    it('runs app:deploy for the tag', function () {
        // Arrange
        Process::fake();

        // Act
        resolve(DeployTagAction::class)->execute('v4.3.0');

        // Assert
        Process::assertRan(fn ($process) => $process->command === [PHP_BINARY, 'artisan', 'app:deploy', 'v4.3.0', '--no-interaction']);
    });

    it('fails when the deploy fails', function () {
        // Arrange
        Process::fake(['*' => Process::result(exitCode: 1)]);

        // Act
        $deploy = fn () => resolve(DeployTagAction::class)->execute('v4.3.0');

        // Assert
        expect($deploy)->toThrow(ProcessFailedException::class);
    });
});
