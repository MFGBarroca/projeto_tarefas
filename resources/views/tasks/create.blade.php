<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nova Tarefa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                
                    <h3 style="font-size: 1.2em; font-weight: bold; margin-bottom: 20px;">Preencha os dados:</h3>

                    <form action="{{ route('tasks.store') }}" method="POST">
                        @csrf 

                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: bold;">Título da Tarefa:</label>
                            <input type="text" name="title" required 
                                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: bold;">Descrição:</label>
                            <textarea name="description" 
                                      style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: bold;">Data Limite:</label>
                            <input type="date" name="due_date" required 
                                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        </div>

                        <div style="margin-bottom: 15px;">
                            <label style="display: block; font-weight: bold;">Estado Atual:</label>
                            <select name="status" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                                <option value="pendente">Pendente</option>
                                <option value="em_andamento">Em Andamento</option>
                                <option value="concluida">Concluída</option>
                            </select>
                        </div>

                        <div style="margin-top: 20px;">
                            <button type="submit" 
                                    style="background-color: blue; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                                Salvar Tarefa
                            </button>
                            
                            <a href="{{ route('tasks.index') }}" style="margin-left: 15px; color: gray; text-decoration: underline;">
                                Cancelar
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>