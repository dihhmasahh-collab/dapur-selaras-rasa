<?php

use App\Support\SettingService;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SettingService::class)->get($key, $default);
    }
}

if (! function_exists('rupiah')) {
    function rupiah(float|int|string|null $value): string
    {
        $number = (float) ($value ?? 0);

        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}

if (! function_exists('status_label')) {
    function status_label(?string $status): string
    {
        return config('shop.order_statuses.' . $status, $status ? Str::headline($status) : '-');
    }
}

if (! function_exists('status_tone')) {
    function status_tone(?string $status): string
    {
        return match ($status) {
            'menunggu_pembayaran' => 'warning',
            'pembayaran_diverifikasi' => 'info',
            'dikonfirmasi' => 'info',
            'diproses' => 'progress',
            'siap_dikirim_diambil' => 'progress',
            'dikirim_diambil' => 'success',
            'selesai' => 'success',
            'dibatalkan' => 'danger',
            default => 'neutral',
        };
    }
}

if (! function_exists('payment_method_label')) {
    function payment_method_label(?string $method): string
    {
        return config('shop.payment_methods.' . $method, $method ? Str::headline($method) : '-');
    }
}

if (! function_exists('payment_scheme_label')) {
    function payment_scheme_label(?string $scheme): string
    {
        return config('shop.payment_schemes.' . $scheme, $scheme ? Str::headline($scheme) : '-');
    }
}

if (! function_exists('delivery_method_label')) {
    function delivery_method_label(?string $method): string
    {
        return match ($method) {
            'delivery' => 'Dikirim',
            'pickup' => 'Ambil Sendiri',
            default => '-',
        };
    }
}

if (! function_exists('custom_order_status_label')) {
    function custom_order_status_label(?string $status): string
    {
        return config('shop.custom_order_statuses.' . $status, $status ? Str::headline($status) : '-');
    }
}

if (! function_exists('custom_order_status_tone')) {
    function custom_order_status_tone(?string $status): string
    {
        return match ($status) {
            'menunggu_penawaran' => 'warning',
            'penawaran_dikirim' => 'info',
            'disetujui' => 'success',
            'ditolak' => 'danger',
            'dibatalkan' => 'neutral',
            default => 'neutral',
        };
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return match ($role) {
            'admin' => 'Admin',
            'customer' => 'Pelanggan',
            default => '-',
        };
    }
}

if (! function_exists('initials')) {
    function initials(?string $name): string
    {
        $parts = preg_split('/\s+/', trim((string) $name)) ?: [];
        $parts = array_slice(array_filter($parts), 0, 2);

        if ($parts === []) {
            return 'DS';
        }

        return Str::upper(implode('', array_map(fn ($part) => Str::substr($part, 0, 1), $parts)));
    }
}

if (! function_exists('wa_url')) {
    function wa_url(?string $number, string $text = ''): string
    {
        $digits = preg_replace('/\D+/', '', (string) $number) ?? '';

        if ($digits === '') {
            return '#';
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $url = 'https://wa.me/' . $digits;

        if ($text !== '') {
            $url .= '?text=' . rawurlencode($text);
        }

        return $url;
    }
}

if (! function_exists('money_input')) {
    function money_input(float|int|string|null $value): string
    {
        return number_format((float) ($value ?? 0), 2, '.', '');
    }
}
