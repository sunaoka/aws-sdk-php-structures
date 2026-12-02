<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEvidence\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'evidence-id'|'status'|'framework'|'framework-version'|'control-id'|'purpose'|'connection-type' $name
 * @property list<string> $values
 */
class EvidenceFilter extends Shape
{
    /**
     * @param array{
     *     name: 'evidence-id'|'status'|'framework'|'framework-version'|'control-id'|'purpose'|'connection-type',
     *     values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
