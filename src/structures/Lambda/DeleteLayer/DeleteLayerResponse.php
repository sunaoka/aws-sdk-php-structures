<?php

namespace Sunaoka\Aws\Structures\Lambda\DeleteLayer;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $LayerName
 * @property string|null $LayerArn
 * @property string|null $Description
 * @property 'Active'|'Deleting'|'Failed'|'Pending'|null $State
 * @property string|null $LastModified
 */
class DeleteLayerResponse extends Response
{
}
