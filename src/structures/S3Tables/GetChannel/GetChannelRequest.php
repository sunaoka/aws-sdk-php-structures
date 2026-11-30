<?php

namespace Sunaoka\Aws\Structures\S3Tables\GetChannel;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $tableARN
 * @property string|null $channelId
 */
class GetChannelRequest extends Request
{
    /**
     * @param array{
     *     tableARN: string,
     *     channelId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
