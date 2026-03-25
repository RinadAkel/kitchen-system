<?php

namespace App\Http\Controllers;

use App\Models\CenterDistribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CenterDistributionController extends Controller
{
    public function index()
    {
        $centerDistributions = CenterDistribution::latest()->get();

        return view('center_distributions.index', compact('centerDistributions'));
    }

    public function create()
    {
        return view('center_distributions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'center' => 'required|string|max:255',
            'item' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'size' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();

        CenterDistribution::create($validated);

        return redirect()->route('center-distributions.index')
            ->with('success', 'Center distribution added successfully.');
    }

    public function show(CenterDistribution $centerDistribution)
    {
        return view('center_distributions.show', compact('centerDistribution'));
    }

    public function edit(CenterDistribution $centerDistribution)
    {
        return view('center_distributions.edit', compact('centerDistribution'));
    }

    public function update(Request $request, CenterDistribution $centerDistribution)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'center' => 'required|string|max:255',
            'item' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.01',
            'size' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:255',
        ]);

        $centerDistribution->update($validated);

        return redirect()->route('center-distributions.index')
            ->with('success', 'Center distribution updated successfully.');
    }

    public function destroy(CenterDistribution $centerDistribution)
    {
        $centerDistribution->delete();

        return redirect()->route('center-distributions.index')
            ->with('success', 'Center distribution deleted successfully.');
    }
}