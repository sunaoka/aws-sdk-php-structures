<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateEnvironmentConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property S3ConnectionConfig|null $s3
 * @property GitHubConnectionConfig|null $github
 * @property SharePointConnectionConfig|null $sharepoint
 */
class ConnectionProviderConfig extends Shape
{
    /**
     * @param array{
     *     s3?: S3ConnectionConfig|null,
     *     github?: GitHubConnectionConfig|null,
     *     sharepoint?: SharePointConnectionConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
