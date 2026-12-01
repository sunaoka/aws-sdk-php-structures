<?php

namespace Sunaoka\Aws\Structures\ECRPublic\SetRepositoryState;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $registryId
 * @property string $repositoryName
 * @property 'FREE'|'PREMIUM' $repositoryType
 * @property 'DRAFT'|'AVAILABLE'|'HIDDEN' $state
 */
class SetRepositoryStateRequest extends Request
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName: string,
     *     repositoryType: 'FREE'|'PREMIUM',
     *     state: 'DRAFT'|'AVAILABLE'|'HIDDEN'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
