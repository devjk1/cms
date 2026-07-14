<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PermissionSeedCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permission:seed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed Permissions.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->call('db:seed', [
            '--force' => true,
            '--class' => 'PermissionSeeder',
        ]);
    }
}
