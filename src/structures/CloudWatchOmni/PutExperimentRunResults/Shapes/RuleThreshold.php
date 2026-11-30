<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $minScore
 * @property double|null $maxScore
 * @property list<string>|null $passLabels
 */
class RuleThreshold extends Shape
{
    /**
     * @param array{
     *     minScore?: double|null,
     *     maxScore?: double|null,
     *     passLabels?: list<string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
