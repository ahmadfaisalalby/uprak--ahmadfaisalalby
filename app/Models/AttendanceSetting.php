<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceSetting extends Model
{
    protected $fillable = [
        'jam_masuk',
        'batas_terlambat',
        'jam_pulang',
    ];

    public static function current(): self
    {
        return static::query()->firstOrNew(
            ['id' => 1],
            [
                'jam_masuk' => '07:00:00',
                'batas_terlambat' => '07:15:00',
                'jam_pulang' => '15:00:00',
            ]
        );
    }

    /** @return array{saturday: bool, sunday: bool} */
    public static function weekendHolidaySettings(): array
    {
        $settings = DB::table('settings')
            ->whereIn('key', ['holiday_saturday_enabled', 'holiday_sunday_enabled'])
            ->pluck('value', 'key');

        return [
            'saturday' => ($settings->get('holiday_saturday_enabled') ?? '0') === '1',
            'sunday' => ($settings->get('holiday_sunday_enabled') ?? '0') === '1',
        ];
    }

    public static function holidayLabelFor(string $date): ?string
    {
        $holidayName = DB::table('holidays')->whereDate('date', $date)->value('name');
        if (is_string($holidayName)) {
            return $holidayName;
        }

        $weekendHolidays = self::weekendHolidaySettings();

        return match (Carbon::parse($date)->dayOfWeek) {
            Carbon::SATURDAY => $weekendHolidays['saturday'] ? 'Libur Sabtu' : null,
            Carbon::SUNDAY => $weekendHolidays['sunday'] ? 'Libur Minggu' : null,
            default => null,
        };
    }
}
