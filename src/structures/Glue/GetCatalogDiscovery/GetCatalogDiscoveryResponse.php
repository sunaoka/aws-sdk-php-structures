<?php

namespace Sunaoka\Aws\Structures\Glue\GetCatalogDiscovery;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'OPTED_IN'|'OPTED_OUT'|null $Mode
 * @property list<Shapes\CatalogDiscoveryError>|null $Errors
 */
class GetCatalogDiscoveryResponse extends Response
{
}
