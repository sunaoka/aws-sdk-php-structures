<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeRepositories\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $repositoryArn
 * @property string|null $registryId
 * @property string|null $repositoryName
 * @property string|null $repositoryUri
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property list<AssociatedRepository>|null $associatedRepositories
 */
class Repository extends Shape
{
    /**
     * @param array{
     *     repositoryArn?: string|null,
     *     registryId?: string|null,
     *     repositoryName?: string|null,
     *     repositoryUri?: string|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     associatedRepositories?: list<AssociatedRepository>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
