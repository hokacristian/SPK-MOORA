<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Donor;
use App\Models\Examination;
use App\Models\ExaminationDetail;
use App\Models\Criteria;
use App\Models\SubCriteria;
use App\Http\Requests\StoreExaminationRequest;
use App\Services\MooraCalculationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExaminationController extends Controller
{
    public function create(Event $event)
    {
        $criterias = Criteria::with('subCriterias')->orderBy('id')->get();
        return view('petugas.examinations.create', compact('event', 'criterias'));
    }

    public function store(StoreExaminationRequest $request, Event $event)
    {
        $validated = $request->validated();

        try {
            $examination = DB::transaction(function () use ($validated, $event) {
                // 1. Find or Create Donor
                $donor = Donor::firstOrCreate(
                    ['nik' => $validated['donor']['nik']],
                    $validated['donor']
                );

                // 2. Create Examination Record
                $examination = Examination::create([
                    'event_id' => $event->id,
                    'donor_id' => $donor->id,
                    'petugas_id' => Auth::id(),
                    'examination_date' => now(),
                ]);

                // 3. Prepare data for MOORA and create ExaminationDetails
                $mooraInput = [];
                $criteriaData = Criteria::with('subCriterias')->get()->keyBy('id');

                foreach ($validated['criteria'] as $criteriaId => $value) {
                    $criteria = $criteriaData[$criteriaId];
                    $numericalValue = 0;
                    $subCriteriaId = null;

                    if ($criteria->subCriterias->isNotEmpty()) {
                        $subCriteria = SubCriteria::find($value);
                        if ($subCriteria) {
                            $numericalValue = $subCriteria->value;
                            $subCriteriaId = $subCriteria->id;
                        }
                    } else {
                        $numericalValue = (float) $value;
                    }
                    
                    if ($criteria->code === 'C5') { // Umur
                        $numericalValue = Carbon::parse($donor->birth_date)->age;
                    }

                    ExaminationDetail::create([
                        'examination_id' => $examination->id,
                        'criteria_id' => $criteriaId,
                        'sub_criteria_id' => $subCriteriaId,
                        'value' => $numericalValue, // Store the processed numerical value
                    ]);

                    $mooraInput[$criteria->code] = $numericalValue;
                }

                // 4. Calculate with Service
                $mooraService = new MooraCalculationService();
                $result = $mooraService->calculate($mooraInput);

                // 5. Update Examination with result
                $examination->update([
                    'final_score' => $result['score'],
                    'status' => $result['status'],
                ]);

                return $examination;
            });

            // 6. Redirect to result page
            return redirect()->route('petugas.examinations.show', $examination->id)
                             ->with('success', 'Pemeriksaan berhasil diproses!');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memproses data: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Examination $examination)
    {
        $examination->load('donor', 'event', 'details.criteria');
        return view('petugas.examinations.show', compact('examination'));
    }
}