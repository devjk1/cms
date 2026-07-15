<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InstallSeedCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'install:seed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed Part types, Source types, and Source statuses.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->call('db:seed', [
            '--force' => true,
            '--class' => 'PartTypeSeeder',
        ]);
        $this->call('db:seed', [
            '--force' => true,
            '--class' => 'SourceTypeSeeder',
        ]);
        $this->call('db:seed', [
            '--force' => true,
            '--class' => 'SourceStatusSeeder',
        ]);
    }
}
