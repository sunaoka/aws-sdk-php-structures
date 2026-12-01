<?php

namespace Sunaoka\Aws\Structures\ECRPublic\AssociateRepositories;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $registryId
 * @property string|null $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 * @property string|null $associatedRepositoryName
 * @property 'FREE'|'PREMIUM'|null $associatedRepositoryType
 */
class AssociateRepositoriesResponse extends Response
{
}
