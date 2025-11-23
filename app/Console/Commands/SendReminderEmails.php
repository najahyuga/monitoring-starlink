<?php

namespace App\Console\Commands;

use App\Mail\NotificationEmail;
use App\Models\ThirdPartyBill;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendReminderEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:reminder-due-account-starlink';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mengirim email pengingat untuk akun yang mendekati tanggal kadaluarsa';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now();
        $h7 = now()->addDays(7)->toDateString(); // H-7
        $h1 = now()->addDays(1)->toDateString(); // H-1

        // $bills = ThirdPartyBill::whereDate('expired_date', $h7)
        //     ->orWhereDate('expired_date', $h1)
        //     ->get()->map(function ($bill) use ($today) {
        //         $bill->days_remaining = $today->diffInDays($bill->expired_date);
        //         return $bill;
        //     });
        $bills = ThirdPartyBill::where(function ($query) use ($today, $h7, $h1) {
            $query->whereBetween('expired_date', [$today->toDateString(), $h7])
                ->orWhereBetween('expired_date', [$today->toDateString(), $h1]);
        })->where('account_id', 'ilike', '%ACC-%')
            ->get()
            ->map(function ($bill) use ($today) {
                $bill->days_remaining = $today->diffInDays($bill->expired_date);
                return $bill;
            });

        if ($bills->isEmpty()) {
            Log::info("Tidak ada akun yang mendekati tanggal kadaluarsa.");
            return;
        }

        $recipient = env('EMAIL_NOTIFICATION_RECEIVER'); // Bisa diubah di .env

        try {
            Mail::to($recipient)->send(new NotificationEmail($bills));
            Log::info("Email pengingat berhasil dikirim ke $recipient, Total akun: " . $bills->count());
        } catch (\Exception $e) {
            Log::error("Gagal kirim email: " . $e->getMessage());
        }

        $this->info('Proses pengiriman email selesai.');
    }
}
