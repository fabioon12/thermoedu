<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $user_role = auth()->user()->role;
        $siswa_count = User::where('role', 'Murid')->count();

        // Ambil data nama user dan nilai exercise
        $users = DB::table('nilai_post_pres')
        ->join('users', 'nilai_post_pres.fk_user_id', '=', 'users.id')
        ->select('users.name', 'nilai_post_pres.fk_user_id', DB::raw('SUM(nilai_post_pres.nilai_exercise) as total_nilai'))
        ->where('nilai_post_pres.type', 'postest')
        ->groupBy('nilai_post_pres.fk_user_id', 'users.name')
        ->get();

    // Konversi hasil query ke dalam array yang bisa dipakai di Blade
    $chartData = $users->map(function ($user) {
        return [
            'name' => $user->name,
            'nilai' => $user->total_nilai,
        ];
    });

        return view('backend.dashboard', compact('user_role', 'siswa_count', 'chartData'));
    }


}
