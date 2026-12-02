<?php

namespace Sunaoka\Aws\Structures\Context\CancelOntologyInduction;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property 'INDUCING'|'DRAFT'|'FAILED'|'CANCELLED' $status
 */
class CancelOntologyInductionResponse extends Response
{
}
