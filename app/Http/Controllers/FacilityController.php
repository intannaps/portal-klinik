<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ProvidesPublicData;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    use ProvidesPublicData;

    public function __invoke(): View
    {
        return view('fasilitas.index', [
            'facilities' => $this->facilities(),
        ]);
    }
}
