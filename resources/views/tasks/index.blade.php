<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Minhas Tarefas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-6">
                        <a href="{{ route('tasks.create') }}" style="background-color: blue; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                            Criar Nova Tarefa
                        </a>
                    </div>
                    <h3 class="font-bold text-lg mb-4">Lista de Tarefas:</h3>

                    @if ($tasks->isEmpty())
                        <p class="text-gray-500">Ainda não tens tarefas. Clica no botão acima!</p>
                    @else
                    <ul class="list-disc pl-5">
                        @foreach ($tasks as $task)
                            <li class="mb-4 p-4 border rounded shadow-sm list-none flex justify-between items-center" style="border: 1px solid #eee; padding: 10px; margin-bottom: 10px;">
                                <div>
                                    <strong style="font-size: 1.1em;">{{ $task->title }}</strong> 
                                    <br>
                                    <span style="color: #666; font-size: 0.9em;">Status: {{ $task->status }} | Data: {{ $task->due_date }}</span>
                                </div>
                                
                                <div style="display: flex; gap: 10px;">
                                    <a href="{{ route('tasks.edit', $task) }}" 
                                       style="background-color: #f3f4f6; color: blue; padding: 5px 10px; text-decoration: none; border-radius: 4px; border: 1px solid #ddd;">
                                        Editar
                                    </a>

                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Tem a certeza que quer apagar?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                style="background-color: #fee2e2; color: red; padding: 5px 10px; border: 1px solid #ddd; border-radius: 4px; cursor: pointer;">
                                            Apagar
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>