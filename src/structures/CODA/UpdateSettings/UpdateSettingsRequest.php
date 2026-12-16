<?php

namespace Sunaoka\Aws\Structures\CODA\UpdateSettings;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property Shapes\SessionContextMapping $SessionContextMapping
 */
class UpdateSettingsRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     SessionContextMapping: Shapes\SessionContextMapping
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
