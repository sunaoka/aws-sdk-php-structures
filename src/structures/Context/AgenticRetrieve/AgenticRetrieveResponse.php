<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieve;

use Sunaoka\Aws\Structures\Response;

/**
 * @property list<Shapes\RetrievedContext> $retrievedContext
 * @property string|null $answer
 * @property list<Shapes\Citation>|null $citations
 * @property Shapes\AuthorizationRequired|null $authorizationRequired
 */
class AgenticRetrieveResponse extends Response
{
}
