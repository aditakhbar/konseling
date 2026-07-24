<?php

namespace App\Console\Commands;

use App\Models\ChatThread;
use Illuminate\Console\Command;

class CloseInactiveChatThreads extends Command
{
    protected $signature = 'chat:close-inactive {--days=7 : Jumlah hari tanpa aktivitas sebelum thread ditutup otomatis}';

    protected $description = 'Tandai thread chat "Ditangani" yang sudah lama tidak ada aktivitas sebagai "Selesai"';

    public function handle(): int
    {
        $days = (int) $this->option('days');

        $count = ChatThread::query()
            ->where('status', 'ditangani')
            ->where('last_message_at', '<', now()->subDays($days))
            ->update(['status' => 'selesai']);

        $this->info("{$count} percakapan ditandai selesai otomatis (tidak ada aktivitas > {$days} hari).");

        return self::SUCCESS;
    }
}
