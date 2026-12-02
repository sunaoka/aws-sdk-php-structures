<?php

namespace Sunaoka\Aws\Structures\Continuum\GetCodeIssueArtifact\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $nodeId
 * @property string $path
 * @property int<1, max> $startLine
 * @property int<1, max>|null $endLine
 * @property string $excerpt
 */
class ValidationSourceReference extends Shape
{
    /**
     * @param array{
     *     nodeId: string,
     *     path: string,
     *     startLine: int<1, max>,
     *     endLine?: int<1, max>|null,
     *     excerpt: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
