<?php

namespace Siteapps\UblToolset\Structure\V2_1\Common\XAdESv132;

/**
 * Class representing CounterSignatureType
 *
 *
 * XSD Type: CounterSignatureType
 */
class CounterSignatureType
{
    /**
     * @var \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\Signature $signature
     */
    private $signature = null;

    /**
     * Gets as signature
     *
     * @return \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\Signature
     */
    public function getSignature()
    {
        return $this->signature;
    }

    /**
     * Sets a new signature
     *
     * @param \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\Signature $signature
     * @return self
     */
    public function setSignature(\Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\Signature $signature)
    {
        $this->signature = $signature;
        return $this;
    }
}

