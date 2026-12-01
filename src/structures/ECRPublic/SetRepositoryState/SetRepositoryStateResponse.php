<?php

namespace Sunaoka\Aws\Structures\ECRPublic\SetRepositoryState;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $registryId
 * @property string|null $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 * @property 'DRAFT'|'AVAILABLE'|'HIDDEN'|null $state
 */
class SetRepositoryStateResponse extends Response
{
}
