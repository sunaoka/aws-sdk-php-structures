<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteEvidence;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $evidenceId
 * @property string $project
 */
class DeleteEvidenceRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     evidenceId: string,
     *     project: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
