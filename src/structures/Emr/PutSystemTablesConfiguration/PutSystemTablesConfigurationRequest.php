<?php

namespace Sunaoka\Aws\Structures\Emr\PutSystemTablesConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<Shapes\SystemTablesConfiguration> $Platforms
 */
class PutSystemTablesConfigurationRequest extends Request
{
    /**
     * @param array{Platforms: list<Shapes\SystemTablesConfiguration>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
