<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEvidence\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property 'AUTO'|'MANUAL'|null $linkSource
 */
class ControlReferenceDetail extends Shape
{
    /**
     * @param array{
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     linkSource?: 'AUTO'|'MANUAL'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
