<?php

namespace Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema;

/**
 * Class representing KeyValueType
 *
 *
 * XSD Type: KeyValueType
 */
class KeyValueType
{
    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\DSAKeyValue $dSAKeyValue
     */
    private $dSAKeyValue = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\RSAKeyValue $rSAKeyValue
     */
    private $rSAKeyValue = null;

    /**
     * Gets as dSAKeyValue
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\DSAKeyValue
     */
    public function getDSAKeyValue()
    {
        return $this->dSAKeyValue;
    }

    /**
     * Sets a new dSAKeyValue
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\DSAKeyValue $dSAKeyValue
     * @return self
     */
    public function setDSAKeyValue(?\Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\DSAKeyValue $dSAKeyValue = null)
    {
        $this->dSAKeyValue = $dSAKeyValue;
        return $this;
    }

    /**
     * Gets as rSAKeyValue
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\RSAKeyValue
     */
    public function getRSAKeyValue()
    {
        return $this->rSAKeyValue;
    }

    /**
     * Sets a new rSAKeyValue
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\RSAKeyValue $rSAKeyValue
     * @return self
     */
    public function setRSAKeyValue(?\Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\RSAKeyValue $rSAKeyValue = null)
    {
        $this->rSAKeyValue = $rSAKeyValue;
        return $this;
    }
}

