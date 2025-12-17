<?php

namespace Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema;

/**
 * Class representing FieldIDType
 *
 *
 * XSD Type: FieldIDType
 */
class FieldIDType
{
    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\Prime $prime
     */
    private $prime = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\TnB $tnB
     */
    private $tnB = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\PnB $pnB
     */
    private $pnB = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\GnB $gnB
     */
    private $gnB = null;

    /**
     * Gets as prime
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\Prime
     */
    public function getPrime()
    {
        return $this->prime;
    }

    /**
     * Sets a new prime
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\Prime $prime
     * @return self
     */
    public function setPrime(?\Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\Prime $prime = null)
    {
        $this->prime = $prime;
        return $this;
    }

    /**
     * Gets as tnB
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\TnB
     */
    public function getTnB()
    {
        return $this->tnB;
    }

    /**
     * Sets a new tnB
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\TnB $tnB
     * @return self
     */
    public function setTnB(?\Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\TnB $tnB = null)
    {
        $this->tnB = $tnB;
        return $this;
    }

    /**
     * Gets as pnB
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\PnB
     */
    public function getPnB()
    {
        return $this->pnB;
    }

    /**
     * Sets a new pnB
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\PnB $pnB
     * @return self
     */
    public function setPnB(?\Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\PnB $pnB = null)
    {
        $this->pnB = $pnB;
        return $this;
    }

    /**
     * Gets as gnB
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\GnB
     */
    public function getGnB()
    {
        return $this->gnB;
    }

    /**
     * Sets a new gnB
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\GnB $gnB
     * @return self
     */
    public function setGnB(?\Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\GnB $gnB = null)
    {
        $this->gnB = $gnB;
        return $this;
    }
}

