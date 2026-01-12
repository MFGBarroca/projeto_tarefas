<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Vai buscar apenas as tarefas do utilizador logado
        $tasks = Auth::user()->tasks; 
        
        // Mostra a view 'tasks.index' e envia a lista de tarefas para lá
        return view('tasks.index', compact('tasks'));
    }

    // Mostra o formulário de criação
    public function create()
    {
        return view('tasks.create');
    }

    // Recebe os dados do formulário e grava na BD
    public function store(Request $request)
    {
        // 1. Validação dos dados (Requisito 33 do enunciado)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'status' => 'required|in:pendente,em_andamento,concluida',
        ]);

        // 2. Criar a tarefa associada ao utilizador logado
        $request->user()->tasks()->create($validated);

        // 3. Redirecionar para a lista com mensagem de sucesso
        return redirect()->route('tasks.index')->with('success', 'Tarefa criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    // 1. Mostrar o formulário de edição com os dados atuais
    public function edit(Task $task)
    {
        // Verifica se a tarefa pertence ao utilizador logado (Segurança)
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        return view('tasks.edit', compact('task'));
    }

    // 2. Atualizar os dados na base de dados
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'status' => 'required|in:pendente,em_andamento,concluida',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Tarefa atualizada!');
    }

    // 3. Apagar a tarefa
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tarefa apagada!');
    }
}
