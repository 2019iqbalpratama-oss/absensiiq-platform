<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $positions = Position::with('department')->latest()->get();

        return view('positions.index', compact('positions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::orderBy('name')->get();

        return view('positions.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|max:255',
            'description' => 'nullable',
        ]);

        Position::create($request->all());

        return redirect()
            ->route('positions.index')
            ->with('success', 'Position berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Position $position)
    {
        $departments = Department::orderBy('name')->get();

        return view('positions.edit', compact('position', 'departments'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, Position $position)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|max:255',
            'description' => 'nullable',
        ]);

        $position->update($request->all());

        return redirect()
            ->route('positions.index')
            ->with('success', 'Position berhasil diperbarui.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(Position $position)
    {
        $position->delete();

        return redirect()
            ->route('positions.index')
            ->with('success', 'Position berhasil dihapus.');
    }
}