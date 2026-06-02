<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::where('user_id', Auth::id());

        // Filter berdasarkan status
        if ($request->has('filter')) {
            if ($request->filter == 'pending') {
                $query->where('status', 'pending');
            } elseif ($request->filter == 'selesai') {
                $query->where('status', 'selesai');
            }
        }

        // Filter berdasarkan prioritas
        if ($request->has('prioritas') && $request->prioritas != '') {
            $query->where('prioritas', $request->prioritas);
        }

        // Filter berdasarkan mata pelajaran
        if ($request->has('mapel') && $request->mapel != '') {
            $query->where('mata_pelajaran', 'like', '%' . $request->mapel . '%');
        }

        $tasks = $query->orderByRaw("FIELD(prioritas, 'tinggi', 'sedang', 'rendah')")
                       ->orderBy('deadline')
                       ->get();
        
        // Ambil daftar mata pelajaran unik untuk filter
        $mapelList = Task::where('user_id', Auth::id())
                         ->whereNotNull('mata_pelajaran')
                         ->distinct()
                         ->pluck('mata_pelajaran');
        
        return view('tasks.index', compact('tasks', 'mapelList'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tugas' => 'required|min:3',
            'mata_pelajaran' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'kategori' => 'nullable|string|max:50',
            'deadline' => 'required|date',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:2048' // max 2MB
        ]);

        $data = [
            'user_id' => Auth::id(),
            'nama_tugas' => $request->nama_tugas,
            'mata_pelajaran' => $request->mata_pelajaran,
            'deskripsi' => $request->deskripsi,
            'prioritas' => $request->prioritas,
            'kategori' => $request->kategori,
            'deadline' => $request->deadline,
            'status' => 'pending'
        ];

        // Handle upload lampiran
        if ($request->hasFile('lampiran')) {
            $path = $request->file('lampiran')->store('lampiran-tugas', 'public');
            $data['lampiran'] = $path;
        }

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'nama_tugas' => 'required|min:3',
            'mata_pelajaran' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'kategori' => 'nullable|string|max:50',
            'deadline' => 'required|date',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:2048'
        ]);

        $data = [
            'nama_tugas' => $request->nama_tugas,
            'mata_pelajaran' => $request->mata_pelajaran,
            'deskripsi' => $request->deskripsi,
            'prioritas' => $request->prioritas,
            'kategori' => $request->kategori,
            'deadline' => $request->deadline,
            'status' => $request->status ?? $task->status
        ];

        // Handle upload lampiran baru
        if ($request->hasFile('lampiran')) {
            // Hapus lampiran lama jika ada
            if ($task->lampiran) {
                Storage::disk('public')->delete($task->lampiran);
            }
            $path = $request->file('lampiran')->store('lampiran-tugas', 'public');
            $data['lampiran'] = $path;
        }

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diupdate!');
    }

    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        // Hapus file lampiran jika ada
        if ($task->lampiran) {
            Storage::disk('public')->delete($task->lampiran);
        }

        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus!');
    }

    public function toggleStatus(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->update([
            'status' => $task->status == 'pending' ? 'selesai' : 'pending'
        ]);

        return redirect()->route('tasks.index')->with('success', 'Status tugas berhasil diubah!');
    }

    public function downloadLampiran(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$task->lampiran) {
            return redirect()->back()->with('error', 'Lampiran tidak ditemukan!');
        }

        // Alternatif menggunakan response()->download()
        $path = storage_path('app/public/' . $task->lampiran);
        return response()->download($path);
    }
}