<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreatePaymentCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CoinbaseCdpConfigurationInput|null $coinbaseCdpConfiguration
 * @property StripePrivyConfigurationInput|null $stripePrivyConfiguration
 * @property StripeConfigurationInput|null $stripeConfiguration
 * @property PayPalConfigurationInput|null $payPalConfiguration
 * @property AmazonPayConfigurationInput|null $amazonPayConfiguration
 */
class PaymentProviderConfigurationInput extends Shape
{
    /**
     * @param array{
     *     coinbaseCdpConfiguration?: CoinbaseCdpConfigurationInput|null,
     *     stripePrivyConfiguration?: StripePrivyConfigurationInput|null,
     *     stripeConfiguration?: StripeConfigurationInput|null,
     *     payPalConfiguration?: PayPalConfigurationInput|null,
     *     amazonPayConfiguration?: AmazonPayConfigurationInput|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
