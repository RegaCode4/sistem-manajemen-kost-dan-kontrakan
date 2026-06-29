<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property string $key
 * @property string|null $value
 */
class Setting extends Model
{
    protected $table = 'app_settings';

    protected $fillable = ['key', 'value'];

    /**
     * Default settings used when no row exists yet.
     *
     * @var array<string, string>
     */
    public const DEFAULTS = [
        'property_name' => 'Kos Sejahtera',
        'property_address' => 'Jl. Merdeka No. 1, Jakarta',
        'property_logo' => '',
        'late_fee_amount' => '50000',
        'late_fee_enabled' => '1',
        'due_day_of_month' => '5',
        'payment_bank_name' => 'BCA',
        'payment_account_number' => '1234567890',
        'payment_account_holder' => 'Pemilik Kos',
        'reminder_template_before' => 'Halo {tenant}, tagihan sewa kamar {room} sebesar Rp {amount} jatuh tempo pada {due_date}. Mohon segera melakukan pembayaran. Terima kasih.',
        'reminder_template_after' => 'Halo {tenant}, tagihan sewa kamar {room} sebesar Rp {amount} telah melewati jatuh tempo ({due_date}). Mohon segera melunasi untuk menghindari denda. Terima kasih.',
        'invoice_footer' => 'Terima kasih telah mempercayakan hunian Anda kepada kami.',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        $settings = Cache::rememberForever('app_settings', function () {
            return static::query()->pluck('value', 'key')->all();
        });

        return $settings[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    public static function put(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('app_settings');
    }

    /**
     * @return array<string, string>
     */
    public static function allMerged(): array
    {
        $stored = Cache::rememberForever('app_settings', function () {
            return static::query()->pluck('value', 'key')->all();
        });

        return array_merge(self::DEFAULTS, $stored);
    }
}
