<?php

namespace Sunaoka\Aws\Structures\Continuum\GetCodeIssueArtifact\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $testBoundary
 * @property list<string> $conditions
 * @property list<string> $substitutions
 */
class ValidationProofSetting extends Shape
{
    /**
     * @param array{
     *     testBoundary: string,
     *     conditions: list<string>,
     *     substitutions: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
