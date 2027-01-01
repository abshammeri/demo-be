<?php

namespace App\Support;

use App\Models\Note;
use Illuminate\Support\Facades\DB;

class AppInfo
{
    public static function get(): array
    {
        return [
            'version' => config('app.version'),
            'commit' => config('app.commit'),
            'database' => DB::connection()->getDriverName(),
            'storage' => config('filesystems.default'),
            'notes' => Note::count(),
        ];
    }
}
