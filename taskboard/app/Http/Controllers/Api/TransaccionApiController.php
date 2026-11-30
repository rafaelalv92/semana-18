<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaccion;
use App\Http\Resources\TransaccionResource;
use App\Http\Requests\StoreTransaccionRequest;

class TransaccionApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) 
{ 
    $estado = $request->query('estado'); 
  
    $transacciones = Transaccion::whereHas('comercio', fn ($q) => 
            $q->where('user_id', $request->user()->id)) 
        ->when($estado, fn ($q) => $q->where('estado', $estado)) 
        ->latest() 
        ->get(); 
  
    return TransaccionResource::collection($transacciones); 
} 
  
private function autorizar(Transaccion $t): void 
{ 
    abort_unless($t->comercio->user_id === auth()->id(), 404); 
} 
  
  
    public function show(Transaccion $transaccion) 
    {
        $this->autorizar($transaccion);
    return new TransaccionResource($transaccion); 
    } 

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransaccionRequest $request) 
{ 
    $transaccion = Transaccion::create($request->validated()); 
  
    return (new TransaccionResource($transaccion)) 
        ->response() 
        ->setStatusCode(201); 
} 
  
public function destroy(Transaccion $transaccion) 
{ 
    $this->autorizar($transaccion);
    $transaccion->delete(); 
  
    return response()->noContent();   // 204 
} 

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaccion $transaccion, string $id)
    {
                $this->autorizar($transaccion);
    }
}
