<?php

namespace App\Http\Controllers;

use App\Models\BeneficiaryGroup;
use Illuminate\Http\Request;

class BeneficiaryGroupController extends Controller
{
    public function index()
    {
        $groups = BeneficiaryGroup::latest()->get();
        return view('beneficiary_groups.index', compact('groups'));
    }

    public function create()
    {
        return view('beneficiary_groups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        BeneficiaryGroup::create($validated);

        return redirect()->route('beneficiary-groups.index')
            ->with('success', 'Group added successfully.');
    }

    public function show(BeneficiaryGroup $beneficiaryGroup)
    {
        return view('beneficiary_groups.show', compact('beneficiaryGroup'));
    }

    public function edit(BeneficiaryGroup $beneficiaryGroup)
    {
        return view('beneficiary_groups.edit', compact('beneficiaryGroup'));
    }

    public function update(Request $request, BeneficiaryGroup $beneficiaryGroup)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);

        $beneficiaryGroup->update($validated);

        return redirect()->route('beneficiary-groups.index')
            ->with('success', 'Group updated successfully.');
    }

    public function destroy(BeneficiaryGroup $beneficiaryGroup)
    {
        $beneficiaryGroup->delete();

        return redirect()->route('beneficiary-groups.index')
            ->with('success', 'Group deleted successfully.');
    }
}