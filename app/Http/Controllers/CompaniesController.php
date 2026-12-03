<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Requests\StoreCompanyRequest;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CompaniesController extends Controller
{
    public function index()
    {
        addJavascriptFile('resources/js/pages/companies/Companies.js');
        return view('pages.companies.index');
    }

    public function listado(Request $request)
    {
        $companies = Company::query();
        return \DataTables::eloquent($companies)
            ->toJson();
    }

    public function modal(?Company $company = null)
    {
        try {
            $response = [
                'status' => true,
                'message' => 'Modal cargado correctamente',
                'data' => [
                    'view' => view('pages.companies.modals.form', compact('company'))->render(),
                    'modal_id' => '#modal_company'
                ]
            ];
            return response()->json($response);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error al cargar el modal',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreCompanyRequest $request)
    {
        try {
            $validateData = $request->validated();
            $validateData['slug'] = Str::slug($validateData['name']);
            $validateData['requires_confirmation'] = $request->boolean('requires_confirmation');
            $validateData['allow_recurring'] = $request->boolean('allow_recurring');
            $company = Company::create($validateData);
            return response()->json([
                'status' => true,
                'message' => 'Compañia guardada correctamente',
                'data' => $company
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error al guardar la compañia',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function update(Company $company, UpdateCompanyRequest $request)
    {
        try {
            $validateData = $request->validated();
            $validateData['slug'] = Str::slug($validateData['name']);
            $validateData['requires_confirmation'] = $request->boolean('requires_confirmation');
            $validateData['allow_recurring'] = $request->boolean('allow_recurring');
            $company->update($validateData);
            return response()->json([
                'status' => true,
                'message' => 'Compañía actualizada correctamente',
                'data' => $company
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error al actualizar la compañía',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function updateStatus(Company $company)
    {
        try {
            $company->update(['is_active' => !$company->is_active]);
            return response()->json([
                'status' => true,
                'message' => 'Estado de la compañia actualizada correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false, 
                'message' => 'Error al actualizar el estado de la Compañia'
            ]);
        }
    }
}
