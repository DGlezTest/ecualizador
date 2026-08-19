<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bug;
use App\Notifications\BugActualizadoNotification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BugController extends Controller
{
    // 1. Renderiza la vista con el formulario de registro
    public function create()
    {
        return view('bug.create');
    }

    // 2. Renderiza la matriz de bugs y maneja el filtro por proyecto
    public function index(Request $request)
    {
        $ProyectoFiltrado = $request->get('proyecto');
        $query = Bug::orderBy('id', 'desc');

        if ($ProyectoFiltrado) {
            $query->where('proyecto', $ProyectoFiltrado);
        }

        $bugs = $query->get();
        $proyectos = Bug::select('proyecto')->distinct()->pluck('proyecto');

        return view('bug.index', compact('bugs', 'proyectos', 'ProyectoFiltrado'));
    }

    // 3. Procesa y almacena el bug en la base de datos
    public function store(Request $request)
    {
        // ARREGLADO: Cambiado a 'pasos_reproducir' para alinearse con el HTML y la Base de Datos
        $request->validate([
            'proyecto' => 'required|string|max:255',
            'titulo' => 'required|string|max:255',
            'pasos_reproducir' => 'required|string',
            'link' => 'nullable|url|max:255',
            'evidencia' => 'nullable|file|mimes:jpg,jpeg,png,pdf,mp4,mov|max:51200',
            'status' => 'required|string'
        ]);

        $bug = new Bug();
        $bug->proyecto = $request->proyecto;
        $bug->titulo = $request->titulo;
        
        // ARREGLADO: Evita romper la persistencia si modulo no viene en el Request
        $bug->modulo = $request->modulo ?? 'General'; 
        
        $bug->pasos_reproducir = $request->pasos_reproducir;
        $bug->status = $request->status ?? 'Nuevo';
        $bug->link = $request->link;

        if ($request->hasFile('evidencia')) {
            $rutaArchivo = $request->file('evidencia')->store('evidencias', 'public');
            $bug->evidencia = $rutaArchivo;
        }

        $bug->save();

        return redirect()->route('bug.index')->with('success', 'Bug reportado exitosamente.');
    }

    // 4. Actualiza el status del bug de manera asíncrona
     public function update(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:Nuevo,En Proceso,Resuelto',
        ]);

        $bug = Bug::findOrFail($id);
        $estadoAnterior = $bug->status;
        $bug->status = $request->status;
        $bug->save();

        // LÓGICA DE NOTIFICACIÓN: Avisar a los demás del cambio de estado
        $mensaje = "El estado cambió de '{$estadoAnterior}' a '{$bug->status}'";
      $usuariosANotificar = User::where('id', '!=', Auth::id())->get();
    
        foreach ($usuariosANotificar as $user) {
            $user->notify(new BugActualizadoNotification($bug, $mensaje));
        }

        return response()->json([
            'success' => true,
            'status' => $bug->status,
        ]);
    }
    
}
