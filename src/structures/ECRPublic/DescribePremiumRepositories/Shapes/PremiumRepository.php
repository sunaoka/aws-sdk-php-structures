<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribePremiumRepositories\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $repositoryArn
 * @property string|null $registryId
 * @property string|null $repositoryName
 * @property string|null $repositoryUri
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property list<string>|null $marketplaceProducts
 * @property list<AssociatedRepository>|null $associatedRepositories
 * @property 'DRAFT'|'AVAILABLE'|'HIDDEN'|null $state
 */
class PremiumRepository extends Shape
{
    /**
     * @param array{
     *     repositoryArn?: string|null,
     *     registryId?: string|null,
     *     repositoryName?: string|null,
     *     repositoryUri?: string|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     marketplaceProducts?: list<string>|null,
     *     associatedRepositories?: list<AssociatedRepository>|null,
     *     state?: 'DRAFT'|'AVAILABLE'|'HIDDEN'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
