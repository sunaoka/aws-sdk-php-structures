<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListObservations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\ObservationFilters|null $filters
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 * @property list<string>|null $observationIds
 */
class ListObservationsRequest extends Request
{
    /**
     * @param array{
     *     filters?: Shapes\ObservationFilters|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null,
     *     observationIds?: list<string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
