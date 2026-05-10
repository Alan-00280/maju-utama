<?php

namespace App\Http\Controllers;
use App\Models\LokasiToko;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Milon\Barcode\Facades\DNS1DFacade;

class LokasiTokoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:50',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy' => 'required|numeric',
        ]);

        LokasiToko::create([
            'nama_toko' => $request->nama_toko,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'accuracy' => $request->accuracy,
        ]);

        return redirect(route('show-daftar-toko'))->with('success', 'Lokasi toko berhasil ditambahkan.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string|exists:lokasi_toko,barcode',
            'nama_toko' => 'required|string|max:50',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy' => 'required|numeric',
        ]);

        $lokasiToko = LokasiToko::findOrFail($request->barcode);
        $lokasiToko->update([
            'nama_toko' => $request->nama_toko,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'accuracy' => $request->accuracy,
        ]);

        return redirect()->back()->with('success', 'Lokasi toko berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string|exists:lokasi_toko,barcode',
        ]);

        LokasiToko::findOrFail($request->barcode)->delete();

        return redirect()->back()->with('success', 'Lokasi toko berhasil dihapus.');
    }

    public function cetakBarcode(Request $request)
    {
        // validate
        $validated = $request->validate([
            'barcode_id' => 'required|string'
        ]);

        // generate barcode c128
        $barcodeBase64 = DNS1DFacade::getBarcodePNG(
            $validated['barcode_id'],
            'C128',
            2,
            40
        );

        $pdf = Pdf::loadView('doc.location-barcode', [
            'barcode' => $validated['barcode_id'],
            'image' => $barcodeBase64 
        ])
        ->setPaper('a4', 'landscape')
        ->setWarnings(false);

        return $pdf->stream('label.pdf');
    }

    public function getLokasiByBarcode(Request $request) 
    {
        $lokasiToko = LokasiToko::findOrFail($request->barcode);

        return response()->json([
            'data' => $lokasiToko,
            'msg' => "found lokasi toko",
            'success' => true,
            'status' => 200,
        ], 200);
    }
}
