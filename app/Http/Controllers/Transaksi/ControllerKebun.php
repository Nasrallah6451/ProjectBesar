<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ModelKebun;
use App\Models\ModelUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ControllerKebun extends Controller
{
    /**
     * Pemetaan kategori ke route prefix, judul, komoditas, dan opsi status.
     */
    private array $metaKategori = [
        'Perkebunan' => [
            'prefix' => 'kebun',
            'menu' => 'Data Kebun',
            'judul' => 'Pendataan Data Kebun',
            'subtitle' => 'Kelola data komoditas kebun (Sawit, Kelapa, Kakao, Teh, Kopi) beserta luas dan status.',
            'komoditas' => ['Sawit', 'Kelapa', 'Kakao', 'Teh', 'Kopi'],
            'status' => ['Aktif', 'Masa Tanam', 'Panen', 'Istirahat Lahan'],
        ],
        'Pertanian' => [
            'prefix' => 'pertanian',
            'menu' => 'Data Pertanian',
            'judul' => 'Pendataan Data Pertanian',
            'subtitle' => 'Kelola data komoditas pertanian (Padi, Gandum) beserta luas lahan dan status.',
            'komoditas' => ['Padi', 'Gandum'],
            'status' => ['Aktif', 'Masa Tanam', 'Panen', 'Istirahat Lahan'],
        ],
        'Peternakan' => [
            'prefix' => 'peternakan',
            'menu' => 'Data Peternakan',
            'judul' => 'Pendataan Data Peternakan',
            'subtitle' => 'Kelola data kawasan & komoditas peternakan (Sapi, Lembu, Domba, Kambing) beserta luas dan status.',
            'komoditas' => ['Sapi', 'Lembu', 'Domba', 'Kambing'],
            'status' => ['Aktif', 'Masa Pembesaran', 'Siap Panen / Jual', 'Karantina / Pemulihan'],
        ],
    ];

    private function resolveKategori(?string $kategori): string
    {
        return array_key_exists((string) $kategori, $this->metaKategori)
            ? (string) $kategori
            : 'Perkebunan';
    }

    public function index(Request $request, ?string $kategori = null): View
    {
        $kat = $this->resolveKategori($kategori ?? $request->route('kategori'));
        $meta = $this->metaKategori[$kat];

        $query = ModelKebun::with('penanggungJawab')
            ->where('kategori', $kat)
            ->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('kode_wilayah', 'like', "%{$search}%")
                    ->orWhere('nama_wilayah', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('komoditas', 'like', "%{$search}%");
            });
        }

        if ($request->filled('komoditas')) {
            $query->where('komoditas', $request->string('komoditas')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $kebuns = $query->get();

        return view('kebun.index', [
            'kebuns' => $kebuns,
            'kategoriAktif' => $kat,
            'metaKategori' => $meta,
        ]);
    }

    public function create(Request $request, ?string $kategori = null): View
    {
        $kat = $this->resolveKategori($kategori ?? $request->route('kategori'));
        $meta = $this->metaKategori[$kat];
        $petugasList = ModelUser::whereIn('role', ['admin', 'petugas'])->orderBy('name')->get();

        return view('kebun.create', [
            'petugasList' => $petugasList,
            'kategoriAktif' => $kat,
            'metaKategori' => $meta,
        ]);
    }

    public function store(Request $request, ?string $kategori = null): RedirectResponse
    {
        $kat = $this->resolveKategori($kategori ?? $request->route('kategori'));
        $meta = $this->metaKategori[$kat];
        $allowedStatus = $meta['status'];

        $validated = $request->validate([
            'kode_wilayah' => ['required', 'string', 'max:50', 'unique:kebuns,kode_wilayah'],
            'nama_wilayah' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'luas_hektar' => ['required', 'numeric', 'min:0.01'],
            'komoditas' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string', Rule::in($allowedStatus)],
            'user_id' => ['nullable', 'exists:users,id'],
            'catatan' => ['nullable', 'string'],
        ]);

        $validated['kategori'] = $kat;
        $validated['user_id'] = $validated['user_id'] ?? Auth::user()?->id;

        ModelKebun::create($validated);

        return redirect()
            ->route($meta['prefix'] . '.index')
            ->with('success', "Data {$meta['menu']} berhasil ditambahkan.");
    }

    public function edit(Request $request, int $id, ?string $kategori = null): View
    {
        $kebun = ModelKebun::findOrFail($id);
        $kat = $this->resolveKategori($kategori ?? $request->route('kategori') ?? $kebun->kategori);
        $meta = $this->metaKategori[$kat];
        $petugasList = ModelUser::whereIn('role', ['admin', 'petugas'])->orderBy('name')->get();

        return view('kebun.edit', [
            'kebun' => $kebun,
            'petugasList' => $petugasList,
            'kategoriAktif' => $kat,
            'metaKategori' => $meta,
        ]);
    }

    public function update(Request $request, int $id, ?string $kategori = null): RedirectResponse
    {
        $kebun = ModelKebun::findOrFail($id);
        $kat = $this->resolveKategori($kategori ?? $request->route('kategori') ?? $kebun->kategori);
        $meta = $this->metaKategori[$kat];
        $allowedStatus = $meta['status'];

        $validated = $request->validate([
            'kode_wilayah' => ['required', 'string', 'max:50', Rule::unique('kebuns', 'kode_wilayah')->ignore($kebun->id)],
            'nama_wilayah' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'luas_hektar' => ['required', 'numeric', 'min:0.01'],
            'komoditas' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string', Rule::in($allowedStatus)],
            'user_id' => ['nullable', 'exists:users,id'],
            'catatan' => ['nullable', 'string'],
        ]);

        $validated['kategori'] = $kat;
        $kebun->update($validated);

        return redirect()
            ->route($meta['prefix'] . '.index')
            ->with('success', "Data {$meta['menu']} berhasil diperbarui.");
    }

    public function destroy(Request $request, int $id, ?string $kategori = null): RedirectResponse
    {
        $kebun = ModelKebun::findOrFail($id);
        $kat = $this->resolveKategori($kategori ?? $request->route('kategori') ?? $kebun->kategori);
        $meta = $this->metaKategori[$kat];

        $kebun->delete();

        return redirect()
            ->route($meta['prefix'] . '.index')
            ->with('success', "Data {$meta['menu']} berhasil dihapus.");
    }
}