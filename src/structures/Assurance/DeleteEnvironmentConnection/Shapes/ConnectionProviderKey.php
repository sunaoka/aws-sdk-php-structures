<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteEnvironmentConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property S3ConnectionKey|null $s3
 * @property GitHubConnectionKey|null $github
 * @property SharePointConnectionKey|null $sharepoint
 */
class ConnectionProviderKey extends Shape
{
    /**
     * @param array{
     *     s3?: S3ConnectionKey|null,
     *     github?: GitHubConnectionKey|null,
     *     sharepoint?: SharePointConnectionKey|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
