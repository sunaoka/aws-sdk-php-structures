<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeEntitledImages;

trait DescribeEntitledImagesTrait
{
    /**
     * @param DescribeEntitledImagesRequest $args
     * @return DescribeEntitledImagesResponse
     */
    public function describeEntitledImages(DescribeEntitledImagesRequest $args)
    {
        $result = parent::describeEntitledImages($args->toArray());
        return new DescribeEntitledImagesResponse($result->toArray());
    }
}
