<?php

namespace Sunaoka\Aws\Structures\SesV2\GetHealth;

use Sunaoka\Aws\Structures\Response;

/**
 * @property int<0, 100>|null $Score
 * @property 'HEALTHY'|'INFO'|'WARNING'|'INSUFFICIENT_DATA'|'DISABLED' $Status
 * @property \Aws\Api\DateTimeResult|null $LastUpdatedTimestamp
 * @property list<Shapes\HealthVital> $Vitals
 */
class GetHealthResponse extends Response
{
}
