<?php

namespace Sunaoka\Aws\Structures\Continuum\GetCodeIssueArtifact\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $summary
 * @property 'DATA_LEAKED'|'ERROR_REVEALED'|'BEHAVIOR_CHANGED'|'NO_EFFECT'|null $inferredEffect
 * @property string|null $diagram
 * @property list<ValidationSourceReference>|null $references
 */
class ValidationSourceAnalysis extends Shape
{
    /**
     * @param array{
     *     summary: string,
     *     inferredEffect?: 'DATA_LEAKED'|'ERROR_REVEALED'|'BEHAVIOR_CHANGED'|'NO_EFFECT'|null,
     *     diagram?: string|null,
     *     references?: list<ValidationSourceReference>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
