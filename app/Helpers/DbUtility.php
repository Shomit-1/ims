<?php

namespace App\Helpers;

use App\Models\DbTrack;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class DbUtility
{
    protected string $connection = 'etpt';

    protected string $sourceDb;

    protected string $destinationDb;

    protected string $month;

    protected string $year;

    /**
     * DbUtility constructor.
     */
    public function __construct(string $sourceDb = '', string $destinationDb = '')
    {
        $this->sourceDb = $sourceDb;
        $this->destinationDb = $destinationDb;
    }

    /**
     * Set the connection to the database.
     */
    public function setConnection(string $connection = ''): void
    {
        if ($connection != '') {
            $this->connection = $connection;
        }
    }

    /**
     * Set the destination database to the current month.
     */
    public function setDatabase(string $date = ''): void
    {
        if ($date != '') {
            $current_month = Carbon::parse($date);
        } else {
            $current_month = Carbon::now();
        }
        $this->month = $current_month->format('n');
        $this->year = $current_month->year;
        $databaseName = env('DB_MONTHLY_PREFIX', 'etpt')."_{$current_month->format('n')}_{$current_month->year}";
        $this->destinationDb = $databaseName;
    }

    /**
     * Set the source database to the previous month.
     */
    public function setSourceDatabase(): void
    {
        $previous_month = Carbon::now()->clone()->subMonth();
        $databaseName = env('DB_MONTHLY_PREFIX', 'etpt')."_{$previous_month->format('n')}_{$previous_month->year}";
        $this->sourceDb = $databaseName;
    }

    /**
     * Create a new database and clone all tables from the source database.
     *
     * @throws \Exception
     */
    public function createDatabase(): bool
    {
        if ($this->destinationDb == '') {
            $this->setDatabase();
        }

        $destinationDb = $this->destinationDb;
        $sourceDb = $this->sourceDb;

        try {
            $dbTrack = $this->checkDbTrack($destinationDb);
            if ($dbTrack->status == 'P' || $dbTrack->status == 'R') {
                if ($sourceDb != '' && $this->checkDbExists($sourceDb)) {
                    $tables = $this->getTables($sourceDb);
                    if (empty($tables)) {
                        throw new \Exception("No tables found in the source database '$sourceDb'.");
                    } else {
                        foreach ($tables as $table) {
                            $this->cloneTable($sourceDb, $destinationDb, $table);
                        }
                    }
                } else {
                    if ($this->checkDbExists($destinationDb)) {
                        $response = $this->createNewSchema($destinationDb);
                        if ($response) {
                            $this->setPrivileges();
                            $dbTrack->status = 'S';
                            $dbTrack->save();

                            return true;
                        }
                    } else {
                        $createDbStatus = $this->createMonthlyDatabase($destinationDb);
                        if ($createDbStatus) {
                            $response = $this->createNewSchema($destinationDb);
                            if ($response) {
                                $this->setPrivileges();
                                $dbTrack->status = 'S';
                                $dbTrack->save();

                                return true;
                            }
                        } else {
                            throw new \Exception("Failed to create destination database '$destinationDb'.");
                        }
                    }
                }
            } else {
                return true;
            }
        } catch (\Exception $e) {
            Log::error('SCHEMA CREATE EXCEPTION :: '.$e->getMessage().'\n'.$e->getTraceAsString());
            throw new \Exception('Error: '.$e->getMessage());
        }
    }

    /**
     * Check if the database is already tracked in the database.
     *
     * @param  string  $database
     * @return DbTrack
     */
    private function checkDbTrack($database)
    {
        if (! DbTrack::where('db_name', $database)->exists()) {
            return DbTrack::create([
                'db_name' => $database,
                'db_username' => env('DB_USERNAME'),
                'db_password' => env('DB_PASSWORD'),
                'db_month' => $this->month,
                'db_year' => $this->year,
                'status' => 'P',
            ]);
        } else {
            return DbTrack::where('db_name', $database)->first();
        }
    }

    /**
     * Check if the database exists in the PostgreSQL server.
     */
    public function checkDbExists(string $database = ''): bool
    {
        if ($database == '') {
            $database = $this->destinationDb;
        }
        if (App::environment('local')) {
            $databaseExists = DB::select('SELECT datname FROM pg_database WHERE datname = ?', [$database]);
        } else {
            $databaseExists = DB::select('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?', [$database]);
        }

        return ! empty($databaseExists);
    }

    /**
     * Create a new database in the PostgreSQL server.
     *
     * @param  string  $database
     */
    private function createMonthlyDatabase($database): bool
    {
        try {
            if (App::environment('local')) {
                DB::statement("CREATE DATABASE $database WITH OWNER = ".env('DB_USERNAME'));

                return true;
            } else {
                $cPanelUser = env('CPANEL_USER');
                $cPanelPassword = env('CPANEL_PASSWORD');
                $cPanelUrl = env('CPANEL_HOST');
                $cPanelPort = env('CPANEL_PORT');

                $url = 'https://'.$cPanelUrl.':'.$cPanelPort.'/execute/Postgresql/create_database';
                $response = Http::withBasicAuth($cPanelUser, $cPanelPassword)
                    ->withOptions([
                        'verify' => true, // Disable SSL verification if necessary
                    ])
                    ->get($url, ['name' => $database]);
                if ($response->successful()) {
                    $this->attachDatabaseUser($database);

                    return true;
                } else {
                    Log::error('CPANEL DB CREATE EXCEPTION :: '.$response->status().'\n'.$response->body());

                    return false;
                }
            }
        } catch (\Exception $e) {
            Log::error('MAIN DATABASE CREATE EXCEPTION :: '.$e->getMessage().'\n'.$e->getTraceAsString());

            return false;
        }
    }

    /**
     * Create a new schema in the destination database.
     *
     * @param  string  $database
     *
     * @throws \Exception
     */
    private function createNewSchema($database): bool
    {
        try {
            Config::set('database.connections.etpt.database', $database);
            DB::purge($this->connection);

            Schema::connection($this->connection)->create('devicelogs', function (Blueprint $table) {
                $table->id('devicelogid');
                $table->timestamp('downloaddate')->nullable();
                $table->integer('deviceid');
                $table->string('emp_code');
                $table->string('oldcode')->nullable();
                $table->timestamp('logdate');
                $table->string('direction')->nullable();
                $table->string('attdirection')->nullable();

                $table->string('c1')->nullable();
                $table->string('c2')->nullable();
                $table->string('c3')->nullable();
                $table->string('c4')->nullable();
                $table->string('c5')->nullable();
                $table->string('c6')->nullable();
                $table->string('c7')->nullable();

                $table->string('workcode')->nullable();

                $table->bigInteger('company_id');
                $table->bigInteger('branch_id');
                $table->bigInteger('department_id')->nullable();
                $table->bigInteger('designation_id')->nullable();
                $table->bigInteger('grade_id')->nullable();
                $table->bigInteger('division_id')->nullable();

                $table->string('devicefname')->nullable();
                $table->string('device_type')->nullable();
                $table->string('punch_type')->nullable();
                $table->timestamps();

                // Core employee and time filters
                $table->index('emp_code', 'idx_devicelogs_emp_code');
                $table->index('logdate', 'idx_devicelogs_logdate');
                $table->index(['emp_code', 'logdate'], 'idx_devicelogs_empcode_logdate'); // most common combo

                // Device and org lookups
                $table->index('deviceid', 'idx_devicelogs_deviceid');
                $table->index(['deviceid', 'logdate'], 'idx_devicelogs_deviceid_logdate');
                $table->index('company_id', 'idx_devicelogs_company_id');
                $table->index('branch_id', 'idx_devicelogs_branch_id');
                $table->index(['company_id', 'branch_id'], 'idx_devicelogs_company_branch');

                // Department / grade-based reports
                $table->index(['branch_id', 'department_id'], 'idx_devicelogs_branch_dept');

                // Punch characteristics
                $table->index('direction', 'idx_devicelogs_direction');
                $table->index('punch_type', 'idx_devicelogs_punch_type');
                $table->index('device_type', 'idx_devicelogs_device_type');

                // Optional multi-filter combos
                $table->index(['emp_code', 'deviceid', 'logdate'], 'idx_devicelogs_emp_device_date');
                $table->index(['deviceid', 'punch_type'], 'idx_devicelogs_device_punchtype');
            });

            Schema::connection($this->connection)->create('employee_attendances', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('employee_id');
                $table->string('emp_code');
                $table->string('oldcode')->nullable();
                $table->bigInteger('company_id');
                $table->bigInteger('branch_id');
                $table->bigInteger('department_id')->nullable();
                $table->bigInteger('designation_id')->nullable();
                $table->bigInteger('grade_id')->nullable();
                $table->bigInteger('division_id')->nullable();

                $table->bigInteger('time_roster_id')->nullable();
                $table->bigInteger('holiday_group_id')->nullable();
                $table->date('shift_date')->nullable();
                $table->date('shift_end_date')->nullable();
                $table->bigInteger('shift_id')->nullable();

                $table->time('shift_in_time')->nullable();
                $table->time('shift_out_time')->nullable();
                $table->string('shift_duration')->nullable();

                $table->time('actual_in_time')->nullable();
                $table->time('actual_out_time')->nullable();

                $table->string('duration')->nullable();
                $table->string('ot_duration')->nullable();
                $table->string('early_ot_duration')->nullable();
                $table->string('late_ot_duration')->nullable();
                $table->string('daytype')->nullable();

                $table->bigInteger('in_device_id')->nullable();
                $table->string('in_device_name')->nullable();
                $table->bigInteger('out_device_id')->nullable();
                $table->string('out_device_name')->nullable();

                $table->enum('comp_off', ['Y', 'N'])->default('N');
                $table->enum('ot', ['Y', 'N'])->default('N');
                $table->enum('week_off', ['Y', 'N'])->default('N');
                $table->enum('holiday', ['Y', 'N'])->default('N');
                $table->enum('leave', ['Y', 'N'])->default('N');

                $table->string('auditor_in_time')->nullable();
                $table->string('auditor_out_time')->nullable();
                $table->string('auditor_duration')->nullable();
                $table->string('auditor_ot_duration')->nullable();
                $table->string('auditor_early_ot_duration')->nullable();
                $table->string('auditor_late_ot_duration')->nullable();
                $table->string('auditor_daytype')->nullable();

                $table->enum('is_visable', ['Y', 'N'])->default('N');

                $table->string('shortfall', 255)->nullable();
                $table->string('in_shortfall', 255)->nullable();
                $table->string('out_shortfall', 255)->nullable();

                $table->timestamps();

                // Primary employee lookup
                $table->index('emp_code', 'idx_employee_attendances_emp_code');
                $table->index('employee_id', 'idx_employee_attendances_employee_id');

                // Core date filters
                $table->index('shift_date', 'idx_employee_attendances_shift_date');
                $table->index(['emp_code', 'shift_date'], 'idx_employee_attendances_empcode_shiftdate'); // Most common combo
                $table->index(['employee_id', 'shift_date'], 'idx_employee_attendances_empid_shiftdate');

                // Org-based filters
                $table->index('company_id', 'idx_employee_attendances_company_id');
                $table->index('branch_id', 'idx_employee_attendances_branch_id');
                $table->index(['company_id', 'branch_id'], 'idx_employee_attendances_company_branch');
                $table->index(['branch_id', 'department_id'], 'idx_employee_attendances_branch_dept');

                // Attendance category lookups
                $table->index('daytype', 'idx_employee_attendances_daytype');
                $table->index('is_visable', 'idx_employee_attendances_is_visable');
                $table->index(['emp_code', 'is_visable'], 'idx_employee_attendances_empcode_visible');

                // OT / CompOff / Leave quick checks
                $table->index(['emp_code', 'ot'], 'idx_employee_attendances_empcode_ot');
                $table->index(['emp_code', 'comp_off'], 'idx_employee_attendances_empcode_compoff');
                $table->index(['emp_code', 'week_off'], 'idx_employee_attendances_empcode_weekoff');
                $table->index(['emp_code', 'holiday'], 'idx_employee_attendances_empcode_holiday');
                $table->index(['emp_code', 'leave'], 'idx_employee_attendances_empcode_leave');

                // Optional - for recalculation & API sync
                $table->index(['company_id', 'shift_date'], 'idx_employee_attendances_company_shiftdate'); // for monthly/branch reports
            });

            if (! Schema::connection($this->connection)->hasTable('devicecommands')) {
                Schema::connection($this->connection)->create('devicecommands', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('company_id')->nullable();
                    $table->unsignedBigInteger('branch_id')->nullable();
                    $table->unsignedBigInteger('department_id')->nullable();
                    $table->unsignedBigInteger('designation_id')->nullable();
                    $table->unsignedBigInteger('division_id')->nullable();
                    $table->unsignedBigInteger('grade_id')->nullable();
                    $table->string('title')->nullable();
                    $table->text('devicecommand')->nullable();
                    $table->integer('deviceid');
                    $table->string('serialnumber');
                    $table->string('emp_code')->nullable();
                    $table->string('status')->nullable();
                    $table->string('type')->nullable();
                    $table->timestamp('creationdate')->nullable();
                    $table->timestamp('executiondate')->nullable();
                    $table->bigInteger('devicecommandid');
                    // Ensure creationdate and devicecommandid combination is unique for upsert conflict resolution
                    $table->unique(['creationdate', 'devicecommandid'], 'devicecommands_unique_idx');

                    // Device-level command lookup
                    $table->index('deviceid', 'idx_dc_deviceid');
                    $table->index(['deviceid', 'status'], 'idx_dc_deviceid_status');   // Most used combo
                    $table->index(['deviceid', 'type'], 'idx_dc_deviceid_type');

                    // Serial number lookups
                    $table->index('serialnumber', 'idx_dc_serialnumber');

                    // Employee-specific commands
                    $table->index('emp_code', 'idx_dc_emp_code');

                    // Org-based filtering (company/branch/department)
                    $table->index('company_id', 'idx_dc_company_id');
                    $table->index('branch_id', 'idx_dc_branch_id');
                    $table->index(['company_id', 'branch_id'], 'idx_dc_company_branch');

                    // Execution pipeline tracking
                    $table->index('status', 'idx_dc_status');
                    $table->index('type', 'idx_dc_type');
                    $table->index('creationdate', 'idx_dc_creationdate');
                    $table->index('executiondate', 'idx_dc_executiondate');
                });
            }

            Schema::connection($this->connection)->create('employee_wise_salaries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('monthly_salary_id');
                $table->bigInteger('salary_slip_no')->nullable();
                $table->string('emp_code');
                $table->unsignedBigInteger('company_id')->nullable();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->unsignedBigInteger('department_id')->nullable();
                $table->unsignedBigInteger('designation_id')->nullable();
                $table->unsignedBigInteger('division_id')->nullable();
                $table->unsignedBigInteger('grade_id')->nullable();
                $table->date('salary_from_date');
                $table->date('salary_to_date');
                $table->string('salary_month');
                $table->string('salary_year');
                $table->string('total_monthdays')->nullable();
                $table->double('actual_gross')->nullable();
                $table->double('actual_earning')->nullable();
                $table->double('actual_employer_contribution')->nullable();
                $table->double('actual_deduction')->nullable();
                $table->double('total_gross')->nullable();
                $table->double('total_earning')->nullable();
                $table->double('total_employer_contribution')->nullable();
                $table->double('total_deduction')->nullable();
                $table->string('total_earning_days')->nullable()->comment('Total Pay Days');
                $table->string('total_shortfall_days')->nullable()->comment('Total Shortfall In Days');
                $table->string('total_shortfall_minutes')->nullable()->comment('Total Shortfall In Minutes');
                $table->string('total_deduction_days')->nullable();
                $table->string('total_ot_duration')->nullable();
                $table->string('fd')->nullable()->comment('Earning Days Count');
                $table->string('li')->nullable()->comment('Earning Days Count');
                $table->string('eg')->nullable()->comment('Earning Days Count');
                $table->string('li_eg')->nullable()->comment('Earning Days Count');
                $table->string('hd')->nullable()->comment('Earning Days Count');
                $table->string('wo')->nullable()->comment('Earning Days Count');
                $table->string('wo_hd')->nullable()->comment('Earning Days Count');
                $table->string('wop')->nullable()->comment('Earning Days Count');
                $table->string('ho')->nullable()->comment('Earning Days Count');
                $table->string('ho_hd')->nullable()->comment('Earning Days Count');
                $table->string('hop')->nullable()->comment('Earning Days Count');
                $table->string('leave')->nullable()->comment('Earning Days Count');
                $table->string('nop')->nullable()->comment('Deduction Days Count');
                $table->string('abs')->nullable()->comment('Deduction Days Count');
                $table->json('original_salary_heads')->nullable();
                $table->string('extra_ot_days')->nullable()->comment('Total Extra OT Days');
                $table->timestamps();
            });
            Schema::connection($this->connection)->create('employee_wise_salary_heads', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_wise_salary_id');
                $table->unsignedBigInteger('monthly_salary_id');
                $table->unsignedBigInteger('salary_head_id')->nullable();
                $table->string('salary_head')->nullable();
                $table->string('salary_head_type')->nullable();
                $table->double('salary_head_amount')->nullable();
                $table->timestamps();
            });
            Schema::connection($this->connection)->create('employee_wise_other_heads', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('monthly_salary_id');
                $table->unsignedBigInteger('employee_wise_salary_id');
                $table->string('salary_head')->nullable();
                $table->string('salary_head_type')->nullable();
                $table->double('salary_head_amount')->nullable();
                $table->timestamps();
            });

            Schema::connection($this->connection)->create('employee_costings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id');
                $table->unsignedBigInteger('company_id')->nullable();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->unsignedBigInteger('department_id')->nullable();
                $table->unsignedBigInteger('designation_id')->nullable();
                $table->unsignedBigInteger('division_id')->nullable();
                $table->unsignedBigInteger('grade_id')->nullable();
                $table->date('date');
                $table->string('man_days')->nullable();
                $table->string('working_duration');
                $table->string('ot_duration')->nullable();
                $table->decimal('actual_cost', 10, 2);
                $table->decimal('ot_cost', 10, 2)->nullable();
                $table->string('description')->nullable();
                $table->timestamps();
            });

            return true;
        } catch (\Exception $e) {
            Log::error('DATABASE CREATE EXCEPTION :: '.$e->getMessage().'\n'.$e->getTraceAsString());
            throw new \Exception('Error: '.$e->getMessage());
        }
    }

    /**
     * Get all tables from the source database.
     *
     * @param  string  $database
     * @return array
     */
    private function getTables($database)
    {
        // Fetch all tables from the source database
        Config::set('database.connections.etpt.database', $database);
        DB::purge($this->connection); // Ensure the new database is used

        $tables = DB::connection($this->connection)->select("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' AND table_type = 'BASE TABLE'");

        return array_column(json_decode(json_encode($tables), true), 'table_name');
    }

    /**
     * Clone the table structure from the source database to the destination database.
     *
     * @param  string  $sourceDb
     * @param  string  $destinationDb
     * @param  string  $table
     *
     * @throws \Exception
     */
    private function cloneTable($sourceDb, $destinationDb, $table)
    {
        // Set source database
        Config::set('database.connections.etpt.database', $sourceDb);
        DB::purge($this->connection); // Ensure new connection takes effect

        // Check if the source table exists
        if (! Schema::connection($this->connection)->hasTable($table)) {
            throw new \Exception("Table '$table' does not exist in the source database.");
        }

        // Fetch table schema from PostgreSQL catalog
        $columns = DB::connection($this->connection)->select("
            SELECT a.attname AS column_name,
                   pg_catalog.format_type(a.atttypid, a.atttypmod) AS data_type,
                   a.attnotnull AS not_null,
                   pg_get_expr(ad.adbin, ad.adrelid) AS default_value,
                   CASE WHEN a.attidentity = 'a' THEN 'GENERATED ALWAYS AS IDENTITY'
                        WHEN a.attidentity = 'd' THEN 'GENERATED BY DEFAULT AS IDENTITY'
                        ELSE '' END AS identity_column
            FROM pg_catalog.pg_attribute a
            LEFT JOIN pg_catalog.pg_attrdef ad ON a.attrelid = ad.adrelid AND a.attnum = ad.adnum
            WHERE a.attrelid = ?::regclass
              AND a.attnum > 0
              AND NOT a.attisdropped
            ORDER BY a.attnum
        ", [$table]);

        if (empty($columns)) {
            throw new \Exception("No columns found for table '$table' in source database.");
        }

        // Generate CREATE TABLE statement
        // Generate CREATE TABLE statement
        $createTableSQL = "CREATE TABLE \"$table\" (";
        $columnDefinitions = [];

        foreach ($columns as $column) {
            $colDef = "\"{$column->column_name}\" {$column->data_type}";

            if ($column->not_null) {
                $colDef .= ' NOT NULL';
            }

            if ($column->default_value !== null) {
                $colDef .= " DEFAULT {$column->default_value}";
            }

            if (! empty($column->identity_column)) {
                $colDef .= " {$column->identity_column}";
            }

            $columnDefinitions[] = $colDef;
        }

        $createTableSQL .= implode(', ', $columnDefinitions).');';

        // Set destination database
        Config::set('database.connections.etpt.database', $destinationDb);
        DB::purge($this->connection); // Ensure new connection is used

        if (Schema::connection($this->connection)->hasTable($table)) {
            Log::warning("Table '$table' already exists in destination database. Skipping creation.");

            return;
        }
        try {
            // Create the table in the destination database
            DB::connection($this->connection)->statement($createTableSQL);
            Log::info("Table '$table' successfully cloned from '$sourceDb' to '$destinationDb'.");

        } catch (\Exception $e) {
            throw new \Exception("Failed to clone table '$table'. ".$e->getMessage());
        }
    }

    /**
     * Set privileges for the cPanel and database users.
     */
    public function setPrivileges($connection = ''): void
    {
        $connection = $connection ?: $this->connection;
        $cpanelUser = env('CPANEL_USER');
        $databaseUser = env('DB_USERNAME');

        $statements = [
            'GRANT USAGE ON SCHEMA public TO {USER}',
            'GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO {USER}',
            'GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO {USER}',
            'GRANT ALL PRIVILEGES ON ALL FUNCTIONS IN SCHEMA public TO {USER}',
        ];

        foreach ([$cpanelUser, $databaseUser] as $user) {
            if ($user) {
                foreach ($statements as $statement) {
                    DB::connection($connection)->statement(str_replace('{USER}', $user, $statement));
                }
            }
        }
    }

    /**
     * Set privileges for the cPanel and database users.
     */
    public function attachDatabaseUser($database)
    {
        $connection = $this->connection;
        $databaseUser = env('DB_USERNAME');
        try {
            if (App::environment('local')) {
                DB::connection($connection)->statement("ALTER ROLE {$databaseUser} WITH LOGIN");
                DB::connection($connection)->statement("GRANT ALL PRIVILEGES ON DATABASE {$database} TO {$databaseUser}");

                return true;
            } else {
                $cPanelUser = env('CPANEL_USER');
                $cPanelPassword = env('CPANEL_PASSWORD');
                $cPanelUrl = env('CPANEL_HOST');
                $cPanelPort = env('CPANEL_PORT');

                // API URL for attaching the user to the database
                $attachUrl = 'https://'.$cPanelUrl.':'.$cPanelPort.'/execute/Postgresql/grant_all_privileges';

                $response = Http::withBasicAuth($cPanelUser, $cPanelPassword)
                    ->withOptions(['verify' => true]) // Disable SSL verification if necessary
                    ->get($attachUrl, [
                        'database' => $database,
                        'user' => $databaseUser,
                    ]);
                Log::debug('RESP FROM HTTP :: '.$response->status()."\n".$response->body());
                if ($response->successful()) {
                    Log::info('User successfully attached to the database.');
                } else {
                    Log::error('CPANEL DB USER ATTACH ERROR :: '.$response->status()."\n".$response->body());

                    return false;
                }

            }
        } catch (\Exception $e) {
            Log::error('USER ATTACH IN DB EXCEPTION :: '.$e->getMessage().'\n'.$e->getTraceAsString());

            return false;
        }
    }

    /**
     * Reset the sequence of the destination database.
     *
     * @param  string  $connection
     * @return bool
     *
     * @throws \Exception
     */
    public function resetSequence($table = '')
    {
        $connection = $this->connection;

        if ($this->destinationDb != '') {
            $this->setDatabase();
            Config::set('database.connections.etpt.database', $this->destinationDb);
            DB::purge($connection);
            DB::reconnect($connection);
        }

        $connection = DB::connection($connection); // SETTING DATABASE CONNECTION

        $query = "
            SELECT c.relname AS sequence_name
            FROM pg_class c
            JOIN pg_namespace n ON n.oid = c.relnamespace
            WHERE c.relkind = 'S' AND n.nspname = 'public'
        ";

        if (! empty($table)) {
            $query .= " AND c.relname LIKE '{$table}_%'"; // Filtering sequences by table name
        }

        // Get all sequences in the public schema
        $sequences = $connection->select($query);

        foreach ($sequences as $sequence) {
            $sequenceName = $sequence->sequence_name;

            // Try to find the associated table and column using pg_get_serial_sequence
            $relation = $connection->selectOne("
                SELECT t.relname AS table_name, a.attname AS column_name
                FROM pg_class t
                JOIN pg_attribute a ON t.oid = a.attrelid
                WHERE t.relkind = 'r'
                AND a.attnum > 0
                AND 'public.' || t.relname || '_' || a.attname || '_seq' = ?
                LIMIT 1
            ", ["public.{$sequenceName}"]);

            if ($relation) {
                $tableName = $relation->table_name;
                $columnName = $relation->column_name;

                // Get the current max value for the column
                $maxId = $connection->table($tableName)->max($columnName);
                $newStart = $maxId ? $maxId + 1 : 1;

                // Reset the sequence
                $connection->statement('SELECT SETVAL(?, ?, false)', [
                    $sequenceName,
                    $newStart,
                ]);

                return true;
            } else {
                throw new \Exception("No associated table/column found for sequence '{$sequenceName}'");
            }
        }
    }

    /**
     * Vacuum the database or a specific table.
     */
    public function vacuumTable(string $table = ''): void
    {
        $connection = $this->connection;

        if ($this->destinationDb != '') {
            $this->setDatabase();
            Config::set("database.connections.{$connection}.database", $this->destinationDb);
            DB::purge($connection);
            DB::reconnect($connection);
        }

        $db = DB::connection($connection);
        try {
            if ($table != '') {
                $table = preg_replace('/[^a-zA-Z0-9_\.]/', '', $table);
                // Vacuum specific table
                $db->statement("VACUUM (VERBOSE, ANALYZE) {$table}");
            } else {
                // Vacuum entire database
                $db->statement('VACUUM (VERBOSE, ANALYZE)');
            }
        } catch (\Exception $e) {
            Log::error('VACUUM TABLE EXCEPTION :: '.$e->getMessage().'\n'.$e->getTraceAsString());
        }
    }
}
