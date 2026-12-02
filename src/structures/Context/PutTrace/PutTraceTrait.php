<?php

namespace Sunaoka\Aws\Structures\Context\PutTrace;

trait PutTraceTrait
{
    /**
     * @param PutTraceRequest $args
     * @return PutTraceResponse
     */
    public function putTrace(PutTraceRequest $args)
    {
        $result = parent::putTrace($args->toArray());
        return new PutTraceResponse($result->toArray());
    }
}
