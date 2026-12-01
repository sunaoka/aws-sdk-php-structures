<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeEntitledImageTags;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $repositoryName
 * @property string|null $registryAlias
 * @property list<Shapes\EntitledImageTagDetail> $imageTagDetails
 * @property string|null $nextToken
 */
class DescribeEntitledImageTagsResponse extends Response
{
}
