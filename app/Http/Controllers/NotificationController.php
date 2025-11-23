<?php

namespace App\Http\Controllers;

use App\Mail\NotificationEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationController extends Controller
{
    /**
     * Mengirimkan email menggunakan Mailable NotificationEmail.
     *
     * Contoh penggunaan:
     * 1. Buat instance dari Mailable NotificationEmail
     * 2. Setel subjek dan isi email
     * 3. Kirim email menggunakan Mail::to() dan Mail::send()
     *
     * @return void
     */
    public function kirim_email()
    {
        $subject = "Subjek Pesan";  // Subjek email
        $messageBody = "Ini adalah pesan notifikasi dari aplikasi Starlink.";  // Isi pesan email

        $emailTo = 'yuga@fiber.net.id';  // Alamat email penerima utama
        $emailCC = 'budisihabudin@fiber.net.id';  // Alamat email penerima CC (optional)

        try {
            // Kirim email menggunakan Mailable NotificationEmail
            Mail::to($emailTo) // Penerima utama
                ->cc($emailCC) // Penerima CC
                ->send(new NotificationEmail($subject, $messageBody));  // Kirim email dengan subjek dan pesan

            return response()->json(['message' => 'Email berhasil dikirim!']);  // Menampilkan pesan jika email berhasil dikirim
        } catch (\Exception $e) {
            // Menampilkan pesan kesalahan jika terjadi error
            Log::error('Gagal kirim email: ', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Gagal kirim email', 'error' => $e->getMessage()]);
        }
    }
}
