<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribePremiumRepositories\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 */
class AssociatedRepository extends Shape
{
    /**
     * @param array{
     *     repositoryName?: string|null,
     *     repositoryType?: 'FREE'|'PREMIUM'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
