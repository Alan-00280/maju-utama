<?php

namespace App\Http\Controllers;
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

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function dashboard()
    {
        $user_role_id = Session::get('user_id_role');
        if ($user_role_id == 1) {
            return view('dashboard.index', [

            ]);
        }
        // } elseif ($user_role_id == 3) {
        //     return view(
        //         'vendor.index-dashboard',
        //         [

        //         ]
        //     );
        // }
        return view('home');
    }

    
}
