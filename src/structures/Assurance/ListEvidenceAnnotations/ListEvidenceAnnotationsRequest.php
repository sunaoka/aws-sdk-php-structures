<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEvidenceAnnotations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $evidenceId
 * @property int $evidenceVersion
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListEvidenceAnnotationsRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     evidenceId: string,
     *     evidenceVersion: int,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
