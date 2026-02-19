<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InstallImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'install:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Preparation before importing your site with csv.  Drop all tables and re-run all migrations.  Seed only Permissions and Admin User.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->call('migrate:fresh', [
            '--seed'    => null,
            '--force'   => null,
            '--seeder'  => 'InstallImportSeeder',
        ]);
    }
}
