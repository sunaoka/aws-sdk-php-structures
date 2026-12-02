<?php

namespace Sunaoka\Aws\Structures\Athena\GetQueryResultStream;

trait GetQueryResultStreamTrait
{
    /**
     * @param GetQueryResultStreamRequest $args
     * @return GetQueryResultStreamResponse
     */
    public function getQueryResultStream(GetQueryResultStreamRequest $args)
    {
        $result = parent::getQueryResultStream($args->toArray());
        return new GetQueryResultStreamResponse($result->toArray());
    }
}
