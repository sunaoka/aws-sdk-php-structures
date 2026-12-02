<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnvironmentConnections\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 's3'|'github'|'sharepoint' $connectionType
 * @property 'ACTIVE'|'PENDING' $status
 * @property string|null $connectionId
 * @property S3ConnectionDetails|null $s3
 * @property GitHubConnectionDetails|null $github
 * @property SharePointConnectionDetails|null $sharepoint
 * @property \Aws\Api\DateTimeResult|null $createdAt
 */
class EnvironmentConnectionSummary extends Shape
{
    /**
     * @param array{
     *     connectionType: 's3'|'github'|'sharepoint',
     *     status: 'ACTIVE'|'PENDING',
     *     connectionId?: string|null,
     *     s3?: S3ConnectionDetails|null,
     *     github?: GitHubConnectionDetails|null,
     *     sharepoint?: SharePointConnectionDetails|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
