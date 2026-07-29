<?php

namespace App\Listeners;

use App\Models\LoginHistory;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

class LogSuccessfulLogin
{
    public function __construct(private readonly Request $request) {}

    public function handle(Login $event): void
    {
        $identifier = match (true) {
            $event->user instanceof Siswa => $event->user->nisn,
            $event->user instanceof User => $event->user->email,
            default => (string) $event->user->getAuthIdentifier(),
        };

        LoginHistory::create([
            'guard' => $event->guard,
            'loginable_type' => $event->user->getMorphClass(),
            'loginable_id' => $event->user->getKey(),
            'identifier' => $identifier,
            'status' => 'success',
            'ip_address' => $this->request->ip(),
            'user_agent' => $this->request->userAgent(),
        ]);
    }
}
