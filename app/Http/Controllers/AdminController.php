<?php

namespace App\Http\Controllers;

use App\Models\DataSawah;
use App\Models\Infrastruktur;
use App\Models\KabupatenKota;
use App\Models\Pemilik;
use App\Models\StatusLahan;
use App\Models\Wilayah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('admin.index', [
            'sawahList' => DataSawah::with(['pemilik', 'wilayah.kabupatenKota', 'statusLahan', 'kandidatLokasi'])->orderBy('id')->get(),
            'pemilikList' => Pemilik::orderBy('id')->get(),
            'wilayahList' => Wilayah::with('kabupatenKota')->orderBy('id')->get(),
            'statusList' => StatusLahan::orderBy('id')->get(),
            'kabupatenList' => KabupatenKota::orderBy('id')->get(),
            'infrastrukturList' => Infrastruktur::with('wilayah')->orderBy('id')->get(),
        ]);
    }

    public function storeSawah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'string', 'max:10', 'unique:data_sawah,id'],
            'nomor_persil' => ['required', 'string', 'max:50', 'unique:data_sawah,nomor_persil'],
            'pemilik_id' => ['required', 'string', 'exists:pemilik,id'],
            'wilayah_id' => ['required', 'string', 'exists:wilayah,id'],
            'status_lahan_id' => ['required', 'string', 'exists:status_lahan,id'],
            'luas_hektar' => ['required', 'numeric', 'min:0.01'],
            'jenis_sawah' => ['required', 'in:Tadah Hujan,Setengah Teknis,Irigasi Teknis'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        DataSawah::create($validated);

        return redirect()->route('admin.index')->with('success', 'Data petak sawah berhasil ditambahkan.');
    }

    public function destroySawah(DataSawah $sawah): RedirectResponse
    {
        $sawah->delete();

        return redirect()->route('admin.index')->with('success', "Petak sawah {$sawah->id} berhasil dihapus.");
    }
}
