<?php

declare(strict_types=1);

namespace KodeFarmers\NepalData\Internal;

use KodeFarmers\NepalData\Entities\District;
use KodeFarmers\NepalData\Entities\Province;

/**
 * The exact English and Nepali hierarchy names for each stable package ID.
 *
 * @internal
 */
final class AdministrativeNames
{
    public const PROVINCES = [
        Province::KOSHI => ['Koshi', 'कोशी'],
        Province::MADHESH => ['Madhesh', 'मधेश'],
        Province::BAGMATI => ['Bagmati', 'बागमती'],
        Province::GANDAKI => ['Gandaki', 'गण्डकी'],
        Province::LUMBINI => ['Lumbini', 'लुम्बिनी'],
        Province::KARNALI => ['Karnali', 'कर्णाली'],
        Province::SUDURPASHCHIM => ['Sudurpashchim', 'सुदूरपश्चिम'],
    ];

    public const DISTRICTS = [
        District::TAPLEJUNG => ['Taplejung', 'ताप्लेजुङ'],
        District::PANCHTHAR => ['Panchthar', 'पाँचथर'],
        District::ILAM => ['Ilam', 'इलाम'],
        District::JHAPA => ['Jhapa', 'झापा'],
        District::MORANG => ['Morang', 'मोरङ'],
        District::SUNSARI => ['Sunsari', 'सुनसरी'],
        District::DHANKUTA => ['Dhankuta', 'धनकुटा'],
        District::TEHRATHUM => ['Terhathum', 'तेह्रथुम'],
        District::SANKHUWASABHA => ['Sankhuwasabha', 'सङ्खुवासभा'],
        District::BHOJPUR => ['Bhojpur', 'भोजपुर'],
        District::SOLUKHUMBU => ['Solukhumbu', 'सोलुखुम्बु'],
        District::OKHALDHUNGA => ['Okhaldhunga', 'ओखलढुङ्गा'],
        District::KHOTANG => ['Khotang', 'खोटाङ'],
        District::UDAYAPUR => ['Udayapur', 'उदयपुर'],
        District::SAPTARI => ['Saptari', 'सप्तरी'],
        District::SIRAHA => ['Siraha', 'सिराहा'],
        District::DHANUSA => ['Dhanusa', 'धनुषा'],
        District::MAHOTTARI => ['Mahottari', 'महोत्तरी'],
        District::SARLAHI => ['Sarlahi', 'सर्लाही'],
        District::BARA => ['Bara', 'बारा'],
        District::PARSA => ['Parsa', 'पर्सा'],
        District::RAUTAHAT => ['Rautahat', 'रौतहट'],
        District::SINDHULI => ['Sindhuli', 'सिन्धुली'],
        District::RAMECHHAP => ['Ramechhap', 'रामेछाप'],
        District::DOLAKHA => ['Dolakha', 'दोलखा'],
        District::SINDHUPALCHOK => ['Sindhupalchok', 'सिन्धुपाल्चोक'],
        District::KAVREPALANCHOWK => ['Kavrepalanchok', 'काभ्रेपलान्चोक'],
        District::LALITPUR => ['Lalitpur', 'ललितपुर'],
        District::BHAKTAPUR => ['Bhaktapur', 'भक्तपुर'],
        District::KATHMANDU => ['Kathmandu', 'काठमाडौँ'],
        District::NUWAKOT => ['Nuwakot', 'नुवाकोट'],
        District::RASUWA => ['Rasuwa', 'रसुवा'],
        District::DHADING => ['Dhading', 'धादिङ'],
        District::MAKWANPUR => ['Makwanpur', 'मकवानपुर'],
        District::CHITWAN => ['Chitwan', 'चितवन'],
        District::GORKHA => ['Gorkha', 'गोरखा'],
        District::LAMJUNG => ['Lamjung', 'लमजुङ'],
        District::TANAHU => ['Tanahu', 'तनहुँ'],
        District::SYANGJA => ['Syangja', 'स्याङ्जा'],
        District::KASKI => ['Kaski', 'कास्की'],
        District::MANANG => ['Manang', 'मनाङ'],
        District::MUSTANG => ['Mustang', 'मुस्ताङ'],
        District::MYAGDI => ['Myagdi', 'म्याग्दी'],
        District::NAWALPUR => ['Nawalpur', 'नवलपुर'],
        District::PARBAT => ['Parbat', 'पर्वत'],
        District::BAGLUNG => ['Baglung', 'बाग्लुङ'],
        District::GULMI => ['Gulmi', 'गुल्मी'],
        District::PALPA => ['Palpa', 'पाल्पा'],
        District::PARASI => ['Parasi', 'नवलपरासी'],
        District::RUPANDEHI => ['Rupandehi', 'रुपन्देही'],
        District::KAPILVASTU => ['Kapilvastu', 'कपिलवस्तु'],
        District::ARGHAKHANCHI => ['Arghakhanchi', 'अर्घाखाँची'],
        District::PYUTHAN => ['Pyuthan', 'प्युठान'],
        District::ROLPA => ['Rolpa', 'रोल्पा'],
        District::EASTERN_RUKUM => ['Eastern Rukum', 'पूर्वी रुकुम'],
        District::BANKE => ['Banke', 'बाँके'],
        District::BARDIYA => ['Bardiya', 'बर्दिया'],
        District::DANG => ['Dang', 'दाङ'],
        District::WESTERN_RUKUM => ['Western Rukum', 'पश्चिम रुकुम'],
        District::SALYAN => ['Salyan', 'सल्यान'],
        District::SURKHET => ['Surkhet', 'सुर्खेत'],
        District::DAILEKH => ['Dailekh', 'दैलेख'],
        District::JAJARKOT => ['Jajarkot', 'जाजरकोट'],
        District::DOLPA => ['Dolpa', 'डोल्पा'],
        District::JUMLA => ['Jumla', 'जुम्ला'],
        District::KALIKOT => ['Kalikot', 'कालिकोट'],
        District::MUGU => ['Mugu', 'मुगु'],
        District::HUMLA => ['Humla', 'हुम्ला'],
        District::BAJURA => ['Bajura', 'बाजुरा'],
        District::BAJHANG => ['Bajhang', 'बझाङ'],
        District::ACHHAM => ['Achham', 'अछाम'],
        District::DOTI => ['Doti', 'डोटी'],
        District::KAILALI => ['Kailali', 'कैलाली'],
        District::KANCHANPUR => ['Kanchanpur', 'कञ्चनपुर'],
        District::DADELDHURA => ['Dadeldhura', 'डडेल्धुरा'],
        District::BAITADI => ['Baitadi', 'बैतडी'],
        District::DARCHULA => ['Darchula', 'दार्चुला'],
    ];

    /** Prevent instantiation of the immutable name maps. */
    private function __construct()
    {
    }
}
