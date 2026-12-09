<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * @var array<string, array{group:string,type:string}>
     */
    private const KEYS = [
        'store_name' => ['group' => 'business', 'type' => 'string'],
        'brand_tagline' => ['group' => 'business', 'type' => 'string'],
        'brand_description' => ['group' => 'business', 'type' => 'text'],
        'whatsapp_number' => ['group' => 'contact', 'type' => 'string'],
        'contact_email' => ['group' => 'contact', 'type' => 'string'],
        'business_address' => ['group' => 'contact', 'type' => 'text'],
        'instagram_url' => ['group' => 'contact', 'type' => 'string'],
        'operational_hours' => ['group' => 'contact', 'type' => 'string'],
        'payment.dp_percentage' => ['group' => 'payment', 'type' => 'decimal'],
        'cod_enabled' => ['group' => 'payment', 'type' => 'boolean'],
        'capacity.default_daily' => ['group' => 'capacity', 'type' => 'integer'],
    ];

    public function index(SettingService $settings): View
    {
        $values = $settings->all();

        return view('admin.settings.index', compact('values'));
    }

    public function update(Request $request, SettingService $settings): RedirectResponse
    {
        $validated = $request->validate([
            'values' => ['required', 'array'],
            'values.*' => ['nullable', 'string', 'max:5000'],
        ]);

        foreach (self::KEYS as $key => $meta) {
            $value = $validated['values'][$key] ?? null;

            if ($meta['type'] === 'boolean') {
                $value = $request->boolean('values.' . $key) ? '1' : '0';
            }

            if ($meta['type'] === 'integer' && $value !== null && $value !== '') {
                $value = (string) max(0, (int) $value);
            }

            if ($meta['type'] === 'decimal' && $value !== null && $value !== '') {
                $value = (string) max(0, min(100, (float) $value));
            }

            $settings->set($key, $value === '' ? null : $value, $meta['group'], $meta['type']);
        }

        return back()->with('success', 'Pengaturan website disimpan.');
    }
}
