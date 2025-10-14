<?php

namespace App\Http\Controllers;

use App\Models\FieldTripTk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GalleryController extends Controller
{
    //
    public function index(Request $request)
    {
        $kategori = $request->kategori;
        $tema = '';
        if ($kategori) {
            $data = DB::table($kategori)->get();
            $tema = $kategori;
        } else {
            $data = FieldTripTk::get();
            $tema = 'Field Trip';
        }

        $words = explode('_', $tema);
        $sentenceCaseString = '';
        foreach ($words as $word) {
            if (substr($word, -1) == 's' && $word !== 'mpls') {
                $word = substr($word, 0, -1);
            }
            $sentenceCaseString .= ucfirst($word) . ' ';
        }

        $sentenceCaseString = trim($sentenceCaseString);

        return view('tk.gallery.gallery', [
            'data' => $data,
            'tema' => $sentenceCaseString
        ]);
    }
}
