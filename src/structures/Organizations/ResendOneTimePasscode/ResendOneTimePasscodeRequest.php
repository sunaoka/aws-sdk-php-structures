<?php

namespace Sunaoka\Aws\Structures\Organizations\ResendOneTimePasscode;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ResourceId
 */
class ResendOneTimePasscodeRequest extends Request
{
    /**
     * @param array{ResourceId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
