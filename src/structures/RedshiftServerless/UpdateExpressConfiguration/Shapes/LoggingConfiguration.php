<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateExpressConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'useractivitylog'|'userlog'|'connectionlog'>|null $logExports
 * @property 's3table'|'cloudwatch'|null $logDestinationType
 * @property 'Enable'|'Disable'|null $s3TableAction
 * @property list<string>|null $s3TableNames
 * @property string|null $s3TableKmsKeyId
 * @property 'workgroup'|'account'|null $s3TableGranularity
 */
class LoggingConfiguration extends Shape
{
    /**
     * @param array{
     *     logExports?: list<'useractivitylog'|'userlog'|'connectionlog'>|null,
     *     logDestinationType?: 's3table'|'cloudwatch'|null,
     *     s3TableAction?: 'Enable'|'Disable'|null,
     *     s3TableNames?: list<string>|null,
     *     s3TableKmsKeyId?: string|null,
     *     s3TableGranularity?: 'workgroup'|'account'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
