<?php

namespace Sunaoka\Aws\Structures\Assurance\ListDiscoveredResources;

use Sunaoka\Aws\Structures\Response;

/**
 * @property list<Shapes\DiscoveredResource> $resourceIdentifiers
 * @property 'COMPLETE'|'PARTIAL'|null $coverage
 * @property string|null $nextToken
 */
class ListDiscoveredResourcesResponse extends Response
{
}
