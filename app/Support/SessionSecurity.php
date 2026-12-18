<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SessionSecurity
{
    /**
     * Invalidasi seluruh sesi user dan rotasi remember_token.
     */
    public static function invalidateAllSessions(User $user): void
    {
        DB::table('sessions')->where('user_id', $user->id)->delete();

        $user->forceFill([
            'remember_token' => Str::random(60),
        ])->save();
    }

    /**
     * Invalidasi sesi user selain sesi yang sedang aktif saat ini.
     */
    public static function invalidateOtherSessions(User $user, ?string $currentSessionId = null): void
    {
        $query = DB::table('sessions')->where('user_id', $user->id);

        if ($currentSessionId) {
            $query->where('id', '!=', $currentSessionId);
        }

        $query->delete();

        $user->forceFill([
            'remember_token' => Str::random(60),
        ])->save();
    }
}
