<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function __invoke(): View
    {
        return view('fasilitas.index', [
            'facilities' => Facility::active()->ordered()->get(),
        ]);
    }
}
