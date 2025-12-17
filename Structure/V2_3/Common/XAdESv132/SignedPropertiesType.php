<?php

namespace Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132;

/**
 * Class representing SignedPropertiesType
 *
 *
 * XSD Type: SignedPropertiesType
 */
class SignedPropertiesType
{
    /**
     * @var string $id
     */
    private $id = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedSignatureProperties $signedSignatureProperties
     */
    private $signedSignatureProperties = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedDataObjectProperties $signedDataObjectProperties
     */
    private $signedDataObjectProperties = null;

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
     * Gets as signedSignatureProperties
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedSignatureProperties
     */
    public function getSignedSignatureProperties()
    {
        return $this->signedSignatureProperties;
    }

    /**
     * Sets a new signedSignatureProperties
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedSignatureProperties $signedSignatureProperties
     * @return self
     */
    public function setSignedSignatureProperties(?\Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedSignatureProperties $signedSignatureProperties = null)
    {
        $this->signedSignatureProperties = $signedSignatureProperties;
        return $this;
    }

    /**
     * Gets as signedDataObjectProperties
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedDataObjectProperties
     */
    public function getSignedDataObjectProperties()
    {
        return $this->signedDataObjectProperties;
    }

    /**
     * Sets a new signedDataObjectProperties
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedDataObjectProperties $signedDataObjectProperties
     * @return self
     */
    public function setSignedDataObjectProperties(?\Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\SignedDataObjectProperties $signedDataObjectProperties = null)
    {
        $this->signedDataObjectProperties = $signedDataObjectProperties;
        return $this;
    }
}

