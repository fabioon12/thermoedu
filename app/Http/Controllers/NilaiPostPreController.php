<?php

namespace App\Http\Controllers;

use App\Models\NilaiPostPre;
use Illuminate\Http\Request;

class NilaiPostPreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nilais = NilaiPostPre::all();
        return view('backend.pages.nilai.index', compact('nilais'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(NilaiPostPre $nilaiPostPre)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NilaiPostPre $nilaiPostPre)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NilaiPostPre $nilaiPostPre)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NilaiPostPre $nilaiPostPre)
    {
        //
    }
}
