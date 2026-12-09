<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListServiceScoreEvents\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $title
 * @property string|null $description
 */
class ServiceScoreEventDetails extends Shape
{
    /**
     * @param array{
     *     title: string,
     *     description?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
