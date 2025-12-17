<?php

namespace Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema;

/**
 * Class representing SignatureType
 *
 *
 * XSD Type: SignatureType
 */
class SignatureType
{
    /**
     * @var string $id
     */
    private $id = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\SignedInfo $signedInfo
     */
    private $signedInfo = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\SignatureValue $signatureValue
     */
    private $signatureValue = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\KeyInfo $keyInfo
     */
    private $keyInfo = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\ObjectXsd[] $object
     */
    private $object = [
        
    ];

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
     * Gets as signedInfo
     *
     * @return \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\SignedInfo
     */
    public function getSignedInfo()
    {
        return $this->signedInfo;
    }

    /**
     * Sets a new signedInfo
     *
     * @param \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\SignedInfo $signedInfo
     * @return self
     */
    public function setSignedInfo(\Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\SignedInfo $signedInfo)
    {
        $this->signedInfo = $signedInfo;
        return $this;
    }

    /**
     * Gets as signatureValue
     *
     * @return \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\SignatureValue
     */
    public function getSignatureValue()
    {
        return $this->signatureValue;
    }

    /**
     * Sets a new signatureValue
     *
     * @param \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\SignatureValue $signatureValue
     * @return self
     */
    public function setSignatureValue(\Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\SignatureValue $signatureValue)
    {
        $this->signatureValue = $signatureValue;
        return $this;
    }

    /**
     * Gets as keyInfo
     *
     * @return \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\KeyInfo
     */
    public function getKeyInfo()
    {
        return $this->keyInfo;
    }

    /**
     * Sets a new keyInfo
     *
     * @param \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\KeyInfo $keyInfo
     * @return self
     */
    public function setKeyInfo(?\Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\KeyInfo $keyInfo = null)
    {
        $this->keyInfo = $keyInfo;
        return $this;
    }

    /**
     * Adds as object
     *
     * @return self
     * @param \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\ObjectXsd $object
     */
    public function addToObject(\Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\ObjectXsd $object)
    {
        $this->object[] = $object;
        return $this;
    }

    /**
     * isset object
     *
     * @param int|string $index
     * @return bool
     */
    public function issetObject($index)
    {
        return isset($this->object[$index]);
    }

    /**
     * unset object
     *
     * @param int|string $index
     * @return void
     */
    public function unsetObject($index)
    {
        unset($this->object[$index]);
    }

    /**
     * Gets as object
     *
     * @return \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\ObjectXsd[]
     */
    public function getObject()
    {
        return $this->object;
    }

    /**
     * Sets a new object
     *
     * @param \Siteapps\UblToolset\Structure\V2_1\Common\XmldsigCoreSchema\ObjectXsd[] $object
     * @return self
     */
    public function setObject(?array $object = null)
    {
        $this->object = $object;
        return $this;
    }
}

