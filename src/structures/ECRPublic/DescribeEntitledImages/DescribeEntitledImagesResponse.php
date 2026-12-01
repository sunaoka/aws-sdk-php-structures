<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeEntitledImages;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $repositoryName
 * @property string|null $registryAlias
 * @property list<Shapes\EntitledImageDetail> $imageDetails
 * @property string|null $nextToken
 */
class DescribeEntitledImagesResponse extends Response
{
}
