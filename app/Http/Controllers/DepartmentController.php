<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->get();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
        ]);

        Department::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department berhasil ditambahkan.');
    }

    public function show(Department $department)
    {
        
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));

    }

   public function update(Request $request, Department $department)
{
    $request->validate([
        'name' => 'required|max:255',
        'description' => 'nullable',
    ]);

    $department->update([
        'name' => $request->name,
        'description' => $request->description,
    ]);

    return redirect()
        ->route('departments.index')
        ->with('success', 'Department berhasil diupdate.');
}

    public function destroy(Department $department)
{
    $department->delete();

    return redirect()
        ->route('departments.index')
        ->with('success', 'Department berhasil dihapus.');
}
}