<?php

namespace Tests\Feature;

use App\Support\ImagePipeline;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImagePipelineTest extends TestCase
{
    public function test_it_stores_a_webp_cover_with_variants(): void
    {
        Storage::fake('assets');

        $file = UploadedFile::fake()->image('cover.png', 1600, 900);

        $result = ImagePipeline::store($file, 'covers');

        $this->assertStringEndsWith('.webp', $result['path']);
        $this->assertSame(1600, $result['width']);
        $this->assertSame(900, $result['height']);
        $this->assertTrue(Storage::disk('assets')->exists($result['path']));
        $this->assertTrue(Storage::disk('assets')->exists('covers/'.basename($result['path'], '.webp').'-640.webp'));
        $this->assertTrue(Storage::disk('assets')->exists('covers/'.basename($result['path'], '.webp').'-1280.webp'));

        ImagePipeline::delete($result['path']);

        $this->assertFalse(Storage::disk('assets')->exists($result['path']));
    }
}
