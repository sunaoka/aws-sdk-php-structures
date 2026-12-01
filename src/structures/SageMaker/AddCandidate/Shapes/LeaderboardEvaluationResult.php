<?php

namespace Sunaoka\Aws\Structures\SageMaker\AddCandidate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CriterionName
 * @property array<string, double> $Metrics
 * @property 'MLFLOW'|'EXTERNAL'|null $Producer
 * @property string|null $SourceId
 * @property string|null $SourceUrl
 * @property array<string, string>|null $References
 * @property \Aws\Api\DateTimeResult $RecordedAt
 * @property \Aws\Api\DateTimeResult|null $IngestedAt
 */
class LeaderboardEvaluationResult extends Shape
{
    /**
     * @param array{
     *     CriterionName: string,
     *     Metrics: array<string, double>,
     *     Producer?: 'MLFLOW'|'EXTERNAL'|null,
     *     SourceId?: string|null,
     *     SourceUrl?: string|null,
     *     References?: array<string, string>|null,
     *     RecordedAt: \Aws\Api\DateTimeResult,
     *     IngestedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
