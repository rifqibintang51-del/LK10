<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class SecurityChecklistController extends Controller
{
    public function pdf(): Response
    {
        $pdf = Pdf::loadView('security-checklist-pdf');
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('checklist-keamanan-LK10.pdf');
    }
}
