<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreatePaymentCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CoinbaseCdpConfigurationOutput|null $coinbaseCdpConfiguration
 * @property StripePrivyConfigurationOutput|null $stripePrivyConfiguration
 * @property StripeConfigurationOutput|null $stripeConfiguration
 * @property PayPalConfigurationOutput|null $payPalConfiguration
 * @property AmazonPayConfigurationOutput|null $amazonPayConfiguration
 */
class PaymentProviderConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     coinbaseCdpConfiguration?: CoinbaseCdpConfigurationOutput|null,
     *     stripePrivyConfiguration?: StripePrivyConfigurationOutput|null,
     *     stripeConfiguration?: StripeConfigurationOutput|null,
     *     payPalConfiguration?: PayPalConfigurationOutput|null,
     *     amazonPayConfiguration?: AmazonPayConfigurationOutput|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
