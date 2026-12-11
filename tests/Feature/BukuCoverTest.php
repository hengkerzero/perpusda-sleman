<?php

use App\Models\Buku;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

test('guest cannot access buku routes', function () {
    $genre = Genre::create(['name' => 'Fiksi']);
    $buku = Buku::create([
        'judul' => 'Buku Lama',
        'harga' => 50000,
        'deskripsi' => 'Deskripsi buku lama',
        'genre_id' => $genre->id,
    ]);

    $this->get(route('buku'))->assertRedirect(route('login'));
    $this->get(route('buku.create'))->assertRedirect(route('login'));
    $this->get(route('buku.edit', $buku))->assertRedirect(route('login'));
    $this->get(route('buku.cover.download', $buku))->assertRedirect(route('login'));
});

test('user can store buku with valid genre and cover', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::create(['name' => 'Novel']);
    $file = UploadedFile::fake()->image('cover.jpg', 400, 600);

    $response = $this->post(route('buku.store'), [
        'judul' => 'Laskar Pelangi',
        'harga' => 85000,
        'deskripsi' => 'Kisah anak Belitung.',
        'genre_id' => $genre->id,
        'gambar_cover' => $file,
    ]);

    $response->assertRedirect(route('buku'));

    $buku = Buku::where('judul', 'Laskar Pelangi')->firstOrFail();
    expect($buku->genre_id)->toBe($genre->id);
    expect($buku->gambar_cover)->toStartWith('buku/cover/');
    Storage::disk('public')->assertExists($buku->gambar_cover);
});

test('store validates cover type, max size, and genre_id', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::create(['name' => 'Sejarah']);

    $invalidFile = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
    $this->post(route('buku.store'), [
        'judul' => 'Buku Salah Tipe',
        'harga' => 50000,
        'deskripsi' => 'Deskripsi',
        'genre_id' => $genre->id,
        'gambar_cover' => $invalidFile,
    ])->assertSessionHasErrors('gambar_cover');

    $oversizedFile = UploadedFile::fake()->image('besar.png')->size(2049);
    $this->post(route('buku.store'), [
        'judul' => 'Buku Terlalu Besar',
        'harga' => 50000,
        'deskripsi' => 'Deskripsi',
        'genre_id' => $genre->id,
        'gambar_cover' => $oversizedFile,
    ])->assertSessionHasErrors('gambar_cover');

    $validImage = UploadedFile::fake()->image('valid.webp');
    $this->post(route('buku.store'), [
        'judul' => 'Buku Genre Salah',
        'harga' => 50000,
        'deskripsi' => 'Deskripsi',
        'genre_id' => 99999,
        'gambar_cover' => $validImage,
    ])->assertSessionHasErrors('genre_id');
});

test('edit keeps existing cover when no new cover is uploaded and deletes old cover when replaced', function () {
    $this->actingAs(User::factory()->create());
    $genre1 = Genre::create(['name' => 'Horor']);
    $genre2 = Genre::create(['name' => 'Komedi']);

    $oldPath = UploadedFile::fake()->image('lama.jpg')->store('buku/cover', 'public');
    $buku = Buku::create([
        'judul' => 'Judul Awal',
        'harga' => 70000,
        'deskripsi' => 'Deskripsi awal',
        'genre_id' => $genre1->id,
        'gambar_cover' => $oldPath,
    ]);

    $this->get(route('buku.edit', $buku))
        ->assertOk()
        ->assertSee('value="'.$genre1->id.'" selected', false);

    // Update without new cover
    $this->put(route('buku.update', $buku), [
        'judul' => 'Judul Diubah',
        'harga' => 75000,
        'deskripsi' => 'Deskripsi diubah',
        'genre_id' => $genre2->id,
    ])->assertRedirect(route('buku'));

    $buku->refresh();
    expect($buku->genre_id)->toBe($genre2->id);
    expect($buku->gambar_cover)->toBe($oldPath);
    Storage::disk('public')->assertExists($oldPath);

    // Update with new cover
    $newFile = UploadedFile::fake()->image('baru.png');
    $this->put(route('buku.update', $buku), [
        'judul' => 'Judul Cover Baru',
        'harga' => 80000,
        'deskripsi' => 'Deskripsi baru',
        'genre_id' => $genre2->id,
        'gambar_cover' => $newFile,
    ])->assertRedirect(route('buku'));

    $buku->refresh();
    expect($buku->gambar_cover)->not->toBe($oldPath);
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($buku->gambar_cover);
});

test('buku index renders placeholder for old buku without cover and image for buku with cover', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::create(['name' => 'Sains']);

    Buku::create([
        'judul' => 'Buku Tanpa Cover',
        'harga' => 45000,
        'deskripsi' => 'Buku lama tanpa cover',
        'genre_id' => $genre->id,
        'gambar_cover' => null,
    ]);

    $coverPath = UploadedFile::fake()->image('ada.jpg')->store('buku/cover', 'public');
    Buku::create([
        'judul' => 'Buku Dengan Cover',
        'harga' => 90000,
        'deskripsi' => 'Buku baru dengan cover',
        'genre_id' => $genre->id,
        'gambar_cover' => $coverPath,
    ]);

    $this->get(route('buku'))
        ->assertOk()
        ->assertSee('Buku Tanpa Cover')
        ->assertSee('Belum ada cover')
        ->assertSee('Buku Dengan Cover')
        ->assertSee(Storage::url($coverPath));
});

test('download cover sends attachment with title-based filename and returns 404 when missing', function () {
    $this->actingAs(User::factory()->create());
    $genre = Genre::create(['name' => 'Teknologi']);

    $coverPath = UploadedFile::fake()->image('cover.png')->store('buku/cover', 'public');
    $bukuWithCover = Buku::create([
        'judul' => 'Belajar Laravel 12',
        'harga' => 100000,
        'deskripsi' => 'Panduan lengkap',
        'genre_id' => $genre->id,
        'gambar_cover' => $coverPath,
    ]);

    $bukuWithoutCover = Buku::create([
        'judul' => 'Buku Kosong',
        'harga' => 50000,
        'deskripsi' => 'Tanpa cover',
        'genre_id' => $genre->id,
        'gambar_cover' => null,
    ]);

    $bukuMissingFile = Buku::create([
        'judul' => 'File Hilang',
        'harga' => 50000,
        'deskripsi' => 'Path ada tapi file hilang',
        'genre_id' => $genre->id,
        'gambar_cover' => 'buku/cover/tidak-ada.jpg',
    ]);

    $downloadResponse = $this->get(route('buku.cover.download', $bukuWithCover));
    $downloadResponse->assertOk();
    $downloadResponse->assertHeader('content-disposition', 'attachment; filename=belajar-laravel-12.png');

    $this->get(route('buku.cover.download', $bukuWithoutCover))->assertNotFound();
    $this->get(route('buku.cover.download', $bukuMissingFile))->assertNotFound();
});
