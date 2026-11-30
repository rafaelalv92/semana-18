<?php 
  
namespace App\Services; 
  
use App\Models\{Transaccion, User}; 
use Illuminate\Support\Facades\{DB, Log}; 
  
class TransaccionService 
{ 
    public function registrar(User $usuario, array $datos): Transaccion 
    { 
         $comercio = $usuario->comercios()->findOrFail($datos['comercio_id']); 
        $comision = $datos['metodo'] === 'tarjeta' 
            ? round($datos['monto'] * 0.035, 2) : 1.50;   // Lab 5 lo mejora 
  
        $t = DB::transaction(function () use ($comercio, $datos, $comision) { 
            $t = $comercio->transacciones()->create([ 
                'monto' => $datos['monto'], 'metodo' => $datos['metodo'], 
                'comision' => $comision, 'estado' => 'Iniciada', 
            ]); 
            $t->eventos()->create(['tipo' => 'creada']); 
            return $t; 
        }); 
  
        Log::info("Transacción {$t->id} registrada"); 
        return $t;  
    } 
} 