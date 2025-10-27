<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Player;
use Illuminate\Http\RedirectResponse;
class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
// 1. VALIDAÇÃO
        // Vamos validar todos os campos do formulário, incluindo o 'team_id'
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'age' => 'required|integer|min:15|max:99',
            'team_id' => 'required|integer|exists:teams,id' // <-- Garante que o time existe
        ]);

        // Precisamos verificar se o usuário logado é o DONO do time
        // para o qual ele está tentando adicionar um jogador.
        
        // Busca o time no banco
        $team = Team::findOrFail($validated['team_id']);

        // Compara o 'user_id' do time com o ID do usuário logado
        if ($request->user()->id !== $team->user_id) {
            // Se não for o dono, nega a ação.
            // abort(403) é o equivalente a "Access Denied".
            abort(403, 'AÇÃO NÃO AUTORIZADA');
        }

        // Se a validação e a autorização passaram, podemos criar.
        // Usamos o relacionamento que definimos no Model 'Team'
        // para criar um jogador já associado a ele.
        
        // $team->players()->create($validated);
        // NOTA: $validated contém 'team_id', que não está no $fillable de Player.
        // Vamos ser mais explícitos para evitar erros:
        
        Player::create([
            'team_id' => $team->id,
            'name' => $validated['name'],
            'position' => $validated['position'],
            'age' => $validated['age'],
        ]);

        // 4. REDIRECIONAMENTO
        // Devolve o usuário para a página do time de onde ele veio.
        // O helper back() faz exatamente isso.
        // 'with('status', ...)' envia uma mensagem flash de sucesso.
        return back()->with('status', 'Jogador contratado com sucesso!');    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
