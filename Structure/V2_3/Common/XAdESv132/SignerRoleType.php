<?php

namespace Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132;

/**
 * Class representing SignerRoleType
 *
 *
 * XSD Type: SignerRoleType
 */
class SignerRoleType
{
    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\AnyType[] $claimedRoles
     */
    private $claimedRoles = null;

    /**
     * @var \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\EncapsulatedPKIDataType[] $certifiedRoles
     */
    private $certifiedRoles = null;

    /**
     * Adds as claimedRole
     *
     * @return self
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\AnyType $claimedRole
     */
    public function addToClaimedRoles(\Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\AnyType $claimedRole)
    {
        $this->claimedRoles[] = $claimedRole;
        return $this;
    }

    /**
     * isset claimedRoles
     *
     * @param int|string $index
     * @return bool
     */
    public function issetClaimedRoles($index)
    {
        return isset($this->claimedRoles[$index]);
    }

    /**
     * unset claimedRoles
     *
     * @param int|string $index
     * @return void
     */
    public function unsetClaimedRoles($index)
    {
        unset($this->claimedRoles[$index]);
    }

    /**
     * Gets as claimedRoles
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\AnyType[]
     */
    public function getClaimedRoles()
    {
        return $this->claimedRoles;
    }

    /**
     * Sets a new claimedRoles
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\AnyType[] $claimedRoles
     * @return self
     */
    public function setClaimedRoles(?array $claimedRoles = null)
    {
        $this->claimedRoles = $claimedRoles;
        return $this;
    }

    /**
     * Adds as certifiedRole
     *
     * @return self
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\EncapsulatedPKIDataType $certifiedRole
     */
    public function addToCertifiedRoles(\Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\EncapsulatedPKIDataType $certifiedRole)
    {
        $this->certifiedRoles[] = $certifiedRole;
        return $this;
    }

    /**
     * isset certifiedRoles
     *
     * @param int|string $index
     * @return bool
     */
    public function issetCertifiedRoles($index)
    {
        return isset($this->certifiedRoles[$index]);
    }

    /**
     * unset certifiedRoles
     *
     * @param int|string $index
     * @return void
     */
    public function unsetCertifiedRoles($index)
    {
        unset($this->certifiedRoles[$index]);
    }

    /**
     * Gets as certifiedRoles
     *
     * @return \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\EncapsulatedPKIDataType[]
     */
    public function getCertifiedRoles()
    {
        return $this->certifiedRoles;
    }

    /**
     * Sets a new certifiedRoles
     *
     * @param \Siteapps\UblToolset\Structure\V2_3\Common\XAdESv132\EncapsulatedPKIDataType[] $certifiedRoles
     * @return self
     */
    public function setCertifiedRoles(?array $certifiedRoles = null)
    {
        $this->certifiedRoles = $certifiedRoles;
        return $this;
    }
}

