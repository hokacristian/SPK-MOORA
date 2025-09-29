<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function index()
    {
        $donors = \App\Models\Donor::latest()->paginate(15);
        return view('admin.donors.index', compact('donors'));
    }

    public function store(Request $request)
    {
        // Logic to store a new donor
    }

    public function show(\App\Models\Donor $donor)
    {
        $donor->load(['examinations' => function ($query) {
            $query->with('event')->latest();
        }]);
        return view('admin.donors.show', compact('donor'));
    }

    public function update(Request $request, Donor $donor)
    {
        // Logic to update a donor's data
    }

    public function destroy(Donor $donor)
    {
        // Logic to delete a donor
    }
}
