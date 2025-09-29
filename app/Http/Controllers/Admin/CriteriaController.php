<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CriteriaController extends Controller
{
    public function index()
    {
        $criterias = \App\Models\Criteria::with('subCriterias')->orderBy('id')->get();
        return view('admin.criteria.index', compact('criterias'));
    }

    public function updateAll(Request $request)
    {
        $validated = $request->validate([
            'weights' => 'required|array',
            'weights.*' => 'required|numeric|min:0|max:100',
        ]);

        if (array_sum($validated['weights']) != 100) {
            return back()->with('error', 'Total bobot harus 100. Saat ini totalnya adalah ' . array_sum($validated['weights']) . '.');
        }

        try {
            DB::transaction(function () use ($validated) {
                foreach ($validated['weights'] as $id => $weight) {
                    Criteria::where('id', $id)->update(['weight' => $weight]);
                }
            });
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui bobot: ' . $e->getMessage());
        }

        return redirect()->route('admin.criteria.index')->with('success', 'Bobot kriteria berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        // Logic to store new criteria or sub-criteria
    }

    public function update(Request $request, Criteria $criteria)
    {
        // Logic to update criteria or sub-criteria
    }

    public function destroy(Criteria $criteria)
    {
        // Logic to delete criteria or sub-criteria
    }
}