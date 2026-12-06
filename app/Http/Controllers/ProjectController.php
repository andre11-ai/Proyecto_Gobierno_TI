<?php

namespace App\Http\Controllers;

class ProjectController extends Controller
{
    private function baseData(): array
    {
        return config('azurecore');
    }

    public function inicio() { return view('pages.inicio', ['data' => $this->baseData()]); }
    public function nosotros() { return view('pages.nosotros', ['data' => $this->baseData()]); }
    public function estrategia() { return view('pages.estrategia', ['data' => $this->baseData()]); }
    public function negocio() { return view('pages.negocio', ['data' => $this->baseData()]); }
    public function cedula() { return view('pages.cedula', ['data' => $this->baseData()]); }
    public function seguridad() { return view('pages.seguridad', ['data' => $this->baseData()]); }
    public function continuidad() { return view('pages.continuidad', ['data' => $this->baseData()]); }

    public function descargarPdf()
    {
        $path = public_path('docs/Proyecto_Final_Gobierno_TI_AzureCore.pdf');
        if (!file_exists($path)) {
            return back()->with('error', 'Coloca el archivo Proyecto_Final_Gobierno_TI_AzureCore.pdf dentro de public/docs/ para habilitar la descarga.');
        }
        return response()->download($path, 'Proyecto_Final_Gobierno_TI_AzureCore.pdf');
    }
}
