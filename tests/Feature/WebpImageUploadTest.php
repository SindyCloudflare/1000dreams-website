<?php

use App\Support\WebpImageUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

test('uploaded png and jpeg images are automatically converted to webp', function () {
    Storage::fake('public');
    Storage::fake('tmp-for-tests');

    $uploaded = UploadedFile::fake()->image('room-photo.png', 200, 150);
    $storedTmp = $uploaded->store('livewire-tmp', 'tmp-for-tests');
    $tempFile = TemporaryUploadedFile::createFromLivewire(basename($storedTmp));

    $storedPath = WebpImageUpload::store($tempFile, 'hotel/rooms');

    expect($storedPath)->toStartWith('hotel/rooms/')
        ->and($storedPath)->toEndWith('.webp');

    Storage::disk('public')->assertExists($storedPath);
});
