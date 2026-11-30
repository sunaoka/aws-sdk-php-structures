<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\ListProfileEntries;

trait ListProfileEntriesTrait
{
    /**
     * @param ListProfileEntriesRequest $args
     * @return ListProfileEntriesResponse
     */
    public function listProfileEntries(ListProfileEntriesRequest $args)
    {
        $result = parent::listProfileEntries($args->toArray());
        return new ListProfileEntriesResponse($result->toArray());
    }
}
