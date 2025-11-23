<?php

namespace App\Http\Controllers\Todo;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Todo\Todo;

class TodoController 
{
    // Menampilkan daftar semua todo
   // app/Http/Controllers/TodoController.php

    public function index(Request $request)
        {
            // 1. Bangun query dasar
            $query = Todo::query();

            // 2. Pencarian (search)
            if ($request->filled('search')) {
                $query->where('task', 'like', '%'.$request->search.'%');
            }

            // 3. Filter by status is_done
            //    Misal kamu kirim lewat query param ?is_done=0 atau ?is_done=1
            if ($request->has('is_done') && in_array($request->is_done, ['0','1'], true)) {
                $query->where('is_done', $request->is_done);
            }

            // 4. Dapatkan hasil
            $todos = $query->orderBy('created_at','desc')->get();

            // 5. Kirim ke view 'todo.app' (resources/views/todo/app.blade.php)
            return view('todo.app', compact('todos'));
        }


    // Menyimpan task baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'task' => 'required|max:255',
        ]);

        // Menyimpan task ke database
        Todo::create([
            'task' => $request->task,
            'is_done' => 0, // Default statusnya belum selesai
        ]);

        return redirect()->route('todo.index')->with('success', 'Task berhasil ditambahkan!');
    }

    // Mengupdate task
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'task' => 'required|max:255',
        ]);

        // Mencari task berdasarkan ID
        $todo = Todo::findOrFail($id);
        
        // Mengupdate data task
        $todo->update([
            'task' => $request->task,
            'is_done' => $request->is_done, // Mengupdate status selesai atau belum
        ]);

        return redirect()->route('todo.index')->with('success', 'Task berhasil diperbarui!');
    }

    // Menghapus task
    public function destroy($id)
    {
        // Mencari dan menghapus task berdasarkan ID
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect()->route('todo.index')->with('success', 'Task berhasil dihapus!');
    }
}
