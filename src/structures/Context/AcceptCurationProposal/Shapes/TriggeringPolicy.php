<?php

namespace Sunaoka\Aws\Structures\Context\AcceptCurationProposal\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $policyId
 */
class TriggeringPolicy extends Shape
{
    /**
     * @param array{policyId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
