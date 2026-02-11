<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Producto;
use App\Models\Combo;
use App\Models\Categoria;
use App\Models\Planificador;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();
        $productos = Producto::with('categoria')->get();

        $perecibles = $productos->where('categoria.es_perecible', 1)->values();
        $noPerecibles = $productos->where('categoria.es_perecible', 0)->values();
        $comprasUrgentes = $productos->filter(fn($p) => $p->necesita_compra);

        // --- CEREBRO DE STOCK VIRTUAL ---
        $stockVirtual = $productos->pluck('stock_actual', 'id')->toArray();
        $ordenDias = ['Lunes' => 1, 'Martes' => 2, 'Miércoles' => 3, 'Jueves' => 4, 'Viernes' => 5, 'Sábado' => 6, 'Domingo' => 7];
        
        $planes = Planificador::with('combo.productos')->get()->sortBy(function($plan) use ($ordenDias) {
            return $ordenDias[$plan->dia] ?? 99;
        });

        foreach ($planes as $plan) {
            $plan->semaforo_real = 'green';
            $listaFaltantes = []; // Variable temporal para evitar error de PHP

            foreach ($plan->combo->productos as $ingrediente) {
                $id = $ingrediente->id;
                $necesario = $ingrediente->pivot->cantidad_requerida;
                $disponible = max($stockVirtual[$id] ?? 0, 0); 
                
                if ($disponible < $necesario) {
                    $plan->semaforo_real = 'red';
                    $listaFaltantes[] = [
                        'nombre' => $ingrediente->nombre,
                        'falta' => $necesario - $disponible,
                        'unidad' => $ingrediente->unidad_medida
                    ];
                }
                $stockVirtual[$id] = ($stockVirtual[$id] ?? 0) - $necesario;
            }
            // Asignamos al final
            $plan->faltantes_detalle = $listaFaltantes;
        }

        // Disponibilidad para Modal (usando stock remanente)
        $combos = Combo::with('productos')->get();
        foreach ($combos as $combo) {
            $combo->semaforo_real = 'green';
            $combo->faltantes_virtual = 0;
            foreach ($combo->productos as $ingrediente) {
                $id = $ingrediente->id;
                $necesario = $ingrediente->pivot->cantidad_requerida;
                $disponible = max($stockVirtual[$id] ?? 0, 0);
                if ($disponible < $necesario) {
                    $combo->semaforo_real = ($disponible + 1 >= $necesario) ? 'orange' : 'red';
                    $combo->faltantes_virtual++;
                }
            }
        }

        $planificacion = $planes->groupBy('dia');

        return view('inventario', compact(
            'perecibles', 'noPerecibles', 'comprasUrgentes', 
            'combos', 'productos', 'categorias', 'planificacion'
        ));
    }

    // --- PRODUCTOS ---
    public function store(Request $request) {
        $request->validate(['nombre'=>'required', 'categoria_id'=>'required', 'stock_minimo'=>'required', 'unidad_medida'=>'required']);
        Producto::create($request->all() + ['stock_actual' => 0]);
        return back()->with('tab', 'ajustes');
    }
    public function updateAllMinimos(Request $request) {
        foreach ($request->input('minimos', []) as $id => $val) Producto::where('id', $id)->update(['stock_minimo' => $val]);
        return back()->with('tab', 'ajustes');
    }
    public function destroy($id) {
        Producto::destroy($id);
        if(request()->wantsJson()) return response()->json(['success'=>true]);
        return back()->with('tab', 'ajustes');
    }

    // --- RECETAS ---
    public function storeCombo(Request $request) {
        $this->guardarReceta($request, new Combo());
        return back()->with('tab', 'combos');
    }
    public function updateCombo(Request $request, $id) {
        $combo = Combo::findOrFail($id);
        $combo->productos()->detach();
        $this->guardarReceta($request, $combo);
        return back()->with('tab', 'combos');
    }
    private function guardarReceta($request, $combo) {
        $request->validate(['nombre'=>'required', 'tipo'=>'required', 'ingredientes'=>'required|array']);
        $combo->fill($request->only('nombre', 'tipo', 'descripcion'))->save();
        foreach ($request->ingredientes as $ing) {
            $combo->productos()->attach($ing['id'], ['cantidad_requerida' => $ing['cantidad']]);
        }
    }
    public function destroyCombo($id) {
        $combo = Combo::findOrFail($id);
        $combo->productos()->detach();
        $combo->delete();
        return back()->with('tab', 'combos');
    }

    // --- PLANIFICADOR ---
    public function storePlan(Request $request) {
        Planificador::create($request->all());
        return back()->with('tab', 'planificador');
    }
    public function destroyPlan($id) {
        Planificador::destroy($id);
        if(request()->wantsJson()) return response()->json(['success'=>true]);
        return back()->with('tab', 'planificador');
    }


    // AGREGAR ESTO AL FINAL DEL CONTROLADOR
    public function adjustStock(Request $request, $id)
    {
        $producto = Producto::find($id);
        if ($producto) {
            // Validamos que no baje de 0
            $nuevoStock = $producto->stock_actual + $request->cantidad;
            if ($nuevoStock < 0) $nuevoStock = 0;
            
            $producto->stock_actual = $nuevoStock;
            $producto->save();
        }
        
        return response()->json(['success' => true, 'nuevo_stock' => $producto->stock_actual]);
    }







}