<?php

namespace Tests\Unit;

use App\Services\PiiMaskingService;
use PHPUnit\Framework\TestCase;

class PiiMaskingServiceTest extends TestCase
{
    public function test_it_strips_html_trims_footer_and_masks_sensitive_pii(): void
    {
        $service = new PiiMaskingService;

        $rawHtml = '<style>body{color:red}</style>'
            .'<p>Transfer Rp 50.000 dari rek 1234567890, kartu 4532-1234-5678-9012, '
            .'HP 081234567890, Kode OTP: 654321.</p>'
            .'<p>PT Bank Central Asia Tbk berizin OJK</p>';

        $sanitized = $service->sanitize($rawHtml);

        $this->assertStringNotContainsString('<style>', $sanitized);
        $this->assertStringNotContainsString('berizin OJK', $sanitized);
        $this->assertStringNotContainsString('1234567890', $sanitized);
        $this->assertStringNotContainsString('4532-1234-5678-9012', $sanitized);
        $this->assertStringNotContainsString('081234567890', $sanitized);
        $this->assertStringNotContainsString('654321', $sanitized);

        $this->assertStringContainsString('****7890', $sanitized);
        $this->assertStringContainsString('****-****-****-9012', $sanitized);
        $this->assertStringContainsString('08****890', $sanitized);
        $this->assertStringContainsString('[MASKED_SECRET]', $sanitized);
    }
}
