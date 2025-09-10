<?php

namespace App\Http\Controllers\Api;

use App\Models\Notes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class notesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response() -> json(Notes::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $notes = Notes::create($request -> all());
        return response() -> json($notes, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response() -> json(Notes::findOrfail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $notes = Notes::findOrfail($id);
        $notes -> update($request -> all());
        return response() -> json($notes);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Notes::destroy($id);
        return response() -> json(null, 204);
    }
}
