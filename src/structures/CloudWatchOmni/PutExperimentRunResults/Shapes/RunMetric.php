<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Unit|null $passRate
 * @property Unit|null $notScoredRate
 * @property EvaluatorRef|null $evaluatorAverage
 * @property Unit|null $regressedCases
 * @property Unit|null $fixedCases
 * @property Unit|null $regressedScores
 * @property Unit|null $unpairedCaseRate
 */
class RunMetric extends Shape
{
    /**
     * @param array{
     *     passRate?: Unit|null,
     *     notScoredRate?: Unit|null,
     *     evaluatorAverage?: EvaluatorRef|null,
     *     regressedCases?: Unit|null,
     *     fixedCases?: Unit|null,
     *     regressedScores?: Unit|null,
     *     unpairedCaseRate?: Unit|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
