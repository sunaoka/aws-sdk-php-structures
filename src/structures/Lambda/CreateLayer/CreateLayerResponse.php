<?php

namespace Sunaoka\Aws\Structures\Lambda\CreateLayer;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $LayerName
 * @property string|null $LayerArn
 * @property string|null $Description
 * @property 'Active'|'Deleting'|'Failed'|'Pending'|null $State
 * @property string|null $LastModified
 * @property string|null $StateReason
 * @property 'InternalError'|null $StateReasonCode
 * @property 'Successful'|'Failed'|'InProgress'|null $LastUpdateStatus
 * @property string|null $LastUpdateStatusReason
 * @property 'InternalError'|null $LastUpdateStatusReasonCode
 */
class CreateLayerResponse extends Response
{
}
