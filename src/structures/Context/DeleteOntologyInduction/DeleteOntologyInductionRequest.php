<?php

namespace Sunaoka\Aws\Structures\Context\DeleteOntologyInduction;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ontologyInductionId
 */
class DeleteOntologyInductionRequest extends Request
{
    /**
     * @param array{ontologyInductionId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
