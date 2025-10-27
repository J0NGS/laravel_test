<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalhes do Time: {{ $team->name }}
            </h2>
            
            @auth
                @if (Auth::user()->id === $team->user_id)
                    <div class="flex space-x-2">
                        <a href="{{ route('teams.edit', $team) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500">
                            Editar Time
                        </a>
                        <form action="{{ route('teams.destroy', $team) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">
                                Deletar Time
                            </button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Elenco</h3>
                    
                    <div class="divide-y divide-gray-200">
                        @forelse ($team->players as $player)
                            <div class="py-3">
                                <p class="font-medium">{{ $player->name }} ({{ $player->age }} anos)</p>
                                <p class="text-sm text-gray-600">{{ $player->position }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500">Nenhum jogador cadastrado neste time ainda.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            @auth
                @if (Auth::user()->id === $team->user_id)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-semibold mb-4">Adicionar Novo Jogador</h3>
                            
                            <form action="{{ route('jogadores.store') }}" method="POST" class="space-y-4">
                                @csrf
                                
                                <input type="hidden" name="team_id" value="{{ $team->id }}">

                                <div>
                                    <label for="name">Nome do Jogador:</label>
                                    <input type="text" id="name" name="name" class="block mt-1 w-full" required>
                                </div>
                                
                                <div>
                                    <label for="position">Posição:</label>
                                    <input type="text" id="position" name="position" class="block mt-1 w-full" required>
                                </div>

                                <div>
                                    <label for="age">Idade:</label>
                                    <input type="number" id="age" name="age" class="block mt-1 w-full" required>
                                </div>

                                <div>
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                        Contratar Jogador
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @endauth

        </div>
    </div>
</x-app-layout>

