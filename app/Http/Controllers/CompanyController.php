<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Models\Company;
use App\Services\CompanyService;

class CompanyController extends Controller
{
    public function __construct(
        protected CompanyService $companyService
    ) {}

    public function index()
    {
        $companies = Company::latest()->paginate(10);

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(StoreCompanyRequest $request)
    {
        $this->companyService->store(
            $request->validated()
        );

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company berhasil ditambahkan.');
    }

    public function show(Company $company)
    {
        return view('companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(
        StoreCompanyRequest $request,
        Company $company
    ) {
        $this->companyService->update(
            $company,
            $request->validated()
        );

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company berhasil diperbarui.');
    }

    public function destroy(Company $company)
    {
        $this->companyService->destroy($company);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company berhasil dihapus.');
    }
}