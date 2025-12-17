<?php

namespace Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132;

/**
 * Class representing QualifyingPropertiesType
 *
 *
 * XSD Type: QualifyingPropertiesType
 */
class QualifyingPropertiesType
{
    /**
     * @var string $target
     */
    private $target = null;

    /**
     * @var string $id
     */
    private $id = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedProperties $signedProperties
     */
    private $signedProperties = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\UnsignedProperties $unsignedProperties
     */
    private $unsignedProperties = null;

    /**
     * Gets as target
     *
     * @return string
     */
    public function getTarget()
    {
        return $this->target;
    }

    /**
     * Sets a new target
     *
     * @param string $target
     * @return self
     */
    public function setTarget($target)
    {
        $this->target = $target;
        return $this;
    }

    /**
     * Gets as id
     *
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Sets a new id
     *
     * @param string $id
     * @return self
     */
    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Gets as signedProperties
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedProperties
     */
    public function getSignedProperties()
    {
        return $this->signedProperties;
    }

    /**
     * Sets a new signedProperties
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedProperties $signedProperties
     * @return self
     */
    public function setSignedProperties(?\Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedProperties $signedProperties = null)
    {
        $this->signedProperties = $signedProperties;
        return $this;
    }

    /**
     * Gets as unsignedProperties
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\UnsignedProperties
     */
    public function getUnsignedProperties()
    {
        return $this->unsignedProperties;
    }

    /**
     * Sets a new unsignedProperties
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\UnsignedProperties $unsignedProperties
     * @return self
     */
    public function setUnsignedProperties(?\Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\UnsignedProperties $unsignedProperties = null)
    {
        $this->unsignedProperties = $unsignedProperties;
        return $this;
    }
}

