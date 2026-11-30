<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $evaluatorId
 * @property double|null $score
 * @property string|null $label
 * @property string|null $explanation
 * @property bool|null $explanationTruncated
 * @property ScoringError|null $error
 */
class CaseEvaluatorResult extends Shape
{
    /**
     * @param array{
     *     evaluatorId: string,
     *     score?: double|null,
     *     label?: string|null,
     *     explanation?: string|null,
     *     explanationTruncated?: bool|null,
     *     error?: ScoringError|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
