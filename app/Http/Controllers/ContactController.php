<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Faq;
use App\Support\SettingService;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(SettingService $settings): View
    {
        $banks = BankAccount::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $faqs = Faq::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->limit(5)
            ->get();

        $whatsapp = (string) $settings->get('whatsapp_number', '');
        $email = (string) $settings->get('contact_email', '');
        $address = (string) $settings->get('business_address', '');

        return view('public.contact', compact('banks', 'faqs', 'whatsapp', 'email', 'address'));
    }
}
