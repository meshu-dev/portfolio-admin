<?php

use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Process;

describe('DeployCommand tests', function () {
    beforeEach(function () {
        Process::fake([
            '*status*' => Process::result(''),
            '*fetch*' => Process::result(''),
            '*--sort*' => Process::result("v4.0.1\nv4.0.0\nv3.0.0\n"),
            '*describe*' => Process::result('v4.0.0'),
            '*' => Process::result(''),
        ]);
    });

    it('fetches tags, switches to the chosen tag and refreshes the app', function () {
        $this->artisan('app:deploy')
            ->expectsQuestion('Which tag do you want to switch to?', 'v4.0.0')
            ->assertSuccessful();

        Process::assertRan(['git', 'fetch', '--tags']);
        Process::assertRan(['git', 'checkout', 'v4.0.0']);
        Process::assertRan(['npm', 'ci']);
        Process::assertRan(['npm', 'run', 'build']);

        Process::assertRan(fn (PendingProcess $process) => in_array('migrate', $process->command, true) && in_array('--force', $process->command, true));

        foreach (['optimize:clear', 'optimize', 'octane:reload', 'queue:restart'] as $command) {
            Process::assertRan(fn (PendingProcess $process) => in_array($command, $process->command, true));
        }
    });

    it('accepts the tag as an argument without asking', function () {
        $this->artisan('app:deploy', ['tag' => 'v3.0.0'])->assertSuccessful();

        Process::assertRan(['git', 'checkout', 'v3.0.0']);
    });

    it('does not switch to a tag that does not exist', function () {
        $this->artisan('app:deploy', ['tag' => 'v9.9.9'])->assertFailed();

        Process::assertDidntRun(['git', 'checkout', 'v9.9.9']);
        Process::assertDidntRun(['npm', 'ci']);
        Process::assertDidntRun(fn (PendingProcess $process) => in_array('migrate', $process->command, true));
    });

    it('stops when there are uncommitted changes', function () {
        Process::fake(['*status*' => Process::result(" M composer.json\n")]);

        $this->artisan('app:deploy', ['tag' => 'v4.0.0'])->assertFailed();

        Process::assertDidntRun(['git', 'fetch', '--tags']);
    });
});
