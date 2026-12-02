<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateSupplyChainPolicyException;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property Shapes\SupplyChainPolicyException $exception
 * @property 'ACTIVE'|'EXPIRED' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property array<string, string>|null $tags
 */
class CreateSupplyChainPolicyExceptionResponse extends Response
{
}
