<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateIntegration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string $name
 * @property Shapes\ProviderConfiguration $providerConfiguration
 * @property string|null $kmsKeyId
 * @property array<string, string>|null $tags
 */
class CreateIntegrationRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     name: string,
     *     providerConfiguration: Shapes\ProviderConfiguration,
     *     kmsKeyId?: string|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
