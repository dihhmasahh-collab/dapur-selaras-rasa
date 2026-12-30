<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    use Queueable;

    /**
     * Bangun email reset password berbahasa Indonesia.
     */
    protected function buildMailMessage($url): MailMessage
    {
        $minutes = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

        return (new MailMessage)
            ->subject('Atur Ulang Password — '.config('app.name'))
            ->greeting('Halo, '.$this->notifiable?->name)
            ->line('Kami menerima permintaan untuk mengatur ulang password akun Anda.')
            ->action('Atur Ulang Password', $url)
            ->line('Tautan ini berlaku selama '.$minutes.' menit.')
            ->line('Jika Anda tidak meminta pengaturan ulang password, abaikan email ini — password Anda tidak akan berubah.')
            ->salutation('Salam hangat, '.config('app.name'));
    }
}
