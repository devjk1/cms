<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InstallClean extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'install:clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Normal installation.  Drop all tables and re-run all migrations.  Seed Permissions, Admin User, Part types, Source types, and Source statuses.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->call('migrate:fresh', [
            '--seed'    => null,
            '--force'   => null,
            '--seeder'  => 'InstallCleanSeeder',
        ]);
    }
}
