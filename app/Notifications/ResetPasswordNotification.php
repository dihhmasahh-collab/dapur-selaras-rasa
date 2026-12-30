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
     *
     * @param  mixed  $notifiable
     */
    public function toMail($notifiable): MailMessage
    {
        $minutes = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);
        $storeName = (string) setting('store_name', config('app.name'));

        return (new MailMessage)
            ->subject('Atur Ulang Password — '.$storeName)
            ->greeting('Halo, '.($notifiable->name ?? 'Pelanggan'))
            ->line('Kami menerima permintaan untuk mengatur ulang password akun Anda.')
            ->action('Atur Ulang Password', $this->resetUrl($notifiable))
            ->line('Tautan ini berlaku selama '.$minutes.' menit.')
            ->line('Jika Anda tidak meminta pengaturan ulang password, abaikan email ini — password Anda tidak akan berubah.')
            ->salutation('Salam hangat, '.$storeName);
    }
}
