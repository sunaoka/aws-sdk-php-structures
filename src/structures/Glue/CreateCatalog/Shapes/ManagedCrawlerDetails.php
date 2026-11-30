<?php

namespace Sunaoka\Aws\Structures\Glue\CreateCatalog\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CrawlerArn
 * @property 'PROVISIONING'|'PROVISIONED'|'FAILED' $Status
 * @property ErrorDetail|null $Error
 */
class ManagedCrawlerDetails extends Shape
{
    /**
     * @param array{
     *     CrawlerArn?: string|null,
     *     Status: 'PROVISIONING'|'PROVISIONED'|'FAILED',
     *     Error?: ErrorDetail|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
