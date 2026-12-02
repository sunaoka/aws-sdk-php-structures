<?php

namespace Sunaoka\Aws\Structures\Context\StartOntologyInduction;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property 'INDUCING'|'DRAFT'|'FAILED'|'CANCELLED' $status
 */
class StartOntologyInductionResponse extends Response
{
}
