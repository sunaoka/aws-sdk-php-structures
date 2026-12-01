<?php

namespace Sunaoka\Aws\Structures\ECRPublic\SetImageStatus;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 * @property Shapes\ImageIdentifier|null $imageId
 * @property 'ACTIVE'|'DEPRECATED'|null $status
 * @property \Aws\Api\DateTimeResult|null $scheduledDeletionAt
 */
class SetImageStatusResponse extends Response
{
}
