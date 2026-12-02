<?php

namespace Sunaoka\Aws\Structures\Continuum\GetCodeIssueArtifact\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $path
 * @property 'CREATED'|'MODIFIED'|'DELETED'|'UNCHANGED' $change
 * @property string|null $before
 * @property string|null $after
 */
class ValidationProofResultMaterial extends Shape
{
    /**
     * @param array{
     *     path: string,
     *     change: 'CREATED'|'MODIFIED'|'DELETED'|'UNCHANGED',
     *     before?: string|null,
     *     after?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
