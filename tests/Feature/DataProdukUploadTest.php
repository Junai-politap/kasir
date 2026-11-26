<?php

namespace Tests\Feature;

use App\Models\DataProduk;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class DataProdukUploadTest extends TestCase
{
    public function test_product_image_is_saved_directly_under_public_directory(): void
    {
        $publicDirectory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'kasir-public-'.Str::random(12);
        File::ensureDirectoryExists($publicDirectory);
        $this->app->usePublicPath($publicDirectory);

        try {
            $produk = new DataProduk();
            $produk->handleUploadPoto(UploadedFile::fake()->create('produk.png', 10, 'image/png'));

            $this->assertStringStartsWith('app/gambar/', $produk->gambar);
            $this->assertFileExists($publicDirectory.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $produk->gambar));
            $this->assertFileDoesNotExist(storage_path('app'.DIRECTORY_SEPARATOR.$produk->gambar));
        } finally {
            File::deleteDirectory($publicDirectory);
            $this->app->usePublicPath(base_path('public'));
        }
    }
}
