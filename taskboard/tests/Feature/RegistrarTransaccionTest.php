<?php
use App\Models\{Comercio, User}; 
use Illuminate\Foundation\Testing\RefreshDatabase; 
use Laravel\Sanctum\Sanctum; 
use Tests\TestCase; 
  
class RegistrarTransaccionTest extends TestCase 
{ 
    use RefreshDatabase; 
  
    public function test_registra_transaccion_con_comision_de_tarjeta(): void 
    { 
        $user = User::factory()->create(); 
        $comercio = Comercio::factory()->create(['user_id' => $user->id]); 
        Sanctum::actingAs($user); 
  
        $this->postJson('/api/transacciones', [ 
            'comercio_id' => $comercio->id, 'monto' => 100, 'metodo' => 'tarjeta', 
        ])->assertCreated() 
          ->assertJsonPath('data.estado', 'Iniciada'); 
  
        $this->assertDatabaseHas('transacciones', 
            ['comercio_id' => $comercio->id, 'comision' => 3.50]); 
    } 

} 