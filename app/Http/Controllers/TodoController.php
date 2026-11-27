<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // Jendela Home: Menampilkan daftar ToDo
    public function index()
    {
        $todos = Todo::orderBy('selesai', 'asc')
                     ->orderBy('created_at', 'desc')
                     ->get();

        return view('todos.index', compact('todos'));
    }

    // Jendela Buat ToDo
    public function create()
    {
        return view('todos.create');
    }

    // Simpan ToDo baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $isSelesai = $request->has('selesai');

        Todo::create([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'selesai' => $isSelesai,
            'tanggal_selesai' => $isSelesai ? now() : null,
        ]);

        return redirect()->route('todos.index')->with('success', 'ToDo berhasil ditambahkan!');
    }

    // Ubah status selesai langsung dari halaman Home
    public function toggle(Todo $todo)
    {
        $statusBaru = !$todo->selesai;

        $todo->update([
            'selesai' => $statusBaru,
            'tanggal_selesai' => $statusBaru ? now() : null,
        ]);

        return redirect()->route('todos.index')->with('success', 'Status ToDo diperbarui!');
    }

    // Hapus ToDo
    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('todos.index')->with('success', 'ToDo berhasil dihapus.');
    }
}
