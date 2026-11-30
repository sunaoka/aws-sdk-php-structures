<?php

namespace Sunaoka\Aws\Structures\S3Tables\PutRows;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $tableARN
 * @property string|null $channelId
 * @property string|resource|\Psr\Http\Message\StreamInterface $payload
 * @property 'JSON'|'AVRO' $payloadFormat
 * @property 'CRC32'|'CRC32C'|'CRC64NVME'|'SHA1'|'SHA256'|null $checksumAlgorithm
 */
class PutRowsRequest extends Request
{
    /**
     * @param array{
     *     tableARN: string,
     *     channelId?: string|null,
     *     payload: string|resource|\Psr\Http\Message\StreamInterface,
     *     payloadFormat: 'JSON'|'AVRO',
     *     checksumAlgorithm?: 'CRC32'|'CRC32C'|'CRC64NVME'|'SHA1'|'SHA256'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
