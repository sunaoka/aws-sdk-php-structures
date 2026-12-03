<?php

namespace Sunaoka\Aws\Structures\Rds\ResyncIntegration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $IntegrationIdentifier
 * @property list<string>|null $Tables
 * @property bool|null $FullResync
 */
class ResyncIntegrationRequest extends Request
{
    /**
     * @param array{
     *     IntegrationIdentifier: string,
     *     Tables?: list<string>|null,
     *     FullResync?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
