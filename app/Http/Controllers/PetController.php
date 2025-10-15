<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PetController extends Controller
{
    public function create()
    {
        return Inertia::render('Pets/AddPet');
    }
    public function store(Request $request)
    {
        // validación…
        Auth::user()->pets()->create($request->all());
        return redirect()->route('pets.dashboard')
            ->with('success', 'Mascota registrada exitosamente.');
    }

    

    public function destroy(Pet $pet)
    {
        try {
            $pet->delete();

            return redirect()->back()->with('success', 'Mascota eliminada correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors([
                'error' => 'Error al eliminar la mascota: ' . $e->getMessage(),
            ]);
        }
    }


    // ← Este es el nuevo método
    public function index(Request $request)
    {
        // Devuelve un JSON con todas las mascotas del usuario
        return response()->json(
            Auth::user()->pets()->get()
        );
    }

    // (opcional) si no lo tienes, define el método que renderiza el dashboard
    public function dashboard()
    {
        return Inertia::render('Pets/Dashboard');
    }
}
