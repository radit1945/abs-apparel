<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUS_WAITING_DP = 'Menunggu DP';
    public const STATUS_PROCESSING = 'Sedang Diproses';
    public const STATUS_COMPLETED = 'Selesai';

    public const STATUSES = [
        self::STATUS_WAITING_DP,
        self::STATUS_PROCESSING,
        self::STATUS_COMPLETED,
    ];

    /**
     * Single source of truth 7 tahapan produksi PO (sinkron antara Beranda, Admin, dan Halaman Tracking).
     */
    public const PRODUCTION_STEPS = [
        [
            'no' => '01',
            'key' => '1. Design Validation',
            'title' => 'Design Validation',
            'subtitle' => 'Validasi Desain & Mockup',
            'tag' => 'Pra-Produksi',
            'description' => 'Pengecekan mock-up, tata letak logo, nomor punggung, dan size chart.',
        ],
        [
            'no' => '02',
            'key' => '2. Payment Confirmed',
            'title' => 'Payment Confirmed',
            'subtitle' => 'Konfirmasi DP & Antrean Kain',
            'tag' => 'Antrean Kain',
            'description' => 'Konfirmasi DP masuk dan antrean bahan kain resmi dibuka.',
        ],
        [
            'no' => '03',
            'key' => '3. Sublim Printing',
            'title' => 'Sublim Printing',
            'subtitle' => 'Print & Press Sublimasi HD',
            'tag' => 'Fullprint HD',
            'description' => 'Pencetakan tinta sublimasi ke kertas transfer lalu di-press ke kain high-temp.',
        ],
        [
            'no' => '04',
            'key' => '4. Cutting & Sewing',
            'title' => 'Cutting & Sewing',
            'subtitle' => 'Potong Pola & Jahit Rantai',
            'tag' => 'Jahit Rantai',
            'description' => 'Pemotongan pola presisi dan penjahitan benang ganda standar apparel.',
        ],
        [
            'no' => '05',
            'key' => '5. Quality Control',
            'title' => 'Quality Control',
            'subtitle' => 'Inspeksi Jahitan & Ukuran',
            'tag' => 'Inspeksi Ketat',
            'description' => 'Pemeriksaan kualitas jahitan, kecocokan nama, dan ukuran per jersey.',
        ],
        [
            'no' => '06',
            'key' => '6. Packing',
            'title' => 'Packing',
            'subtitle' => 'Pengemasan Ziplock Eksklusif',
            'tag' => 'Ziplock',
            'description' => 'Pembersihan sisa benang dan pengemasan ke plastik ziplock eksklusif.',
        ],
        [
            'no' => '07',
            'key' => '7. Ready to Ship',
            'title' => 'Ready to Ship',
            'subtitle' => 'Pelunasan & Pengiriman Paket',
            'tag' => 'Tahap Final',
            'description' => 'Pelunasan tagihan sisa dan pengiriman paket via kurir pilihan pemesan.',
        ],
    ];

    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'total_price',
        'size_breakdown',
        'payment_status',
        'status',
        'production_step',
    ];

    public static function productionStepKeys(): array
    {
        return array_column(self::PRODUCTION_STEPS, 'key');
    }

    public static function firstStepKey(): string
    {
        return self::PRODUCTION_STEPS[0]['key'];
    }

    public static function lastStepKey(): string
    {
        return self::PRODUCTION_STEPS[count(self::PRODUCTION_STEPS) - 1]['key'];
    }

    public function currentStepIndex(): int
    {
        if ($this->status === self::STATUS_COMPLETED) {
            return count(self::PRODUCTION_STEPS) - 1;
        }

        $raw = trim((string) ($this->production_step ?? ''));

        if ($raw === '') {
            return 0;
        }

        foreach (self::PRODUCTION_STEPS as $index => $step) {
            if (
                strcasecmp($raw, $step['key']) === 0 ||
                strcasecmp($raw, $step['title']) === 0 ||
                strcasecmp($raw, $step['subtitle']) === 0
            ) {
                return $index;
            }
        }

        // Kompatibilitas mundur untuk data lama (misal: "1. Konfirmasi Pembayaran", "4. Press & Cutting")
        if (preg_match('/^0?([1-7])\b/', $raw, $matches)) {
            return ((int) $matches[1]) - 1;
        }

        foreach (self::PRODUCTION_STEPS as $index => $step) {
            if (
                str_contains(strtolower($raw), strtolower($step['title'])) ||
                str_contains(strtolower($raw), strtolower($step['subtitle']))
            ) {
                return $index;
            }
        }

        return 0;
    }

    public function currentStepKey(): string
    {
        return self::PRODUCTION_STEPS[$this->currentStepIndex()]['key'];
    }

    public function currentStepTitle(): string
    {
        return self::PRODUCTION_STEPS[$this->currentStepIndex()]['title'];
    }

    public function whatsappUrl(): ?string
    {
        $rawPhone = trim((string) ($this->customer_phone ?? ''));

        if ($rawPhone === '' || $rawPhone === '-') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $rawPhone);

        if (!$digits || strlen($digits) < 8) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return 'https://wa.me/' . $digits;
    }

    public function trackings()
    {
        return $this->hasMany(OrderTracking::class, 'order_id');
    }
}
