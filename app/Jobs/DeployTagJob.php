<?php

namespace App\Jobs;

use App\Actions\Deploy\DeployTagAction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DeployTagJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /** A deploy installs and builds the frontend, which takes longer than the worker's default limit */
    public int $timeout = 900;

    /** A half finished deploy is looked at by a person rather than run again */
    public int $tries = 1;

    public function __construct(
        public string $tag
    ) {
    }

    public function handle(DeployTagAction $deployTagAction): void
    {
        $deployTagAction->execute($this->tag);
    }
}
