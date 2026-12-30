<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

use function Laravel\Prompts\select;

class DeployCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:deploy {tag? : The git tag to switch to, asked for when left out}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch the git tags, switch to one, build the frontend, run the migrations and refresh the app caches and Octane';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (trim($this->git('status', '--porcelain')) !== '') {
            $this->components->error('There are uncommitted changes. Commit or stash them first.');

            return self::FAILURE;
        }

        $this->components->info('Fetching tags');
        $this->git('fetch', '--tags');

        $tags = array_values(array_filter(explode("\n", $this->git('tag', '--sort=-v:refname'))));

        if ($tags === []) {
            $this->components->error('No git tags found.');

            return self::FAILURE;
        }

        $tag = $this->argument('tag');

        if (! is_string($tag)) {
            $tag = (string) select(
                label: 'Which tag do you want to switch to?',
                options: $tags,
                default: $tags[0],
                hint: 'Currently on '.$this->currentRef(),
            );
        }

        if (! in_array($tag, $tags, true)) {
            $this->components->error("Tag [{$tag}] does not exist.");

            return self::FAILURE;
        }

        $this->components->info("Switching to {$tag}");
        $this->git('checkout', $tag);

        foreach ([['ci'], ['run', 'build']] as $npmArguments) {
            $this->components->info('Running npm '.implode(' ', $npmArguments));
            $this->npm(...$npmArguments);
        }

        foreach ([['optimize:clear'], ['migrate', '--force'], ['optimize'], ['octane:reload'], ['queue:restart']] as $artisanArguments) {
            $this->components->info('Running '.implode(' ', $artisanArguments));
            $this->artisan(...$artisanArguments);
        }

        $this->components->info("Now on {$tag}");

        return self::SUCCESS;
    }

    private function currentRef(): string
    {
        $tag = trim(Process::path(base_path())->run(['git', 'describe', '--tags', '--exact-match', 'HEAD'])->output());

        return $tag !== '' ? $tag : trim($this->git('rev-parse', '--abbrev-ref', 'HEAD'));
    }

    private function git(string ...$arguments): string
    {
        return Process::path(base_path())->run(['git', ...$arguments])->throw()->output();
    }

    private function npm(string ...$arguments): void
    {
        Process::path(base_path())
            ->forever()
            ->run(['npm', ...$arguments], fn (string $type, string $output) => $this->output->write($output))
            ->throw();
    }

    private function artisan(string ...$arguments): void
    {
        Process::path(base_path())
            ->forever()
            ->run([PHP_BINARY, 'artisan', ...$arguments, '--no-interaction'], fn (string $type, string $output) => $this->output->write($output))
            ->throw();
    }
}
