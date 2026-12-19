<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:expire-blood-requests')]
#[Description('Command description')]
class ExpireBloodRequests extends Command
{
    protected $signature = 'blood-requests:expire';

    protected $description = 'Mark approved blood requests as expired when expires_at has passed';
    
    public function handle(): int
    {
        $count = BloodRequest::query()
            ->where('status', RequestStatus::APPROVED)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->update(['status' => RequestStatus::EXPIRED]);

        $this->info("{$count} blood request(s) expired.");

        return self::SUCCESS;
    }
}
