<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TasksForTodayTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Every database operation in this test class targets memory-only SQLite.
        // The connected tsa3_tasks MariaDB database is never reset by these tests.
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
            'database.connections.sqlite.foreign_key_constraints' => true,
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);

        DB::purge('sqlite');
        Carbon::setTestNow(Carbon::create(2026, 12, 1, 10, 0, 0, 'Asia/Manila'));

        $this->artisan('migrate:fresh', ['--database' => 'sqlite', '--force' => true])
            ->assertExitCode(0);

        $this->seed(DatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_seed_data_meets_the_required_counts_and_dates(): void
    {
        $this->assertDatabaseCount('tasks', 8);
        $this->assertDatabaseCount('users', 1);
        $this->assertGreaterThanOrEqual(3, Task::query()->distinct()->count('task_date'));
        $this->assertSame(4, Task::query()->whereDate('task_date', today())->count());
    }

    public function test_welcome_displays_only_tasks_scheduled_for_today(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (Task::all() as $task) {
            if ($task->task_date->isSameDay(today())) {
                $response->assertSeeText($task->title);
            } else {
                $response->assertDontSeeText($task->title);
            }
        }

        $response->assertSeeText('Pending')->assertSeeText('Completed');
    }

    public function test_task_list_displays_every_task_in_date_order(): void
    {
        $titles = Task::query()->orderBy('task_date')->orderBy('id')->pluck('title')->all();

        $this->get('/tasks')->assertOk()->assertSeeInOrder($titles);
    }

    public function test_profile_displays_the_single_seeded_user(): void
    {
        $this->get('/profile')
            ->assertOk()
            ->assertSeeText('ramcel_admin')
            ->assertSeeText('Rylai Crestfall')
            ->assertSeeText('rylai@gmail.com')
            ->assertDontSeeText('No user record found.');
    }

    public function test_running_the_seeder_again_does_not_duplicate_the_demo_records(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('tasks', 8);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_status_defaults_to_pending_in_the_database(): void
    {
        $task = Task::create(['title' => 'Check the default status', 'task_date' => today()]);

        $this->assertSame('pending', $task->refresh()->status);
    }

    public function test_the_database_rejects_duplicate_usernames(): void
    {
        $this->expectException(QueryException::class);

        User::create([
            'username' => 'ramcel_admin',
            'full_name' => 'Another Account',
            'email' => 'another@example.com',
        ]);
    }

    public function test_today_follows_philippine_time_near_midnight(): void
    {
        // 16:05 UTC on November 30 is 00:05 in Manila on December 1.
        Carbon::setTestNow(Carbon::create(2026, 11, 30, 16, 5, 0, 'UTC'));

        $this->get('/')
            ->assertOk()
            ->assertSeeText("Today's Tasks (December 1, 2026)")
            ->assertSeeText('Complete Laravel routing module')
            ->assertDontSeeText('Optimize Maya XGen hair splines');
    }

    public function test_task_titles_are_escaped_in_the_page(): void
    {
        $title = '<script>alert("test")</script>';
        Task::create(['title' => $title, 'task_date' => today()]);

        $this->get('/')->assertOk()->assertSee($title)->assertDontSee($title, false);
    }
}
