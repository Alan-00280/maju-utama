<?php

namespace App\Http\Controllers;
use App\Models\LokasiToko;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct()
    {
        // $this->middleware('auth');
    }

    // ----------------------------------------
    // GUEST PAGES
    // ----------------------------------------

    public function landingPage()
    {
        return view(
            'landing',
        );
    }


    // ----------------------------------------
    // ADMINISTRATOR PAGES
    // ----------------------------------------

    public function dashboard()
    {
        $user_role_id = Session::get('user_id_role');
        return view('dashboard.index', [$user_role_id]);
    }

    public function DaftarToko()  {
        $lokasi_toko = LokasiToko::all();
        return view('dashboard.daftar-toko.index', compact('lokasi_toko'));
    }

    public function KunjunganTokoAddLocation() {
        return view('dashboard.daftar-toko.add');
    }

    // ----------------------------------------
    // SALES PAGES
    // ----------------------------------------
    public function KunjunganToko()  {
        $lokasi_toko = LokasiToko::all();
        return view('sales.kunjungan-toko.index', compact('lokasi_toko'));
    }

}
