<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateSupplyChainPolicy;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property Shapes\SupplyChainPolicy $policy
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property array<string, string>|null $tags
 */
class CreateSupplyChainPolicyResponse extends Response
{
}
