<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListExperimentRuns;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $experimentId
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListExperimentRunsRequest extends Request
{
    /**
     * @param array{
     *     experimentId: string,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
