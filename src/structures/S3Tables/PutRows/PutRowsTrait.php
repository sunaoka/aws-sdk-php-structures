<?php

namespace Sunaoka\Aws\Structures\S3Tables\PutRows;

trait PutRowsTrait
{
    /**
     * @param PutRowsRequest $args
     * @return PutRowsResponse
     */
    public function putRows(PutRowsRequest $args)
    {
        $result = parent::putRows($args->toArray());
        return new PutRowsResponse($result->toArray());
    }
}
