<?php

namespace Sunaoka\Aws\Structures\S3\GetPart;

trait GetPartTrait
{
    /**
     * @param GetPartRequest $args
     * @return GetPartResponse
     */
    public function getPart(GetPartRequest $args)
    {
        $result = parent::getPart($args->toArray());
        return new GetPartResponse($result->toArray());
    }
}
