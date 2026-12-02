<?php

namespace Sunaoka\Aws\Structures\Context\StartOntologyInduction;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string $ontologyName
 * @property string|null $ontologyDescription
 * @property Shapes\OntologyInductionInputConfig $inputConfig
 * @property string|null $seedOntologyId
 * @property string|null $prompt
 * @property array<string, string>|null $tags
 * @property array<string, string>|null $ontologyTags
 */
class StartOntologyInductionRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     ontologyName: string,
     *     ontologyDescription?: string|null,
     *     inputConfig: Shapes\OntologyInductionInputConfig,
     *     seedOntologyId?: string|null,
     *     prompt?: string|null,
     *     tags?: array<string, string>|null,
     *     ontologyTags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
