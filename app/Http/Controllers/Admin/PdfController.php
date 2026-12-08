<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function menuPdf()
    {
        $menus = Menu::all();

        $pdf = Pdf::loadView('admin.pdf.menus', compact('menus'));

        return $pdf->download('data-menu-bento-kopi.pdf');
    }
}
