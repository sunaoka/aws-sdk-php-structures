<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeEntitledImageTags;

trait DescribeEntitledImageTagsTrait
{
    /**
     * @param DescribeEntitledImageTagsRequest $args
     * @return DescribeEntitledImageTagsResponse
     */
    public function describeEntitledImageTags(DescribeEntitledImageTagsRequest $args)
    {
        $result = parent::describeEntitledImageTags($args->toArray());
        return new DescribeEntitledImageTagsResponse($result->toArray());
    }
}
