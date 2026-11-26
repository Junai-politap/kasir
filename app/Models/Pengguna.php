<?php

namespace App\Models;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Pengguna extends Model
{
    protected $table = 'pengguna';

    public function handleUploadPoto(?UploadedFile $poto): void
    {
        if ($poto === null) {
            return;
        }

        $destination = 'public/app/pengguna';
        $directory = public_path($destination);
        $filename = time().'-'.Str::random(5).'.'.$poto->extension();

        File::ensureDirectoryExists($directory);
        $poto->move($directory, $filename);

        $this->handleDeletePoto();
        $this->poto = $destination.'/'.$filename;
    }

    public function handleDeletePoto(): void
    {
        if ($this->poto && str_starts_with($this->poto, 'public/app/pengguna/')) {
            File::delete(public_path($this->poto));
        }
    }
}
