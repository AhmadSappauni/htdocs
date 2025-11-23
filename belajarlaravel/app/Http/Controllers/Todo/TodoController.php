<?php

namespace App\Http\Controllers\Todo;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('todo')->orderBy('task','asc')->get();
        return view('todo.app',['data'=>$data]);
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
    public function store(Request $request)
    {
        $request->validate([
            'task'=>'required|min:3|max:25'
        ],[
            'task.required'=>'Isian task wajib diisikan',
            'task.min'=>'Minimal isian task adalah 3 karakter',
            'task.max'=>'Maksimal isian task adalah 25 karakter'
        ]);
        DB::insert('INSERT INTO todo(task, created_at, updated_at) VALUES (?, NOW(),NOW())',[
            $request->input('task')
        ]);
        return redirect()->route('todo')->with('success','Task berhasil ditambahkan');
    }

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
