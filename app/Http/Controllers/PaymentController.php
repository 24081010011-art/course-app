<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller
{
    /**
     * Konfigurasi Midtrans.
     */
    private function configureMidtrans()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Membuat transaksi checkout.
     */
    public function checkout(Course $course)
    {
        $user = auth()->user();

        // Pastikan course sudah dipublikasikan.
        abort_unless($course->is_published, 404);

        // Admin tidak boleh membeli course.
        if ($user->role === 'admin') {
            return redirect()
                ->route('courses.show', $course->id)
                ->with('error', 'Admin tidak dapat membeli course.');
        }

        // Pastikan harga course lebih dari nol.
        $amount = (float) $course->price;

        if ($amount <= 0) {
            return redirect()
                ->route('courses.show', $course->id)
                ->with('error', 'Course gratis tidak memerlukan pembayaran.');
        }

        // Cari enrollment milik student.
        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return redirect()
                ->route('courses.show', $course->id)
                ->with('error', 'Silakan daftar course terlebih dahulu.');
        }

        // Jika sudah aktif, tidak perlu membayar lagi.
        if ($enrollment->status === 'active') {
            return redirect()
                ->route('student.my-courses')
                ->with('info', 'Kamu sudah terdaftar pada course ini.');
        }

        // Buat ID transaksi unik.
        $orderId = 'COURSE-' . $enrollment->id . '-' . strtoupper(Str::random(10));

        // Simpan catatan pembayaran.
        $payment = Payment::create([
            'enrollment_id' => $enrollment->id,
            'order_id' => $orderId,
            'gross_amount' => $amount,
            'transaction_status' => 'pending',
        ]);

        try {
            $this->configureMidtrans();

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $amount,
                ],

                'item_details' => [
                    [
                        'id' => (string) $course->id,
                        'price' => $amount,
                        'quantity' => 1,
                        'name' => substr($course->title, 0, 50),
                    ],
                ],

                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => $user->email,
                ],

                'callbacks' => [
                    'finish' => route('payment.finish'),
                ],
            ];

            // Buat transaksi Snap.
            $snap = Snap::createTransaction($params);

            // Simpan token dan URL pembayaran.
            $payment->update([
                'snap_token' => $snap->token,
                'snap_redirect_url' => $snap->redirect_url,
            ]);

            // Arahkan student ke halaman pembayaran.
            return redirect()->away($snap->redirect_url);

        } catch (\Throwable $e) {

            Log::error('Midtrans checkout error: ' . $e->getMessage());

            $payment->update([
                'transaction_status' => 'failed',
            ]);

            return redirect()
                ->route('courses.show', $course->id)
                ->with('error', 'Gagal membuat pembayaran. Silakan coba kembali.');
        }
    }

    /**
     * Halaman setelah student kembali dari Midtrans.
     * Redirect bukan bukti pembayaran berhasil.
     */
    public function finish()
    {
        return redirect()
            ->route('student.my-courses')
            ->with('info', 'Pembayaran sedang diproses. Akses course akan aktif setelah pembayaran terverifikasi.');
    }

    /**
     * Menerima notifikasi pembayaran dari Midtrans.
     */
    public function notification(Request $request)
    {
        try {
            $this->configureMidtrans();

            $notification = new Notification();

            $orderId = $notification->order_id;

            $payment = Payment::where('order_id', $orderId)->first();

            if (!$payment) {
                return response()->json([
                    'message' => 'Payment not found',
                ], 404);
            }

            DB::transaction(function () use ($notification, $payment) {

                $payment = Payment::whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $transactionStatus = $notification->transaction_status;
                $fraudStatus = $notification->fraud_status ?? null;

                $payment->update([
                    'transaction_id' => $notification->transaction_id ?? null,
                    'payment_type' => $notification->payment_type ?? null,
                    'transaction_status' => $transactionStatus,
                    'fraud_status' => $fraudStatus,
                    'response_data' => $notification->getResponse(),
                ]);

                // Pembayaran berhasil dan lolos pemeriksaan fraud.
                $isPaid = $transactionStatus === 'settlement'
                    || (
                        $transactionStatus === 'capture'
                        && $fraudStatus === 'accept'
                    );

                if ($isPaid) {
                    $payment->update([
                        'paid_at' => now(),
                    ]);

                    $payment->enrollment()->update([
                        'status' => 'active',
                        'enrolled_at' => now(),
                    ]);
                }

            });

            return response()->json([
                'message' => 'Notification processed',
            ], 200);

        } catch (\Throwable $e) {

            Log::error('Midtrans notification error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Notification processing failed',
            ], 500);
        }
    }
}