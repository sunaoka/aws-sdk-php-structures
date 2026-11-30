<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PublishDraft\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $appId
 * @property string $name
 * @property string|null $description
 * @property 'ACTIVE'|'DELETED' $status
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property string|null $arn
 */
class App extends Shape
{
    /**
     * @param array{
     *     appId: string,
     *     name: string,
     *     description?: string|null,
     *     status: 'ACTIVE'|'DELETED',
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     arn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
