<?php

namespace Sunaoka\Aws\Structures\Continuum\ListDecisionEvidence;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $decisionId
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListDecisionEvidenceRequest extends Request
{
    /**
     * @param array{
     *     decisionId: string,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
