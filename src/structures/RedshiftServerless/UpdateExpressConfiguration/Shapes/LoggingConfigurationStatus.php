<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateExpressConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'useractivitylog'|'userlog'|'connectionlog'>|null $logExports
 * @property ExpressS3TablePublishStatus|null $s3TablePublishStatus
 */
class LoggingConfigurationStatus extends Shape
{
    /**
     * @param array{
     *     logExports?: list<'useractivitylog'|'userlog'|'connectionlog'>|null,
     *     s3TablePublishStatus?: ExpressS3TablePublishStatus|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
