<?php

namespace App\Console\Commands;

use App\Helpers\DbUtility;
use Illuminate\Console\Command;

class UpdateDatabasePrivilege extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:database-privilege {connection=etpt} {date?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update database privilege for all database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $connection = $this->argument('connection');
        $modification = new DbUtility();
        $modification->setPrivileges($connection);
        $this->info("Database priviledge updated successfully");
    }
}
