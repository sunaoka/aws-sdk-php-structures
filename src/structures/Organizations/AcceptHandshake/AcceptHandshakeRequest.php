<?php

namespace Sunaoka\Aws\Structures\Organizations\AcceptHandshake;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $HandshakeId
 * @property string|null $OneTimePasscode
 */
class AcceptHandshakeRequest extends Request
{
    /**
     * @param array{
     *     HandshakeId: string,
     *     OneTimePasscode?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
