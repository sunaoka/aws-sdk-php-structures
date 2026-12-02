<?php

namespace Sunaoka\Aws\Structures\Continuum\GetCodeIssueArtifact\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<ValidationProofMaterial> $proofCode
 * @property string|null $command
 * @property string|null $workingDirectory
 */
class ValidationProofCode extends Shape
{
    /**
     * @param array{
     *     proofCode: list<ValidationProofMaterial>,
     *     command?: string|null,
     *     workingDirectory?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
