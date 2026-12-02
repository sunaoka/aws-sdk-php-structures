<?php

namespace Sunaoka\Aws\Structures\Context\GetOntologyInduction;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ontologyInductionId
 */
class GetOntologyInductionRequest extends Request
{
    /**
     * @param array{ontologyInductionId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
