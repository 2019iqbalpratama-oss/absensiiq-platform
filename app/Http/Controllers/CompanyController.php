<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use App\Services\CompanyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanyController extends Controller
{
    /**
     * Company Service
     */
    protected CompanyService $companyService;

    /**
     * Constructor
     */
    public function __construct(CompanyService $companyService)
    {
        $this->companyService = $companyService;
    }

    /**
     * Display Company List
     */
    public function index(): View
    {
        $companies = Company::latest()->paginate(10);

        return view('companies.index', compact('companies'));
    }

    /**
     * Show Create Form
     */
    public function create(): View
    {
        return view('companies.create');
    }

    /**
     * Store Company
     */
    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $this->companyService->store($request);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company berhasil ditambahkan.');
    }

    /**
     * Show Company Detail
     */
    public function show(Company $company): View
    {
        return view('companies.show', compact('company'));
    }

    /**
     * Show Edit Form
     */
    public function edit(Company $company): View
    {
        return view('companies.edit', compact('company'));
    }

    /**
     * Update Company
     */
    public function update(
        UpdateCompanyRequest $request,
        Company $company
    ): RedirectResponse {

        $this->companyService->update($company, $request);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company berhasil diperbarui.');
    }

    /**
     * Delete Company
     */
    public function destroy(Company $company): RedirectResponse
    {
        $this->companyService->destroy($company);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company berhasil dihapus.');
    }
}