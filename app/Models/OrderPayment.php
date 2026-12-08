<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class OrderPayment extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'order_id',
        'gateway',
        'payment_method',
        'transaction_id',
        'status',
        'amount',
        'proof_fallback_url',
        'paid_at',
        'expires_at',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'status' => PaymentStatus::class,
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'payload' => 'array',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('proof')->singleFile();
    }

    public function proofUrl(): ?string
    {
        return $this->getFirstMediaUrl('proof') ?: $this->proof_fallback_url;
    }

    public function methodLabel(): string
    {
        return match ($this->payment_method) {
            'qris', 'mock_qris' => 'QRIS',
            'va_bca' => 'BCA Virtual Account',
            'va_briva' => 'BRI Virtual Account (BRIVA)',
            'va_mandiri' => 'Mandiri Virtual Account',
            'va_bni' => 'BNI Virtual Account',
            'mock_bank_transfer', 'bca_transfer', 'mandiri_transfer' => 'Transfer Bank',
            default => $this->payment_method ?: '-',
        };
    }

    public function isQris(): bool
    {
        return in_array($this->payment_method, ['qris', 'mock_qris'], true);
    }

    public function isVirtualAccount(): bool
    {
        return str_starts_with((string) $this->payment_method, 'va_');
    }

    public function vaNumber(): ?string
    {
        $va = $this->payload['va_number'] ?? null;

        return is_string($va) && $va !== '' ? $va : null;
    }

    public function formattedVaNumber(): ?string
    {
        $va = $this->vaNumber();
        if ($va === null) {
            return null;
        }

        return trim(chunk_split($va, 4, ' '));
    }

    public function bankCode(): ?string
    {
        $code = $this->payload['bank_code'] ?? null;
        if (is_string($code) && $code !== '') {
            return $code;
        }

        return match ($this->payment_method) {
            'va_bca' => 'BCA',
            'va_briva' => 'BRI',
            'va_mandiri' => 'MANDIRI',
            'va_bni' => 'BNI',
            default => null,
        };
    }

    public function bankName(): string
    {
        $name = $this->payload['bank_name'] ?? null;

        return is_string($name) && $name !== '' ? $name : $this->methodLabel();
    }

    /**
     * @return list<array{title: string, steps: list<string>}>
     */
    public function paymentInstructions(): array
    {
        if ($this->isQris()) {
            return [
                [
                    'title' => 'Aplikasi m-Banking atau Dompet Digital',
                    'steps' => [
                        'Buka aplikasi mobile banking atau dompet digital (BCA Mobile, Livin\', BRImo, GoPay, OVO, DANA, atau ShopeePay)',
                        'Pilih menu Scan / Bayar QRIS lalu arahkan kamera ke kode QR di atas',
                        'Periksa nama merchant PT Reloo Marketplace Indonesia dan nominal tagihan',
                        'Konfirmasi transaksi dan masukkan PIN pembayaran Anda',
                    ],
                ],
            ];
        }

        return match ($this->payment_method) {
            'va_bca' => [
                [
                    'title' => 'myBCA / BCA Mobile (m-BCA)',
                    'steps' => [
                        'Buka aplikasi BCA Mobile dan pilih menu m-BCA',
                        'Pilih m-Transfer lalu tekan BCA Virtual Account',
                        'Masukkan nomor Virtual Account di atas dan tekan OK',
                        'Periksa detail tagihan PT Reloo Marketplace Indonesia lalu masukkan PIN m-BCA',
                    ],
                ],
                [
                    'title' => 'ATM BCA',
                    'steps' => [
                        'Masukkan kartu ATM BCA dan PIN Anda',
                        'Pilih Transaksi Lainnya > Transfer > Ke Rekening BCA Virtual Account',
                        'Masukkan nomor Virtual Account lalu konfirmasi nominal pembayaran',
                    ],
                ],
            ],
            'va_briva' => [
                [
                    'title' => 'BRImo (BRI Mobile)',
                    'steps' => [
                        'Login ke aplikasi BRImo lalu pilih menu BRIVA',
                        'Tekan Pembayaran Baru dan masukkan nomor BRIVA di atas',
                        'Periksa nama penerima dan total nominal lalu tekan Bayar',
                        'Masukkan PIN BRImo Anda untuk menyelesaikan transaksi',
                    ],
                ],
                [
                    'title' => 'ATM BRI',
                    'steps' => [
                        'Masukkan kartu ATM BRI dan PIN Anda',
                        'Pilih Transaksi Lain > Pembayaran > Lainnya > BRIVA',
                        'Masukkan nomor BRIVA dan ikuti petunjuk konfirmasi di layar',
                    ],
                ],
            ],
            'va_mandiri' => [
                [
                    'title' => 'Livin\' by Mandiri',
                    'steps' => [
                        'Buka aplikasi Livin\' by Mandiri dan pilih menu Bayar',
                        'Cari penyedia jasa Reloo atau masukkan nomor Virtual Account Mandiri',
                        'Verifikasi nominal tagihan lalu tekan Lanjut Bayar',
                        'Masukkan PIN Livin\' Anda untuk menyelesaikan pembayaran',
                    ],
                ],
                [
                    'title' => 'ATM Mandiri',
                    'steps' => [
                        'Masukkan kartu ATM Mandiri dan PIN Anda',
                        'Pilih Bayar/Beli > Lainnya > Multi Payment',
                        'Masukkan nomor Virtual Account dan konfirmasi transaksi',
                    ],
                ],
            ],
            'va_bni' => [
                [
                    'title' => 'BNI Mobile Banking / wondr by BNI',
                    'steps' => [
                        'Masuk ke aplikasi BNI Mobile Banking dan pilih Transfer',
                        'Pilih Virtual Account Billing lalu masukkan nomor VA di atas',
                        'Periksa informasi tagihan dan masukkan Password Transaksi Anda',
                    ],
                ],
                [
                    'title' => 'ATM BNI',
                    'steps' => [
                        'Masukkan kartu ATM BNI dan PIN Anda',
                        'Pilih Menu Lain > Transfer > Rekening Tabungan > Virtual Account Billing',
                        'Masukkan nomor Virtual Account dan konfirmasi pembayaran',
                    ],
                ],
            ],
            default => [],
        };
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
