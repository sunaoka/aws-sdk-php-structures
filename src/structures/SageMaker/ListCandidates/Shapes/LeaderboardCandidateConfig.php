<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListCandidates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property LeaderboardCustomerModelConfig|null $CustomerModelConfig
 */
class LeaderboardCandidateConfig extends Shape
{
    /**
     * @param array{CustomerModelConfig?: LeaderboardCustomerModelConfig|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
