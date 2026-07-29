<?php

namespace App\Listeners;

use App\Models\LoginHistory;
use Illuminate\Auth\Events\Failed;
use Illuminate\Http\Request;

class LogFailedLogin
{
    public function __construct(private readonly Request $request) {}

    public function handle(Failed $event): void
    {
        $identifier = $event->credentials['email'] ?? $event->credentials['nisn'] ?? '-';

        LoginHistory::create([
            'guard' => $event->guard,
            'loginable_type' => $event->user?->getMorphClass(),
            'loginable_id' => $event->user?->getKey(),
            'identifier' => (string) $identifier,
            'status' => 'failed',
            'ip_address' => $this->request->ip(),
            'user_agent' => $this->request->userAgent(),
        ]);
    }
}
