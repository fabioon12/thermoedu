<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Praktikum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PraktikumController extends Controller
{
    private $view;
    private $route;
    private $praktikum;

    public function __construct()
    {
        $this->view = 'backend.pages.praktikum.';
        $this->route = 'praktikum.';
        $this->praktikum = new Praktikum();
    }

    public function index(){
        $praktikum = $this->praktikum->all();
        return view($this->view . 'index', [
            'praktikum' => $praktikum,
        ]);
    }

    public function edit($id = null){
        $praktikum = null;

        if ($id) {
            $praktikum = $this->praktikum::findOrFail($id);
        }
        return view($this->view.'edit', [
            'praktikum' => $praktikum,
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'nama_praktikum' => 'required|string|max:255',
            'link' => 'required|url|max:255',
            'file' => 'nullable|file|mimes:pdf|max:5120',
        ];

        $isUpdate = $request->has('id') && !empty($request->input('id'));

        $validatedData = $request->validate($rules);

        if ($isUpdate) {
            $praktikum = Praktikum::findOrFail($request->input('id'));
            $message = 'Praktikum berhasil diperbarui!';
        } else {
            $praktikum = new Praktikum();
            $message = 'Praktikum berhasil ditambahkan!';
        }

        $praktikum->nama_praktikum = $validatedData['nama_praktikum'];
        $praktikum->link = $validatedData['link'];

        if ($request->hasFile('file')) {
            $extension = $request->file('file')->getClientOriginalExtension();

            $namaPraktikumSlug = \Illuminate\Support\Str::slug($validatedData['nama_praktikum']); 

            $currentDate = now()->format('Y-m-d');

            $newFileName = "{$namaPraktikumSlug}_{$currentDate}.{$extension}";

            if ($isUpdate && $praktikum->file && Storage::disk('public')->exists('praktikum_files/' . $praktikum->file)) {
                Storage::disk('public')->delete('praktikum_files/' . $praktikum->file);
            }

            $filePath = $request->file('file')->storeAs('praktikum_files', $newFileName, 'public');
            $praktikum->file = $newFileName; 

        } elseif ($isUpdate && $request->has('remove_file')) {
            if ($praktikum->file && Storage::disk('public')->exists('praktikum_files/' . $praktikum->file)) {
                Storage::disk('public')->delete('praktikum_files/' . $praktikum->file);
            }
            $praktikum->file = null;
        } elseif ($isUpdate && !$request->hasFile('file')) {
            // No action needed as $praktikum->file already holds the old file name.
        } else {
            $praktikum->file = null;
        }


        $praktikum->save();

        return redirect()->route('praktikum.index')->with('success', $message);
    }

    public function single_destroy($id){
        $praktikum = $this->praktikum::findOrFail($id);
        $praktikum->delete();

        return redirect()->route($this->route . 'index');
    }
}
