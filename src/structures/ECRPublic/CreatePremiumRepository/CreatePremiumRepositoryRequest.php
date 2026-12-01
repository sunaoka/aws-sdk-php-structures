<?php

namespace Sunaoka\Aws\Structures\ECRPublic\CreatePremiumRepository;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $repositoryName
 * @property Shapes\RepositoryCatalogDataInput|null $catalogData
 * @property list<string> $marketplaceProducts
 * @property list<Shapes\Tag>|null $tags
 */
class CreatePremiumRepositoryRequest extends Request
{
    /**
     * @param array{
     *     repositoryName: string,
     *     catalogData?: Shapes\RepositoryCatalogDataInput|null,
     *     marketplaceProducts: list<string>,
     *     tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
