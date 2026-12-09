<?php

namespace App\Http\Controllers;

use App\Models\CustomOrderFile;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateFileController extends Controller
{
    public function paymentProof(Request $request, Payment $payment): StreamedResponse
    {
        $this->authorize('view', $payment);

        abort_if(empty($payment->proof_path), 404);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($payment->proof_path), 404);

        return $disk->response($payment->proof_path, basename($payment->proof_path), [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function customOrderFile(Request $request, CustomOrderFile $file): StreamedResponse
    {
        $file->loadMissing('customOrder');

        abort_if($file->customOrder === null, 404);

        $this->authorize('view', $file->customOrder);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($file->path), 404);

        return $disk->response($file->path, $file->original_name ?? basename($file->path), [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
