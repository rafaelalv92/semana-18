<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaccion;
use App\Models\Comercio;
use Illuminate\View\View;
use App\Http\Requests\GuardarTransaccionRequest;
use Illuminate\Support\Facades\Auth;
use App\Services\TransaccionService;

class TransaccionController extends Controller
{

public function __construct(private TransaccionService $servicio) {} 
  
public function store(StoreTransaccionRequest $request) 
{ 
    $t = $this->servicio->registrar($request->user(), $request->validated()); 
    return (new TransaccionResource($t))->response()->setStatusCode(201); 
}
    public function index() 
    { 
    return Transaccion::with('comercio')->get(); 
    }

    private function autorizar(Transaccion $t): void 
{ 
    abort_unless($t->comercio->user_id === Auth::id(), 404); 
} 
  
public function edit(Transaccion $transaccion) 
{ 
    $this->autorizar($transaccion); 
    $comercios = Auth::user()->comercios()->orderBy('nombre_comercio')->get(); 
    return view('transacciones.edit', compact('transaccion', 'comercios')); 
} 

    public function create(Comercio $comercio): View 
{ 
    $comercio = Auth::user()->comercios()->orderBy('nombre_comercio')->get(); 
    return view('transacciones.create', compact('comercio')); 
}  
public function show(Transaccion $transaccion) 
    { 
    return $transaccion->load('comercios'); 
    }
}
