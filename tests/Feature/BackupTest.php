<?php

namespace Tests\Feature;

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;
use ZipArchive;

class BackupTest extends TestCase
{
    #[DataProvider('backupCommands')]
    public function test_backup_command_is_scheduled_daily(string $command, string $expression): void
    {
        $event = collect($this->app->make(Schedule::class)->events())
            ->first(fn (Event $event): bool => str_ends_with($event->command ?? '', $command));

        $this->assertNotNull($event);
        $this->assertSame($expression, $event->expression);
        $this->assertSame(config('app.publishing_timezone'), $event->timezone);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function backupCommands(): array
    {
        return [
            'clean' => ['backup:clean', '30 1 * * *'],
            'run' => ['backup:run', '0 2 * * *'],
            'monitor' => ['backup:monitor', '0 8 * * *'],
        ];
    }

    public function test_archive_holds_uploaded_images_but_no_secrets_or_code(): void
    {
        Storage::fake('backups');
        $upload = storage_path('app/public/backup-test.txt');
        file_put_contents($upload, 'uploaded');

        try {
            $this->artisan('backup:run', ['--only-files' => true, '--disable-notifications' => true])
                ->assertSuccessful();
        } finally {
            unlink($upload);
        }

        $archives = Storage::disk('backups')->allFiles('branham-blog');
        $this->assertCount(1, $archives);

        $zip = new ZipArchive;
        $this->assertTrue($zip->open(Storage::disk('backups')->path($archives[0])));
        $entries = array_map(
            fn (int $index): string => str_replace('\\', '/', $zip->getNameIndex($index)),
            range(0, $zip->numFiles - 1),
        );
        $zip->close();

        $this->assertContains('public/backup-test.txt', $entries);

        foreach ($entries as $entry) {
            $this->assertStringStartsWith('public/', $entry);
        }
    }
}
