<?php

namespace Sunaoka\Aws\Structures\Continuum\UpdateSupplyChainPolicyException;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property Shapes\SupplyChainPolicyException $exception
 * @property 'ACTIVE'|'EXPIRED' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class UpdateSupplyChainPolicyExceptionResponse extends Response
{
}
