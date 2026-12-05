<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Entities;

use KodeFarmers\NepalData\Internal\Catalog;
use KodeFarmers\NepalData\Queries\LocalLevelQuery;

/** A district record with named IDs shared by both languages. */
final class District extends Record
{
    public const TAPLEJUNG = 1;
    public const PANCHTHAR = 2;
    public const ILAM = 3;
    public const JHAPA = 4;
    public const MORANG = 5;
    public const SUNSARI = 6;
    public const DHANKUTA = 7;
    public const TEHRATHUM = 8;
    public const SANKHUWASABHA = 9;
    public const BHOJPUR = 10;
    public const SOLUKHUMBU = 11;
    public const OKHALDHUNGA = 12;
    public const KHOTANG = 13;
    public const UDAYAPUR = 14;
    public const SAPTARI = 15;
    public const SIRAHA = 16;
    public const DHANUSA = 17;
    public const MAHOTTARI = 18;
    public const SARLAHI = 19;
    public const BARA = 20;
    public const PARSA = 21;
    public const RAUTAHAT = 22;
    public const SINDHULI = 23;
    public const RAMECHHAP = 24;
    public const DOLAKHA = 25;
    public const SINDHUPALCHOK = 26;
    public const KAVREPALANCHOWK = 27;
    public const LALITPUR = 28;
    public const BHAKTAPUR = 29;
    public const KATHMANDU = 30;
    public const NUWAKOT = 31;
    public const RASUWA = 32;
    public const DHADING = 33;
    public const MAKWANPUR = 34;
    public const CHITWAN = 35;
    public const GORKHA = 36;
    public const LAMJUNG = 37;
    public const TANAHU = 38;
    public const SYANGJA = 39;
    public const KASKI = 40;
    public const MANANG = 41;
    public const MUSTANG = 42;
    public const MYAGDI = 43;
    public const NAWALPUR = 44;
    public const PARBAT = 45;
    public const BAGLUNG = 46;
    public const GULMI = 47;
    public const PALPA = 48;
    public const PARASI = 49;
    public const RUPANDEHI = 50;
    public const KAPILVASTU = 51;
    public const ARGHAKHANCHI = 52;
    public const PYUTHAN = 53;
    public const ROLPA = 54;
    public const EASTERN_RUKUM = 55;
    public const BANKE = 56;
    public const BARDIYA = 57;
    public const DANG = 58;
    public const WESTERN_RUKUM = 59;
    public const SALYAN = 60;
    public const SURKHET = 61;
    public const DAILEKH = 62;
    public const JAJARKOT = 63;
    public const DOLPA = 64;
    public const JUMLA = 65;
    public const KALIKOT = 66;
    public const MUGU = 67;
    public const HUMLA = 68;
    public const BAJURA = 69;
    public const BAJHANG = 70;
    public const ACHHAM = 71;
    public const DOTI = 72;
    public const KAILALI = 73;
    public const KANCHANPUR = 74;
    public const DADELDHURA = 75;
    public const BAITADI = 76;
    public const DARCHULA = 77;

    private Province $province;

    /**
     * Create a district linked to its province in the same catalog.
     *
     * @internal
     * @throws \LogicException If the record is already initialized.
     */
    public function __construct(Catalog $catalog, int $id, string $name, Province $province)
    {
        parent::__construct($catalog, $id, $name);

        $this->province = $province;
    }

    /** Return the parent province in this district's language. */
    public function province(): Province
    {
        return $this->province;
    }

    /** Return the parent province's stable package ID. */
    public function provinceId(): int
    {
        return $this->province->id();
    }

    /** Start a query restricted to this district's local levels. */
    public function localLevels(): LocalLevelQuery
    {
        return $this->catalog->localLevels()->whereDistrict($this->id());
    }

    /**
     * Export the record with its province ID rather than a nested province.
     *
     * @return array{id: int, name: string, language: string, province_id: int}
     */
    public function toArray(): array
    {
        return parent::toArray() + ['province_id' => $this->provinceId()];
    }
}
