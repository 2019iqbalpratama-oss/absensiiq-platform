<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Company;
use Illuminate\View\View;
use App\Services\BranchService;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\StoreBranchRequest;
use App\Http\Requests\UpdateBranchRequest;

class BranchController extends Controller
{
    /**
     * Branch Service
     */
    protected BranchService $branchService;

    /**
     * Constructor
     */
    public function __construct(BranchService $branchService)
    {
        $this->branchService = $branchService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $branches = Branch::with('company')
            ->latest()
            ->paginate(10);

        return view('branches.index', compact('branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $companies = Company::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('branches.create', compact('companies'));
    }

    /**
     * Store a newly created resource.
     */
    public function store(
        StoreBranchRequest $request
    ): RedirectResponse {

        $this->branchService->store(
            $request->validated()
        );

        return redirect()
            ->route('branches.index')
            ->with('success', 'Branch berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(
        Branch $branch
    ): View {

        $branch->load('company');

        return view('branches.show', compact('branch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(
        Branch $branch
    ): View {

        $companies = Company::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'branches.edit',
            compact('branch', 'companies')
        );
    }

    /**
     * Update the specified resource.
     */
    public function update(
        UpdateBranchRequest $request,
        Branch $branch
    ): RedirectResponse {

        $this->branchService->update(
            $branch,
            $request->validated()
        );

        return redirect()
            ->route('branches.index')
            ->with('success', 'Branch berhasil diperbarui.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(
        Branch $branch
    ): RedirectResponse {

        $this->branchService->destroy($branch);

        return redirect()
            ->route('branches.index')
            ->with('success', 'Branch berhasil dihapus.');
    }
}