<?php

namespace App\Services;

use App\Models\Criteria;
use Illuminate\Support\Collection;

class MooraCalculationService
{
    protected Collection $criteria;
    protected array $decisionMatrix = [];
    protected array $normalizedMatrix = [];

    public function __construct()
    {
        // We can cache this later for better performance
        $this->criteria = Criteria::all();
    }

    /**
     * Calculate the MOORA result for a given set of examination values.
     *
     * @param array $examinationValues Example: ['C1' => 3, 'C2' => 4, ...]
     * @return array Example: ['score' => 0.446, 'status' => 'Layak']
     */
    public function calculate(array $examinationValues): array
    {
        // The service is designed to calculate for one donor at a time.
        // The structure can be extended for multiple alternatives if needed.

        // 1. Build the decision matrix (for a single alternative)
        $this->buildDecisionMatrix($examinationValues);

        // 2. Normalize the matrix
        // This step requires a reference matrix of all donors in the same event,
        // or a predefined reference. For now, we'll placeholder the logic.
        // In a real scenario, you'd calculate the divisor (sqrt(sum(x_ij^2))) 
        // across all participants of an event.
        $this->normalizeMatrix();

        // 3. Calculate Optimised Value (Yi)
        $score = $this->calculateOptimizedValue();

        // 4. Determine final status
        $status = $this->determineStatus($score);

        return [
            'score' => $score,
            'status' => $status,
        ];
    }

    private function buildDecisionMatrix(array $values): void
    {
        $matrixRow = [];
        foreach ($this->criteria as $criterion) {
            $matrixRow[$criterion->code] = $values[$criterion->code] ?? 0;
        }
        $this->decisionMatrix[] = $matrixRow;
    }

    private function normalizeMatrix(): void
    {
        // Placeholder: Normalization logic needs a dataset reference.
        // For now, we'll assume a simplified normalization or direct use of values.
        // This is a critical part that needs to be implemented with real data flow.
        $this->normalizedMatrix = $this->decisionMatrix; // Simplified for now
    }

    private function calculateOptimizedValue(): float
    {
        $maxValues = 0;
        $minValues = 0;

        // Assuming a single alternative in the matrix
        $alternative = $this->normalizedMatrix[0];

        foreach ($this->criteria as $criterion) {
            $value = $alternative[$criterion->code];
            $weightedValue = $value * ($criterion->weight / 100); // Weight is in percentage

            if ($criterion->type === 'benefit') {
                $maxValues += $weightedValue;
            } else { // cost
                $minValues += $weightedValue;
            }
        }

        return $maxValues - $minValues;
    }

    private function determineStatus(float $score): string
    {
        // This threshold should be configurable in a real application, 
        // possibly from a settings table in the database.
        // Using the value from the provided PDF.
        $threshold = 0.309;
        return $score >= $threshold ? 'Layak' : 'Tidak Layak';
    }
}
