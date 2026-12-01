<?php

namespace Sunaoka\Aws\Structures\ECRPublic\PutPremiumRepositoryProducts;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $registryId
 * @property string $repositoryName
 * @property list<string> $marketplaceProducts
 */
class PutPremiumRepositoryProductsRequest extends Request
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName: string,
     *     marketplaceProducts: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
