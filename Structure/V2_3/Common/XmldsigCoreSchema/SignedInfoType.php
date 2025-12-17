<?php

namespace Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema;

/**
 * Class representing SignedInfoType
 *
 *
 * XSD Type: SignedInfoType
 */
class SignedInfoType
{
    /**
     * @var string $id
     */
    private $id = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\CanonicalizationMethod $canonicalizationMethod
     */
    private $canonicalizationMethod = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\SignatureMethod $signatureMethod
     */
    private $signatureMethod = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\Reference[] $reference
     */
    private $reference = [
        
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
     * Gets as canonicalizationMethod
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\CanonicalizationMethod
     */
    public function getCanonicalizationMethod()
    {
        return $this->canonicalizationMethod;
    }

    /**
     * Sets a new canonicalizationMethod
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\CanonicalizationMethod $canonicalizationMethod
     * @return self
     */
    public function setCanonicalizationMethod(\Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\CanonicalizationMethod $canonicalizationMethod)
    {
        $this->canonicalizationMethod = $canonicalizationMethod;
        return $this;
    }

    /**
     * Gets as signatureMethod
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\SignatureMethod
     */
    public function getSignatureMethod()
    {
        return $this->signatureMethod;
    }

    /**
     * Sets a new signatureMethod
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\SignatureMethod $signatureMethod
     * @return self
     */
    public function setSignatureMethod(\Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\SignatureMethod $signatureMethod)
    {
        $this->signatureMethod = $signatureMethod;
        return $this;
    }

    /**
     * Adds as reference
     *
     * @return self
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\Reference $reference
     */
    public function addToReference(\Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\Reference $reference)
    {
        $this->reference[] = $reference;
        return $this;
    }

    /**
     * isset reference
     *
     * @param int|string $index
     * @return bool
     */
    public function issetReference($index)
    {
        return isset($this->reference[$index]);
    }

    /**
     * unset reference
     *
     * @param int|string $index
     * @return void
     */
    public function unsetReference($index)
    {
        unset($this->reference[$index]);
    }

    /**
     * Gets as reference
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\Reference[]
     */
    public function getReference()
    {
        return $this->reference;
    }

    /**
     * Sets a new reference
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XmldsigCoreSchema\Reference[] $reference
     * @return self
     */
    public function setReference(array $reference)
    {
        $this->reference = $reference;
        return $this;
    }
}

