<?php

namespace App\Services;

class PiiMaskingService
{
    /**
     * Bersihkan HTML/CSS, potong footer legal bank, dan samarkan data sensitif (PII)
     * sebelum dikirim ke Gemini API atau disimpan ke masked_email_snippet.
     */
    public function sanitize(string $rawHtml): string
    {
        // 1. Hapus tag <style> & <script> beserta isinya, lalu strip HTML
        $clean = preg_replace('/<(style|script)\b[^>]*>.*?<\/\1>/is', ' ', $rawHtml) ?? $rawHtml;
        $text = html_entity_decode(strip_tags($clean), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+/', ' ', $text) ?? $text;
        $text = preg_replace('/\R{2,}/', "\n", trim($text)) ?? trim($text);

        // 2. Potong disclaimer / footer legal bank & e-wallet
        $footerMarkers = [
            'PT Bank Central Asia Tbk berizin',
            'PT Bank Mandiri',
            'PT Bank Seabank Indonesia',
            'PT Dompet Anak Bangsa',
            'PT Visionet Internasional',
            'PT AirPay International Indonesia',
            'Email ini dikirim secara otomatis',
            'Mohon tidak membalas email ini',
            'Disclaimer:',
            'Copyright ©',
        ];
        foreach ($footerMarkers as $marker) {
            $pos = mb_stripos($text, $marker);
            if ($pos !== false) {
                $text = mb_substr($text, 0, $pos);
            }
        }

        // 3. Samarkan OTP / Token / PIN
        $text = preg_replace(
            '/\b(OTP|Kode(?:\s+(?:OTP|Verifikasi|Keamanan))?|Token|PIN)[:\s-]*\d{4,8}\b/i',
            '$1: [MASKED_SECRET]',
            $text
        ) ?? $text;

        // 4. Samarkan nomor kartu debit/kredit berformat spasi atau strip (sisakan 4 digit terakhir)
        $text = preg_replace(
            '/\b(?:\d{4}[-\s]){3}(\d{4})\b/',
            '****-****-****-$1',
            $text
        ) ?? $text;

        // 5. Samarkan nomor HP Indonesia (08xx / +628xx) SEBELUM pola nomor rekening
        $text = preg_replace(
            '/(?<!\d)(\+?62|0)8[1-9](?:\d[-\s]?){4,8}(\d{3})(?!\d)/',
            '${1}8****$2',
            $text
        ) ?? $text;

        // 6. Samarkan nomor rekening & Virtual Account 10-20 digit (sisakan 4 digit terakhir)
        $text = preg_replace('/\b\d{6,16}(\d{4})\b/', '****$1', $text) ?? $text;

        return trim($text);
    }
}