<?php

namespace Sunaoka\Aws\Structures\Sts\IssueWorkloadIdentityContext;

use Sunaoka\Aws\Structures\Response;

/**
 * @property Shapes\ProvidedContext $ProvidedContext
 * @property string $Subject
 * @property string|null $Audience
 * @property \Aws\Api\DateTimeResult|null $Expiration
 * @property \Aws\Api\DateTimeResult|null $SessionExpiration
 */
class IssueWorkloadIdentityContextResponse extends Response
{
}
