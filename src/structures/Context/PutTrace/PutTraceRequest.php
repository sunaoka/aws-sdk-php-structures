<?php

namespace Sunaoka\Aws\Structures\Context\PutTrace;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $sessionId
 * @property string|null $clientToken
 * @property 'OTEL'|'ANTHROPIC'|'BEDROCK_CONVERSE'|'KIRO' $format
 * @property list<string|resource|\Psr\Http\Message\StreamInterface> $traceDocuments
 * @property list<string> $agentContextArns
 * @property array<string, string>|null $traceMetadata
 * @property Shapes\AccessControlConfig|null $accessControlConfig
 */
class PutTraceRequest extends Request
{
    /**
     * @param array{
     *     sessionId?: string|null,
     *     clientToken?: string|null,
     *     format: 'OTEL'|'ANTHROPIC'|'BEDROCK_CONVERSE'|'KIRO',
     *     traceDocuments: list<string|resource|\Psr\Http\Message\StreamInterface>,
     *     agentContextArns: list<string>,
     *     traceMetadata?: array<string, string>|null,
     *     accessControlConfig?: Shapes\AccessControlConfig|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
