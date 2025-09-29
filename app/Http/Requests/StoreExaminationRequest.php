<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Criteria;

class StoreExaminationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'petugas';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'donor.nik' => 'required|string|digits:16',
            'donor.name' => 'required|string|max:255',
            'donor.birth_date' => 'required|date|before_or_equal:today',
            'donor.gender' => 'required|in:Laki-laki,Perempuan',
            'donor.address' => 'required|string',
            'donor.phone_number' => 'required|string|max:20',
            'donor.blood_type' => 'nullable|in:A,B,AB,O',
            'donor.rhesus' => 'nullable|in:+,-,',
            'criteria' => 'required|array',
        ];

        // Add dynamic rules for criteria from the database
        $criterias = Criteria::all();
        foreach ($criterias as $criteria) {
            $rules['criteria.' . $criteria->id] = 'required';
        }

        return $rules;
    }
}
