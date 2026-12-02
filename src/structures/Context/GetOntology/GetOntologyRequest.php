<?php

namespace Sunaoka\Aws\Structures\Context\GetOntology;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ontologyId
 * @property string|null $version
 * @property 'TURTLE'|null $sourceFormat
 */
class GetOntologyRequest extends Request
{
    /**
     * @param array{
     *     ontologyId: string,
     *     version?: string|null,
     *     sourceFormat?: 'TURTLE'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
