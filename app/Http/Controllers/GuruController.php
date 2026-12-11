<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class GuruController extends Controller
{
    public function index(): View
    {
        $gurus = Guru::query()
            ->with('mapel')
            ->orderBy('nama_guru')
            ->get();

        return view('portofolio.data-guru', compact('gurus'));
    }

    public function create(): View
    {
        return view('portofolio.form-guru', [
            'guru' => null,
            'mapels' => Mapel::query()->orderBy('nama_mapel')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_guru' => ['required', 'string', 'max:30'],
            'nip' => ['required', 'string', 'max:18', Rule::unique('tbl_guru', 'nip')],
            'mapel' => ['required', 'string', 'max:100'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoPath = $request->file('foto')->store('guru', 'public');

        if ($photoPath === false) {
            throw new RuntimeException('Foto guru gagal disimpan.');
        }

        try {
            DB::transaction(function () use ($validated, $photoPath): void {
                $mapel = Mapel::query()->firstOrCreate([
                    'nama_mapel' => trim($validated['mapel']),
                ]);

                Guru::create([
                    'nama_guru' => $validated['nama_guru'],
                    'nip' => $validated['nip'],
                    'id_mapel' => $mapel->id_mapel,
                    'foto' => $photoPath,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($photoPath);

            throw $exception;
        }

        return redirect()->route('data_guru')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit(Guru $guru): View
    {
        return view('portofolio.form-guru', [
            'guru' => $guru,
            'mapels' => Mapel::query()->orderBy('nama_mapel')->get(),
        ]);
    }

    public function update(Request $request, Guru $guru): RedirectResponse
    {
        $validated = $request->validate([
            'nama_guru' => ['required', 'string', 'max:30'],
            'nip' => ['required', 'string', 'max:18', Rule::unique('tbl_guru', 'nip')->ignore($guru->id_guru, 'id_guru')],
            'mapel' => ['required', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $newPhotoPath = $request->file('foto')?->store('guru', 'public');

        if ($request->hasFile('foto') && $newPhotoPath === false) {
            throw new RuntimeException('Foto guru gagal disimpan.');
        }

        $oldPhotoPath = $guru->foto;

        try {
            DB::transaction(function () use ($guru, $validated, $newPhotoPath): void {
                $mapel = Mapel::query()->firstOrCreate([
                    'nama_mapel' => trim($validated['mapel']),
                ]);

                $guru->update([
                    'nama_guru' => $validated['nama_guru'],
                    'nip' => $validated['nip'],
                    'id_mapel' => $mapel->id_mapel,
                    ...($newPhotoPath !== null ? ['foto' => $newPhotoPath] : []),
                ]);
            });
        } catch (Throwable $exception) {
            if (is_string($newPhotoPath)) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $exception;
        }

        if (is_string($newPhotoPath) && str_starts_with($oldPhotoPath, 'guru/')) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('data_guru')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru): RedirectResponse
    {
        $photoPath = $guru->foto;

        DB::transaction(function () use ($guru): void {
            $guru->delete();
        });

        if (str_starts_with($photoPath, 'guru/') && ! Storage::disk('public')->delete($photoPath)) {
            report(new RuntimeException("Foto guru gagal dihapus dari penyimpanan: {$photoPath}"));

            return redirect()->route('data_guru')->with(
                'warning',
                'Data guru berhasil dihapus, tetapi foto gagal dihapus dari penyimpanan.'
            );
        }

        return redirect()->route('data_guru')->with('success', 'Data guru berhasil dihapus.');
    }
}
