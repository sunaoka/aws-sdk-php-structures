<?php

namespace Sunaoka\Aws\Structures\Context\SearchAgentContext;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $nextToken
 * @property list<Shapes\SearchAgentContextResultEntity> $items
 * @property Shapes\AuthorizationRequired|null $authorizationRequired
 */
class SearchAgentContextResponse extends Response
{
}
