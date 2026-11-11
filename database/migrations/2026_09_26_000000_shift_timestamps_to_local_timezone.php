<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Historical rows were written while config('app.timezone') was UTC, so every
     * stored wall-clock value is UTC. Now that the app runs on Asia/Jakarta the
     * same rows would render 7 hours behind, so they are shifted once, here.
     */
    private const PREVIOUS_TIMEZONE = 'UTC';

    private const TARGET_TIMEZONE = 'Asia/Jakarta';

    /**
     * Tables written by the application. MySQL infrastructure tables
     * (failed_jobs, job_batches) are generated server-side and left untouched.
     * sessions.last_activity is an integer UNIX timestamp, not a datetime,
     * so it must never be passed through a date expression.
     */
    private const COLUMNS = [
        'users' => ['created_at', 'updated_at', 'email_verified_at'],
        'tickets' => ['created_at', 'updated_at', 'started_at', 'resolved_at', 'rejected_at'],
        'replies' => ['created_at', 'updated_at'],
        'categories' => ['created_at', 'updated_at'],
        'sub_items' => ['created_at', 'updated_at'],
        'brands' => ['created_at', 'updated_at'],
        'locations' => ['created_at', 'updated_at'],
        'password_reset_tokens' => ['created_at'],
    ];

    public function up(): void
    {
        $this->shiftMinutes($this->offsetMinutes(self::TARGET_TIMEZONE));
    }

    public function down(): void
    {
        $this->shiftMinutes($this->offsetMinutes(self::TARGET_TIMEZONE) - $this->offsetMinutes(self::PREVIOUS_TIMEZONE));
    }

    private function offsetMinutes(string $timezone): int
    {
        $offset = (new DateTimeZone($timezone))->getOffset(new DateTimeImmutable('now', new DateTimeZone($timezone)));

        return intdiv($offset, 60);
    }

    private function shiftMinutes(int $minutes): void
    {
        if ($minutes === 0) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        foreach (self::COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $assignments = [];

            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }

                $assignments[] = $this->assignment($driver, $table, $column, $minutes);
            }

            if ($assignments !== []) {
                DB::statement('UPDATE ' . $this->wrap($table) . ' SET ' . implode(', ', $assignments));
            }
        }
    }

    /**
     * MySQL converts TIMESTAMP columns through the session timezone, so shifting
     * the already-localised value by the offset is correct for both TIMESTAMP
     * and DATETIME columns.
     */
    private function assignment(string $driver, string $table, string $column, int $minutes): string
    {
        $target = $this->wrap($table) . '.' . $this->wrap($column);
        $amount = $minutes < 0 ? '-' . abs($minutes) : (string) $minutes;

        $expression = match ($driver) {
            'mysql', 'mariadb' => "DATE_ADD($target, INTERVAL $amount MINUTE)",
            'pgsql' => "($target + INTERVAL '$amount minutes')",
            default => "datetime($target, '$amount minutes')",
        };

        return $this->wrap($column) . ' = ' . $expression;
    }

    private function wrap(string $identifier): string
    {
        return '`' . $identifier . '`';
    }
};
