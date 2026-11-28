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

    public const PRODUCTION_STEPS = [
        [
            'key' => '1. Konfirmasi Pembayaran',
            'title' => 'Konfirmasi Pembayaran',
            'description' => 'Konfirmasi DP masuk dan antrean bahan kain resmi dibuka.',
        ],
        [
            'key' => '2. Desain & Validasi Mockup',
            'title' => 'Desain & Validasi Mockup',
            'description' => 'Pengecekan mock-up, tata letak logo, nomor punggung, dan size chart.',
        ],
        [
            'key' => '3. Print Sublimasi',
            'title' => 'Print Sublimasi',
            'description' => 'Pencetakan tinta sublimasi HD ke kertas transfer sesuai desain final.',
        ],
        [
            'key' => '4. Press & Cutting Pola',
            'title' => 'Press & Cutting Pola',
            'description' => 'Transfer warna ke kain dengan mesin press suhu tinggi lalu pemotongan pola presisi.',
        ],
        [
            'key' => '5. Jahit & Obras',
            'title' => 'Jahit & Obras',
            'description' => 'Penjahitan rantai dan obras benang ganda standar apparel olahraga.',
        ],
        [
            'key' => '6. Quality Control (QC)',
            'title' => 'Quality Control (QC)',
            'description' => 'Pemeriksaan kualitas jahitan, ketajaman warna, kecocokan nama, dan ukuran per jersey.',
        ],
        [
            'key' => '7. Packing & Siap Kirim',
            'title' => 'Packing & Siap Kirim',
            'description' => 'Pembersihan sisa benang, pengemasan ziplock eksklusif, pelunasan, dan pengiriman paket.',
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
                strcasecmp($raw, $step['title']) === 0
            ) {
                return $index;
            }
        }

        // Kompatibilitas mundur untuk data lama (misal: "2. Desain Final", "4. Press & Cutting")
        if (preg_match('/^([1-7])\b/', $raw, $matches)) {
            return ((int) $matches[1]) - 1;
        }

        foreach (self::PRODUCTION_STEPS as $index => $step) {
            if (str_contains(strtolower($raw), strtolower($step['title']))) {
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

    // Relasi data tracking (dipertahankan untuk kompatibilitas)
    public function trackings()
    {
        return $this->hasMany(OrderTracking::class, 'order_id');
    }
}
