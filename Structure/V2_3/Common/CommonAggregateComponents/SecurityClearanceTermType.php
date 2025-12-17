<?php

namespace Siteapps\UblToolset\Structure\V2_3\Common\CommonAggregateComponents;

/**
 * Class representing SecurityClearanceTermType
 *
 * ABIE
 *  Security Clearance Term. Details
 *  A class to specify security clearance terms.
 *  Security Clearance Term
 * XSD Type: SecurityClearanceTermType
 */
class SecurityClearanceTermType
{
    /**
     * A container for extensions foreign to the document.
     *
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\CommonExtensionComponents\UBLExtension[] $uBLExtensions
     */
    private $uBLExtensions = null;

    /**
     * BBIE
     *  Security Clearance Term. Code
     *  A code signifying the security clearance requirement.
     *  0..1
     *  Security Clearance Term
     *  Code
     *  Code
     *  Code. Type
     *
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\CommonBasicComponents\Code $code
     */
    private $code = null;

    /**
     * BBIE
     *  Security Clearance Term. Description. Text
     *  A description of the security clearance requirement.
     *  0..n
     *  Security Clearance Term
     *  Description
     *  Text
     *  Text. Type
     *
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\CommonBasicComponents\Description[] $description
     */
    private $description = [
        
    ];

    /**
     * Adds as uBLExtension
     *
     * A container for extensions foreign to the document.
     *
     * @return self
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\CommonExtensionComponents\UBLExtension $uBLExtension
     */
    public function addToUBLExtensions(\Siteapps\UblToolset\Structure\V2_3\Common\CommonExtensionComponents\UBLExtension $uBLExtension)
    {
        $this->uBLExtensions[] = $uBLExtension;
        return $this;
    }

    /**
     * isset uBLExtensions
     *
     * A container for extensions foreign to the document.
     *
     * @param int|string $index
     * @return bool
     */
    public function issetUBLExtensions($index)
    {
        return isset($this->uBLExtensions[$index]);
    }

    /**
     * unset uBLExtensions
     *
     * A container for extensions foreign to the document.
     *
     * @param int|string $index
     * @return void
     */
    public function unsetUBLExtensions($index)
    {
        unset($this->uBLExtensions[$index]);
    }

    /**
     * Gets as uBLExtensions
     *
     * A container for extensions foreign to the document.
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\CommonExtensionComponents\UBLExtension[]
     */
    public function getUBLExtensions()
    {
        return $this->uBLExtensions;
    }

    /**
     * Sets a new uBLExtensions
     *
     * A container for extensions foreign to the document.
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\CommonExtensionComponents\UBLExtension[] $uBLExtensions
     * @return self
     */
    public function setUBLExtensions(?array $uBLExtensions = null)
    {
        $this->uBLExtensions = $uBLExtensions;
        return $this;
    }

    /**
     * Gets as code
     *
     * BBIE
     *  Security Clearance Term. Code
     *  A code signifying the security clearance requirement.
     *  0..1
     *  Security Clearance Term
     *  Code
     *  Code
     *  Code. Type
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\CommonBasicComponents\Code
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Sets a new code
     *
     * BBIE
     *  Security Clearance Term. Code
     *  A code signifying the security clearance requirement.
     *  0..1
     *  Security Clearance Term
     *  Code
     *  Code
     *  Code. Type
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\CommonBasicComponents\Code $code
     * @return self
     */
    public function setCode(?\Siteapps\UblToolset\Structure\V2_3\Common\CommonBasicComponents\Code $code = null)
    {
        $this->code = $code;
        return $this;
    }

    /**
     * Adds as description
     *
     * BBIE
     *  Security Clearance Term. Description. Text
     *  A description of the security clearance requirement.
     *  0..n
     *  Security Clearance Term
     *  Description
     *  Text
     *  Text. Type
     *
     * @return self
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\CommonBasicComponents\Description $description
     */
    public function addToDescription(\Siteapps\UblToolset\Structure\V2_3\Common\CommonBasicComponents\Description $description)
    {
        $this->description[] = $description;
        return $this;
    }

    /**
     * isset description
     *
     * BBIE
     *  Security Clearance Term. Description. Text
     *  A description of the security clearance requirement.
     *  0..n
     *  Security Clearance Term
     *  Description
     *  Text
     *  Text. Type
     *
     * @param int|string $index
     * @return bool
     */
    public function issetDescription($index)
    {
        return isset($this->description[$index]);
    }

    /**
     * unset description
     *
     * BBIE
     *  Security Clearance Term. Description. Text
     *  A description of the security clearance requirement.
     *  0..n
     *  Security Clearance Term
     *  Description
     *  Text
     *  Text. Type
     *
     * @param int|string $index
     * @return void
     */
    public function unsetDescription($index)
    {
        unset($this->description[$index]);
    }

    /**
     * Gets as description
     *
     * BBIE
     *  Security Clearance Term. Description. Text
     *  A description of the security clearance requirement.
     *  0..n
     *  Security Clearance Term
     *  Description
     *  Text
     *  Text. Type
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\CommonBasicComponents\Description[]
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Sets a new description
     *
     * BBIE
     *  Security Clearance Term. Description. Text
     *  A description of the security clearance requirement.
     *  0..n
     *  Security Clearance Term
     *  Description
     *  Text
     *  Text. Type
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\CommonBasicComponents\Description[] $description
     * @return self
     */
    public function setDescription(?array $description = null)
    {
        $this->description = $description;
        return $this;
    }
}

