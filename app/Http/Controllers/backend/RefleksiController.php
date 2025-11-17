<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Refleksi;
use Illuminate\Support\Facades\Storage;

class RefleksiController extends Controller
{
    private $view;
    private $route;
    private $refleksi;

    public function __construct()
    {
        $this->view = 'backend.pages.refleksi.';
        $this->route = 'refleksi.';
        $this->refleksi = new Refleksi();
    }

    public function index()
    {
        $refleksi = $this->refleksi->all();
        return view($this->view . 'index', [
            'refleksi' => $refleksi,
        ]);
    }

    public function edit($id = null){
        $refleksi = null;

        if ($id) {
            $refleksi = $this->refleksi::findOrFail($id);
        }
        return view($this->view.'edit', [
            'refleksi' => $refleksi,
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'link' => 'required|url|max:255',
            'file' => 'nullable|file|mimes:pdf|max:5120',
        ];

        $isUpdate = $request->has('id') && !empty($request->input('id'));

        $validatedData = $request->validate($rules);

        if ($isUpdate) {
            $refleksi = $this->refleksi::findOrFail($request->input('id'));
            $message = 'Refleksi berhasil diperbarui!';
        } else {
            $refleksi = $this->refleksi;
            $message = 'Refleksi berhasil ditambahkan!';
        }

        $refleksi->title = $validatedData['title'];
        $refleksi->link = $validatedData['link'];

        if ($request->hasFile('file')) {
            $extension = $request->file('file')->getClientOriginalExtension();

            $namaRefleksiSlug = \Illuminate\Support\Str::slug($validatedData['title']); 

            $currentDate = now()->format('Y-m-d');

            $newFileName = "{$namaRefleksiSlug}_{$currentDate}.{$extension}";

            if ($isUpdate && $refleksi->file && Storage::disk('public')->exists('refleksi_files/' . $refleksi->file)) {
                Storage::disk('public')->delete('refleksi_files/' . $refleksi->file);
            }

            $filePath = $request->file('file')->storeAs('refleksi_files', $newFileName, 'public');
            $refleksi->file = $newFileName; 

        } elseif ($isUpdate && $request->has('remove_file')) {
            if ($refleksi->file && Storage::disk('public')->exists('refleksi_files/' . $refleksi->file)) {
                Storage::disk('public')->delete('refleksi_files/' . $refleksi->file);
            }
            $refleksi->file = null;
        } elseif ($isUpdate && !$request->hasFile('file')) {
            // No action needed as $refleksi->file already holds the old file name.
        } else {
            $refleksi->file = null;
        }


        $refleksi->save();

        return redirect()->route('refleksi.index')->with('success', $message);
    }

    public function single_destroy($id){
        $refleksi = $this->refleksi::findOrFail($id);
        $refleksi->delete();

        return redirect()->route($this->route . 'index');
    }
}
