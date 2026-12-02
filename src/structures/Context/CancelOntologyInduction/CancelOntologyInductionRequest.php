<?php

namespace Sunaoka\Aws\Structures\Context\CancelOntologyInduction;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ontologyInductionId
 */
class CancelOntologyInductionRequest extends Request
{
    /**
     * @param array{ontologyInductionId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
