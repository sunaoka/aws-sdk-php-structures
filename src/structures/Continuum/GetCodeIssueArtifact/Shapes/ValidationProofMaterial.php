<?php

namespace Sunaoka\Aws\Structures\Continuum\GetCodeIssueArtifact\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $content
 * @property string|null $path
 */
class ValidationProofMaterial extends Shape
{
    /**
     * @param array{
     *     content: string,
     *     path?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
