<?php

namespace Sunaoka\Aws\Structures\Assurance\GetEvidenceContent;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $evidenceId
 * @property int|null $evidenceVersion
 * @property string $project
 */
class GetEvidenceContentRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     evidenceId: string,
     *     evidenceVersion?: int|null,
     *     project: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
