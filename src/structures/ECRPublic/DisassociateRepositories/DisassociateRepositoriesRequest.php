<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DisassociateRepositories;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $registryId
 * @property string $repositoryName
 * @property 'FREE'|'PREMIUM' $repositoryType
 * @property string $associatedRepositoryName
 * @property 'FREE'|'PREMIUM' $associatedRepositoryType
 */
class DisassociateRepositoriesRequest extends Request
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName: string,
     *     repositoryType: 'FREE'|'PREMIUM',
     *     associatedRepositoryName: string,
     *     associatedRepositoryType: 'FREE'|'PREMIUM'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
