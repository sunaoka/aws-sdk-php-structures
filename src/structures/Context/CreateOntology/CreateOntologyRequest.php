<?php

namespace Sunaoka\Aws\Structures\Context\CreateOntology;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string $name
 * @property string|null $description
 * @property 'TURTLE' $sourceFormat
 * @property string $source
 * @property array<string, string>|null $tags
 */
class CreateOntologyRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     name: string,
     *     description?: string|null,
     *     sourceFormat: 'TURTLE',
     *     source: string,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
