<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Announcement;
use Carbon\Carbon;

class DeleteExpiredAnnouncements extends Command
{
    protected $signature = 'announcements:delete-expired';
    protected $description = 'Delete announcements that have expired';

    public function handle()
    {
        $now = Carbon::now();
        $expired = Announcement::where('expiration_date', '<=', $now)->get();

        foreach ($expired as $announcement) {
            if ($announcement->image && file_exists($announcement->image)) {
                unlink($announcement->image);
            }
            $announcement->delete();
        }

        $this->info(count($expired).' expired announcements deleted.');
    }
}
