<?php
namespace Deployer;

use Dotenv\Dotenv;
require 'recipe/laravel.php';
require 'recipe/provision/databases.php';
require 'recipe/provision/php.php';
require 'recipe/provision/user.php';
require 'recipe/provision/website.php';
require 'contrib/npm.php';

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();
// Config
set('repository', 'git@bitbucket.org:jkdev11/cms.git');
add('shared_files', []);
add('shared_dirs', []);
add('writable_dirs', []);

// Hosts
host($_ENV['APP_URL'])
    ->set('domain', $_ENV['APP_URL'])
    ->set('deploy_path', $_ENV['REMOTE_DEPLOY_PATH'])
    ->set('remote_user', $_ENV['REMOTE_USERNAME'])
    ->set('sudo_password', $_ENV['REMOTE_PASSWORD'])
    ->set('db_type', $_ENV['DB_CONNECTION'])
    ->set('db_name', $_ENV['DB_DATABASE'])
    ->set('db_user', $_ENV['DB_USERNAME'])
    ->set('db_password', $_ENV['DB_PASSWORD'])
    ->set('php_version', $_ENV['PHP_VERSION'])
    ->set('node_version', $_ENV['NODE_VERSION'])
    ->set('public_path', 'public');

// Tasks
desc('Node version 24');
task('cms:provision:update_node', function () {
    run("curl -fsSL https://deb.nodesource.com/setup_24.x | sudo -E bash -");
});
desc('Add swap space for low RAM VPS');
task('cms:add_swapfile', function () {
    set('remote_user', get('provision_user'));

    run('fallocate -l 1G /swapfile', env: ['DEBIAN_FRONTEND' => 'noninteractive']);
    run('chmod 600 /swapfile', env: ['DEBIAN_FRONTEND' => 'noninteractive']);
    run('mkswap /swapfile', env: ['DEBIAN_FRONTEND' => 'noninteractive']);
    run('swapon /swapfile', env: ['DEBIAN_FRONTEND' => 'noninteractive']);

    run('cp /etc/fstab /etc/fstab.bak', env: ['DEBIAN_FRONTEND' => 'noninteractive']);
    run("echo '/swapfile none swap sw 0 0' | tee -a /etc/fstab", env: ['DEBIAN_FRONTEND' => 'noninteractive']);

    run('echo vm.swappiness=10 | tee -a /etc/sysctl.conf', env: ['DEBIAN_FRONTEND' => 'noninteractive']);
    run('echo vm.vfs_cache_pressure=50 | tee -a /etc/sysctl.conf', env: ['DEBIAN_FRONTEND' => 'noninteractive']);
});
task('cms:permission_seed', artisan('permission:seed'));
task('cms:install_seed', artisan('install:seed'));

desc('Installation and seeding.  Run once instead of vendor/bin/dep deploy.');
task('installcms', [
    'deploy',
    'artisan:key:generate',
    'cms:permission_seed',
    'cms:install_seed',
]);
task('ask:installcms', function () {
    if (!askConfirmation("Are you sure you want to run 'installcms'?  This command should only be run once.")) {
        throw error("Aborting 'installcms'");
    }
});
desc('Importing site from csv and seeding.  Run once instead of vendor/bin/dep deploy.');
task('importcms', [
    'deploy',
    'artisan:key:generate',
    'cms:permission_seed',
]);
task('ask:importcms', function () {
    if (!askConfirmation("Are you sure you want to run 'importcms'?  This command should only be run once.")) {
        throw error("Aborting 'importcms'");
    }
});
task('ask:provision', function () {
    if (!askConfirmation("Are you sure you want to run 'provision'?  This command should only be run once.")) {
        throw error("Aborting 'provision'");
    }
});

before('provision', 'ask:provision');
before('provision:update', 'cms:provision:update_node');
after('provision', 'cms:add_swapfile');

after('deploy', 'npm:install');
after('npm:install', 'npm:build');

before('installcms', 'ask:installcms');
before('importcms', 'ask:importcms');
after('deploy:failed', 'deploy:unlock');
