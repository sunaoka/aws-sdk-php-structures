<?php

namespace Sunaoka\Aws\Structures\Context\DeleteOntology;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ontologyId
 */
class DeleteOntologyRequest extends Request
{
    /**
     * @param array{ontologyId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
