<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanUsersTable extends Command
{
    protected $signature = 'db:clean-users';
    protected $description = 'Clean up the users table';

    public function handle()
    {
        DB::table('users')->truncate(); // Removes all records but keeps the table structure
        $this->info('Users table cleaned successfully!');
    }
}
