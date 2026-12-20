<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BukuController extends Controller
{
    public function index(Request $request): View
    {
        $hargaMaxRules = ['nullable', 'integer', 'min:0'];

        if ($request->filled('harga_min') && is_numeric($request->input('harga_min'))) {
            $hargaMaxRules[] = 'gte:harga_min';
        }

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'genre_id' => ['nullable', 'integer', 'exists:genres,id'],
            'harga_min' => ['nullable', 'integer', 'min:0'],
            'harga_max' => $hargaMaxRules,
        ], [
            'harga_max.gte' => 'Harga maksimum tidak boleh lebih kecil daripada harga minimum.',
        ]);

        $search = trim($filters['q'] ?? '');
        $genreId = $filters['genre_id'] ?? null;
        $hargaMin = $filters['harga_min'] ?? null;
        $hargaMax = $filters['harga_max'] ?? null;

        $bukuQuery = Buku::query()
            ->with('genre')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('judul', 'like', '%'.$search.'%')
                        ->orWhere('deskripsi', 'like', '%'.$search.'%');
                });
            })
            ->when($genreId !== null, function (Builder $query) use ($genreId): void {
                $query->where('genre_id', $genreId);
            })
            ->when($hargaMin !== null, function (Builder $query) use ($hargaMin): void {
                $query->where('harga', '>=', $hargaMin);
            })
            ->when($hargaMax !== null, function (Builder $query) use ($hargaMax): void {
                $query->where('harga', '<=', $hargaMax);
            });

        return view('buku.index', [
            'bukuList' => $bukuQuery->latest()->orderByDesc('id')->paginate(9)->withQueryString(),
            'genreList' => Genre::query()->orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'genre_id' => $genreId,
                'harga_min' => $hargaMin,
                'harga_max' => $hargaMax,
            ],
            'hasFilters' => $search !== '' || $genreId !== null || $hargaMin !== null || $hargaMax !== null,
        ]);
    }

    public function buku(Request $request): View
    {
        return $this->index($request);
    }

    public function create(): View
    {
        return view('buku.create', [
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['gambar_cover'] = $request->file('gambar_cover')->store('buku/cover', 'public');

        Buku::create($data);

        return redirect()->route('buku');
    }

    public function edit(Buku $buku): View
    {
        return view('buku.edit', [
            'buku' => $buku,
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'string', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldCover = $buku->gambar_cover;
        $newCover = null;

        if ($request->hasFile('gambar_cover')) {
            $newCover = $request->file('gambar_cover')->store('buku/cover', 'public');
            $data['gambar_cover'] = $newCover;
        } else {
            unset($data['gambar_cover']);
        }

        $buku->update($data);

        if ($newCover && $oldCover && Storage::disk('public')->exists($oldCover)) {
            Storage::disk('public')->delete($oldCover);
        }

        return redirect()->route('buku');
    }

    public function show(string $id): string
    {
        return 'Detail buku '.$id;
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        $cover = $buku->gambar_cover;

        $buku->delete();

        if ($cover && Storage::disk('public')->exists($cover)) {
            Storage::disk('public')->delete($cover);
        }

        return redirect()->route('buku');
    }

    public function downloadCover(Buku $buku): StreamedResponse
    {
        if (empty($buku->gambar_cover) || ! Storage::disk('public')->exists($buku->gambar_cover)) {
            abort(404);
        }

        $extension = pathinfo($buku->gambar_cover, PATHINFO_EXTENSION);
        $slug = Str::slug($buku->judul) ?: 'cover-buku';
        $filename = $extension ? "{$slug}.{$extension}" : $slug;

        return Storage::disk('public')->download($buku->gambar_cover, $filename);
    }
}
