<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeEntitledRepositories\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $registryAlias
 * @property string|null $repositoryName
 * @property string|null $repositoryArn
 * @property string|null $repositoryUri
 * @property 'DRAFT'|'AVAILABLE'|'HIDDEN'|null $state
 * @property string|null $entitledViaProductId
 * @property string|null $registryDisplayName
 */
class EntitledRepository extends Shape
{
    /**
     * @param array{
     *     registryAlias?: string|null,
     *     repositoryName?: string|null,
     *     repositoryArn?: string|null,
     *     repositoryUri?: string|null,
     *     state?: 'DRAFT'|'AVAILABLE'|'HIDDEN'|null,
     *     entitledViaProductId?: string|null,
     *     registryDisplayName?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
