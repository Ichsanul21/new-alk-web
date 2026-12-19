<?php

namespace Tests\Unit;

use App\Support\SeoDefaults;
use Tests\TestCase;

class SeoDefaultsTest extends TestCase
{
    public function test_meta_title_appends_brand_when_it_fits(): void
    {
        $this->assertSame('Dashboard Armada | Alenkosa', SeoDefaults::metaTitle('Dashboard Armada'));
    }

    public function test_meta_title_truncates_a_long_title_at_a_word_boundary(): void
    {
        $title = 'Dashboard operasional untuk memantau stok produksi dan pengiriman harian seluruh cabang';

        $result = SeoDefaults::metaTitle($title);

        $this->assertSame('Dashboard operasional untuk memantau stok produksi dan', $result);
        $this->assertLessThanOrEqual(60, mb_strlen($result));
    }

    public function test_meta_title_does_not_duplicate_the_brand(): void
    {
        $this->assertSame('Dashboard | Alenkosa', SeoDefaults::metaTitle('Dashboard | Alenkosa'));
    }

    public function test_meta_description_combines_summary_and_plain_body_within_limit(): void
    {
        $body = "## Konteks\n\n**Tim** memantau [stok](https://example.com) setiap pagi. ".str_repeat('Data operasional dikirim dari lapangan. ', 8);

        $result = SeoDefaults::metaDescription('Ringkasan proyek.', $body);

        $this->assertStringStartsWith('Ringkasan proyek. Konteks Tim memantau stok setiap pagi.', $result);
        $this->assertStringNotContainsString('##', $result);
        $this->assertStringNotContainsString('**', $result);
        $this->assertStringNotContainsString('https://', $result);
        $this->assertLessThanOrEqual(160, mb_strlen($result));
    }

    public function test_meta_description_truncates_at_a_word_boundary(): void
    {
        $result = SeoDefaults::metaDescription('Ringkasan.', str_repeat('operasional ', 20));
        $expected = 'Ringkasan. '.implode(' ', array_fill(0, 12, 'operasional'));

        $this->assertSame($expected, $result);
        $this->assertSame(154, mb_strlen($result));
    }

    public function test_meta_description_falls_back_to_body_when_summary_is_empty(): void
    {
        $this->assertSame('Isi proyek dari badan artikel.', SeoDefaults::metaDescription('', 'Isi proyek dari badan artikel.'));
    }

    public function test_fill_only_replaces_empty_values(): void
    {
        $this->assertSame('Manual', SeoDefaults::fill('Manual', 'Otomatis'));
        $this->assertSame('Otomatis', SeoDefaults::fill('   ', 'Otomatis'));
    }
}
