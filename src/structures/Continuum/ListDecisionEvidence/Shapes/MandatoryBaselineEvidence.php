<?php

namespace Sunaoka\Aws\Structures\Continuum\ListDecisionEvidence\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $baselineArn
 * @property list<string>|null $vulnerabilityIds
 */
class MandatoryBaselineEvidence extends Shape
{
    /**
     * @param array{
     *     baselineArn: string,
     *     vulnerabilityIds?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
