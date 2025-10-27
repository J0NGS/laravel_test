<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Team;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $teams = Team::with('user')->latest()->get();
        return view('teams.index', [
            'teams' => $teams,]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teams.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validação dos dados
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Criação do time associado ao usuário autenticado
        $request->user()->teams()->create($validated);

        // Redireciona para a dashboard com uma mensagem de sucesso
        return redirect()->route('dashboard')->with('status', 'Time criado com sucesso!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Team  $team)
    {
        $team->load('players');
        return view('teams.show', [
            'team' => $team,
        ]);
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
