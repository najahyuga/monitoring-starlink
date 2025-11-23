<?php

namespace App\Jobs;

use App\Mail\NotificationEmail;
use App\Models\ThirdPartyBill;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendExpirationReminderEmail implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $thirdPartyBill;

    /**
     * __construct
     *
     * @param  mixed $thirdPartyBill
     * @return void
     */
    public function __construct(ThirdPartyBill $thirdPartyBill)
    {
        $this->thirdPartyBill = $thirdPartyBill;
    }

    /**
     * handle
     *
     * @return void
     */
    public function handle()
    {
        // Menambahkan log untuk memastikan metode dipanggil
        Log::info('Mengirim email ke: ' . $this->thirdPartyBill->account_email);

        // Pengiriman email berdasarkan kondisi expired
        if ($this->thirdPartyBill->isExpiredSoon()) {
            $subject = "Pemberitahuan: Tagihan Segera Kadaluarsa!";
            $messageBody = "Tagihan Anda akan segera kadaluarsa.";

            // Kirimkan email kepada pengguna
            Mail::to($this->thirdPartyBill->account_email)
                ->send(new NotificationEmail($subject, $messageBody));
        }

        if ($this->thirdPartyBill->isExpired()) {
            $subject = "Pemberitahuan: Tagihan Anda Telah Kadaluarsa";
            $messageBody = "Tagihan Anda telah kadaluarsa.";

            // Kirimkan email kepada pengguna
            Mail::to($this->thirdPartyBill->account_email)
                ->send(new NotificationEmail($subject, $messageBody));
        }
    }

}
