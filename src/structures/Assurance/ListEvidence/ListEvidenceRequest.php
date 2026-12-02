<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEvidence;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 * @property string $project
 * @property list<Shapes\EvidenceFilter>|null $filters
 */
class ListEvidenceRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null,
     *     project: string,
     *     filters?: list<Shapes\EvidenceFilter>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
