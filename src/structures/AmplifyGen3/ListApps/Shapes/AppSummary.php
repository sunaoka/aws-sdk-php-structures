<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListApps\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AppName
 * @property string $AppArn
 * @property AppSourceConfig|null $SourceConfig
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class AppSummary extends Shape
{
    /**
     * @param array{
     *     AppName: string,
     *     AppArn: string,
     *     SourceConfig?: AppSourceConfig|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
