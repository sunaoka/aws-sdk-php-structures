<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateExpressConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $s3Tables
 * @property string|null $s3TableNamespace
 * @property 'workgroup'|'account'|null $s3TableGranularity
 * @property bool|null $enabledAll
 * @property array<string, string>|null $lastIngestionTimes
 */
class ExpressS3TablePublishStatus extends Shape
{
    /**
     * @param array{
     *     s3Tables?: list<string>|null,
     *     s3TableNamespace?: string|null,
     *     s3TableGranularity?: 'workgroup'|'account'|null,
     *     enabledAll?: bool|null,
     *     lastIngestionTimes?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
