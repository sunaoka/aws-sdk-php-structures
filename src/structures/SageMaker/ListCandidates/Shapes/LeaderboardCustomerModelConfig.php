<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListCandidates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ModelRef
 * @property string|null $DatasetArn
 * @property string $EvalCriteriaArn
 * @property string|null $PromptTemplateArn
 * @property list<LeaderboardCandidateDimension>|null $Dimensions
 */
class LeaderboardCustomerModelConfig extends Shape
{
    /**
     * @param array{
     *     ModelRef: string,
     *     DatasetArn?: string|null,
     *     EvalCriteriaArn: string,
     *     PromptTemplateArn?: string|null,
     *     Dimensions?: list<LeaderboardCandidateDimension>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
