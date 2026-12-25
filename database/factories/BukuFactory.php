<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->randomElement([
                'Langit di Ujung Kota',
                'Jejak di Pulau Selatan',
                'Malam Tanpa Bintang',
                'Pulang Sebelum Pagi',
                'Rahasia di Balik Pintu',
                'Perjalanan Terakhir',
                'Satu Hari di Yogyakarta',
                'Cahaya dari Utara',
                'Misi di Tengah Hutan',
                'Musim Hujan Terakhir',
                'Suara dari Masa Lalu',
                'Rumah di Tepi Laut',
                'Catatan dari Pesisir',
                'Peta Menuju Puncak',
                'Surat untuk Ibu',
                'Kota yang Terlupakan',
                'Di Antara Dua Dunia',
                'Hari Ketika Hujan Berhenti',
                'Penjaga Mercusuar',
                'Kisah di Rumah Nenek',
            ]),
            'harga' => fake()->numberBetween(5, 50) * 5000,
            'deskripsi' => fake()->randomElement([
                'Seorang jurnalis kembali ke kampung halamannya untuk menyelidiki hilangnya seorang sahabat lama.',
                'Sekelompok teman bekerja sama melewati perjalanan panjang yang mengubah cara mereka memandang keluarga.',
                'Seorang penjaga perpustakaan menemukan catatan lama yang menghubungkan kejadian hari ini dengan rahasia masa lalu.',
                'Dua saudara berusaha menyelamatkan rumah keluarga sambil berdamai dengan perbedaan mereka.',
                'Seorang peneliti muda memimpin ekspedisi untuk memahami sejarah tersembunyi di sebuah pulau terpencil.',
                'Seorang anak dan kakeknya menempuh perjalanan untuk memenuhi janji yang tertunda bertahun-tahun.',
            ]),
            'genre_id' => Genre::query()->inRandomOrder()->value('id') ?? Genre::factory(),
            'gambar_cover' => null,
        ];
    }

    public function tanpaCover(): static
    {
        return $this->state(fn (array $attributes) => [
            'gambar_cover' => null,
        ]);
    }
}
