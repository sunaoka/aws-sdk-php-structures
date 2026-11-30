<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListLookups;

trait ListLookupsTrait
{
    /**
     * @param ListLookupsRequest $args
     * @return ListLookupsResponse
     */
    public function listLookups(ListLookupsRequest $args)
    {
        $result = parent::listLookups($args->toArray());
        return new ListLookupsResponse($result->toArray());
    }
}
