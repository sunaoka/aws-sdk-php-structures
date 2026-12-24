<?php

namespace Sunaoka\Aws\Structures\ConnectCampaignsV2\PutOutboundRequestBatch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $value
 * @property 'URL'|'NUMBER'|'STRING'|'DATE'|'EMAIL' $type
 */
class TaskReference extends Shape
{
    /**
     * @param array{
     *     value: string,
     *     type: 'URL'|'NUMBER'|'STRING'|'DATE'|'EMAIL'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
