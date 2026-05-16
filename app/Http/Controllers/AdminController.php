<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EatingPattern;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = EatingPattern::with('user');

        // SEARCH
        if ($request->search) {

            $query->where(function ($q) use ($request) {

                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nim', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function ($user) use ($request) {

                        $user->where('username', 'like', '%' . $request->search . '%');

                  });
            });
        }

        // FILTER HASIL
        if ($request->hasil) {

            $query->where('label_hasil', $request->hasil);
        }

        $data = $query->latest()->get();

        // Statistik
        $total = EatingPattern::count();

        $teratur = EatingPattern::where('label_hasil', 'Teratur')->count();

        $terlewat = EatingPattern::where('label_hasil', 'Sering Terlewat')->count();

        $berantakan = EatingPattern::where('label_hasil', 'Berantakan')->count();

        return view('preview', compact(
            'data',
            'total',
            'teratur',
            'terlewat',
            'berantakan'
        ));
    }
}