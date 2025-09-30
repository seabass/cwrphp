<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class Language extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			/*
			* ISO 639-2
			*/
			'AB' => [
				'isoName' => 'Abkhazian',
				'nativeName' => 'аҧсуа бызшәа, аҧсшәа',
			],
			'AA' => [
				'isoName' => 'Afar',
				'nativeName' => 'Afaraf',
			],
			'AF' => [
				'isoName' => 'Afrikaans',
				'nativeName' => 'Afrikaans',
			],
			'AK' => [
				'isoName' => 'Akan',
				'nativeName' => 'Akan',
			],
			'SQ' => [
				'isoName' => 'Albanian',
				'nativeName' => 'Shqip',
			],
			'AM' => [
				'isoName' => 'Amharic',
				'nativeName' => 'አማርኛ',
			],
			'AR' => [
				'isoName' => 'Arabic',
				'nativeName' => 'العربية',
			],
			'AN' => [
				'isoName' => 'Aragonese',
				'nativeName' => 'aragonés',
			],
			'HY' => [
				'isoName' => 'Armenian',
				'nativeName' => 'Հայերեն',
			],
			'AS' => [
				'isoName' => 'Assamese',
				'nativeName' => 'অসমীয়া',
			],
			'AV' => [
				'isoName' => 'Avaric',
				'nativeName' => 'авар мацӀ, магӀарул мацӀ',
			],
			'AE' => [
				'isoName' => 'Avestan',
				'nativeName' => 'avesta',
			],
			'AY' => [
				'isoName' => 'Aymara',
				'nativeName' => 'aymar aru',
			],
			'AZ' => [
				'isoName' => 'Azerbaijani',
				'nativeName' => 'azərbaycan dili',
			],
			'BM' => [
				'isoName' => 'Bambara',
				'nativeName' => 'bamanankan',
			],
			'BA' => [
				'isoName' => 'Bashkir',
				'nativeName' => 'башҡорт теле',
			],
			'EU' => [
				'isoName' => 'Basque',
				'nativeName' => 'euskara, euskera',
			],
			'BE' => [
				'isoName' => 'Belarusian',
				'nativeName' => 'беларуская мова',
			],
			'BN' => [
				'isoName' => 'Bengali',
				'nativeName' => 'বাংলা',
			],
			'BH' => [
				'isoName' => 'Bihari languages',
				'nativeName' => 'भोजपुरी',
			],
			'BI' => [
				'isoName' => 'Bislama',
				'nativeName' => 'Bislama',
			],
			'BS' => [
				'isoName' => 'Bosnian',
				'nativeName' => 'bosanski jezik',
			],
			'BR' => [
				'isoName' => 'Breton',
				'nativeName' => 'brezhoneg',
			],
			'BG' => [
				'isoName' => 'Bulgarian',
				'nativeName' => 'български език',
			],
			'MY' => [
				'isoName' => 'Burmese',
				'nativeName' => 'ဗမာစာ',
			],
			'CA' => [
				'isoName' => 'Catalan, Valencian',
				'nativeName' => 'català, valencià',
			],
			'CH' => [
				'isoName' => 'Chamorro',
				'nativeName' => 'Chamoru',
			],
			'CE' => [
				'isoName' => 'Chechen',
				'nativeName' => 'нохчийн мотт',
			],
			'NY' => [
				'isoName' => 'Chichewa, Chewa, Nyanja',
				'nativeName' => 'chiCheŵa, chinyanja',
			],
			'ZH' => [
				'isoName' => 'Chinese',
				'nativeName' => '中文 (Zhōngwén), 汉语, 漢語',
			],
			'CV' => [
				'isoName' => 'Chuvash',
				'nativeName' => 'чӑваш чӗлхи',
			],
			'KW' => [
				'isoName' => 'Cornish',
				'nativeName' => 'Kernewek',
			],
			'CO' => [
				'isoName' => 'Corsican',
				'nativeName' => 'corsu, lingua corsa',
			],
			'CR' => [
				'isoName' => 'Cree',
				'nativeName' => 'ᓀᐦᐃᔭᐍᐏᐣ',
			],
			'HR' => [
				'isoName' => 'Croatian',
				'nativeName' => 'hrvatski jezik',
			],
			'CS' => [
				'isoName' => 'Czech',
				'nativeName' => 'čeština, český jazyk',
			],
			'DA' => [
				'isoName' => 'Danish',
				'nativeName' => 'dansk',
			],
			'DV' => [
				'isoName' => 'Divehi, Dhivehi, Maldivian',
				'nativeName' => 'ދިވެހި',
			],
			'NL' => [
				'isoName' => 'Dutch, Flemish',
				'nativeName' => 'Nederlands, Vlaams',
			],
			'DZ' => [
				'isoName' => 'Dzongkha',
				'nativeName' => 'རྫོང་ཁ',
			],
			'EN' => [
				'isoName' => 'English',
				'nativeName' => 'English',
			],
			'EO' => [
				'isoName' => 'Esperanto',
				'nativeName' => 'Esperanto',
			],
			'ET' => [
				'isoName' => 'Estonian',
				'nativeName' => 'eesti, eesti keel',
			],
			'EE' => [
				'isoName' => 'Ewe',
				'nativeName' => 'Eʋegbe',
			],
			'FO' => [
				'isoName' => 'Faroese',
				'nativeName' => 'føroyskt',
			],
			'FJ' => [
				'isoName' => 'Fijian',
				'nativeName' => 'vosa Vakaviti',
			],
			'FI' => [
				'isoName' => 'Finnish',
				'nativeName' => 'suomi, suomen kieli',
			],
			'FR' => [
				'isoName' => 'French',
				'nativeName' => 'français',
			],
			'FF' => [
				'isoName' => 'Fulah',
				'nativeName' => 'Fulfulde, Pulaar, Pular',
			],
			'GL' => [
				'isoName' => 'Galician',
				'nativeName' => 'Galego',
			],
			'KA' => [
				'isoName' => 'Georgian',
				'nativeName' => 'ქართული',
			],
			'DE' => [
				'isoName' => 'German',
				'nativeName' => 'Deutsch',
			],
			'EL' => [
				'isoName' => 'Greek (modern)',
				'nativeName' => 'ελληνικά',
			],
			'GN' => [
				'isoName' => 'Guaraní',
				'nativeName' => 'Avañe\'ẽ',
			],
			'GU' => [
				'isoName' => 'Gujarati',
				'nativeName' => 'ગુજરાતી',
			],
			'HT' => [
				'isoName' => 'Haitian, Haitian Creole',
				'nativeName' => 'Kreyòl ayisyen',
			],
			'HA' => [
				'isoName' => 'Hausa',
				'nativeName' => '(Hausa) هَوُسَ',
			],
			'HE' => [
				'isoName' => 'Hebrew (modern)',
				'nativeName' => 'עברית',
			],
			'HZ' => [
				'isoName' => 'Herero',
				'nativeName' => 'Otjiherero',
			],
			'HI' => [
				'isoName' => 'Hindi',
				'nativeName' => 'हिन्दी, हिंदी',
			],
			'HO' => [
				'isoName' => 'Hiri Motu',
				'nativeName' => 'Hiri Motu',
			],
			'HU' => [
				'isoName' => 'Hungarian',
				'nativeName' => 'magyar',
			],
			'IA' => [
				'isoName' => 'Interlingua',
				'nativeName' => 'Interlingua',
			],
			'ID' => [
				'isoName' => 'Indonesian',
				'nativeName' => 'Bahasa Indonesia',
			],
			'IE' => [
				'isoName' => 'Interlingue',
				'nativeName' => 'Originally called Occidental; then Interlingue after WWII',
			],
			'GA' => [
				'isoName' => 'Irish',
				'nativeName' => 'Gaeilge',
			],
			'IG' => [
				'isoName' => 'Igbo',
				'nativeName' => 'Asụsụ Igbo',
			],
			'IK' => [
				'isoName' => 'Inupiaq',
				'nativeName' => 'Iñupiaq, Iñupiatun',
			],
			'IO' => [
				'isoName' => 'Ido',
				'nativeName' => 'Ido',
			],
			'IS' => [
				'isoName' => 'Icelandic',
				'nativeName' => 'Íslenska',
			],
			'IT' => [
				'isoName' => 'Italian',
				'nativeName' => 'Italiano',
			],
			'IU' => [
				'isoName' => 'Inuktitut',
				'nativeName' => 'ᐃᓄᒃᑎᑐᑦ',
			],
			'JA' => [
				'isoName' => 'Japanese',
				'nativeName' => '日本語 (にほんご)',
			],
			'JV' => [
				'isoName' => 'Javanese',
				'nativeName' => 'ꦧꦱꦗꦮ, Basa Jawa',
			],
			'KL' => [
				'isoName' => 'Kalaallisut, Greenlandic',
				'nativeName' => 'kalaallisut, kalaallit oqaasii',
			],
			'KN' => [
				'isoName' => 'Kannada',
				'nativeName' => 'ಕನ್ನಡ',
			],
			'KR' => [
				'isoName' => 'Kanuri',
				'nativeName' => 'Kanuri',
			],
			'KS' => [
				'isoName' => 'Kashmiri',
				'nativeName' => 'कश्मीरी, كشميري‎',
			],
			'KK' => [
				'isoName' => 'Kazakh',
				'nativeName' => 'қазақ тілі',
			],
			'KM' => [
				'isoName' => 'Central Khmer',
				'nativeName' => 'ខ្មែរ, ខេមរភាសា, ភាសាខ្មែរ',
			],
			'KI' => [
				'isoName' => 'Kikuyu, Gikuyu',
				'nativeName' => 'Gĩkũyũ',
			],
			'RW' => [
				'isoName' => 'Kinyarwanda',
				'nativeName' => 'Ikinyarwanda',
			],
			'KY' => [
				'isoName' => 'Kirghiz, Kyrgyz',
				'nativeName' => 'Кыргызча, Кыргыз тили',
			],
			'KV' => [
				'isoName' => 'Komi',
				'nativeName' => 'коми кыв',
			],
			'KG' => [
				'isoName' => 'Kongo',
				'nativeName' => 'Kikongo',
			],
			'KO' => [
				'isoName' => 'Korean',
				'nativeName' => '한국어',
			],
			'KU' => [
				'isoName' => 'Kurdish',
				'nativeName' => 'Kurdî, کوردی‎',
			],
			'KJ' => [
				'isoName' => 'Kuanyama, Kwanyama',
				'nativeName' => 'Kuanyama',
			],
			'LA' => [
				'isoName' => 'Latin',
				'nativeName' => 'latine, lingua latina',
			],
			'LB' => [
				'isoName' => 'Luxembourgish, Letzeburgesch',
				'nativeName' => 'Lëtzebuergesch',
			],
			'LG' => [
				'isoName' => 'Ganda',
				'nativeName' => 'Luganda',
			],
			'LI' => [
				'isoName' => 'Limburgan, Limburger, Limburgish',
				'nativeName' => 'Limburgs',
			],
			'LN' => [
				'isoName' => 'Lingala',
				'nativeName' => 'Lingála',
			],
			'LO' => [
				'isoName' => 'Lao',
				'nativeName' => 'ພາສາລາວ',
			],
			'LT' => [
				'isoName' => 'Lithuanian',
				'nativeName' => 'lietuvių kalba',
			],
			'LU' => [
				'isoName' => 'Luba-Katanga',
				'nativeName' => 'Kiluba',
			],
			'LV' => [
				'isoName' => 'Latvian',
				'nativeName' => 'latviešu valoda',
			],
			'GV' => [
				'isoName' => 'Manx',
				'nativeName' => 'Gaelg, Gailck',
			],
			'MK' => [
				'isoName' => 'Macedonian',
				'nativeName' => 'македонски јазик',
			],
			'MG' => [
				'isoName' => 'Malagasy',
				'nativeName' => 'fiteny malagasy',
			],
			'MS' => [
				'isoName' => 'Malay',
				'nativeName' => 'Bahasa Melayu, بهاس ملايو‎',
			],
			'ML' => [
				'isoName' => 'Malayalam',
				'nativeName' => 'മലയാളം',
			],
			'MT' => [
				'isoName' => 'Maltese',
				'nativeName' => 'Malti',
			],
			'MI' => [
				'isoName' => 'Maori',
				'nativeName' => 'te reo Māori',
			],
			'MR' => [
				'isoName' => 'Marathi',
				'nativeName' => 'मराठी',
			],
			'MH' => [
				'isoName' => 'Marshallese',
				'nativeName' => 'Kajin M̧ajeļ',
			],
			'MN' => [
				'isoName' => 'Mongolian',
				'nativeName' => 'Монгол хэл',
			],
			'NA' => [
				'isoName' => 'Nauru',
				'nativeName' => 'Dorerin Naoero',
			],
			'NV' => [
				'isoName' => 'Navajo, Navaho',
				'nativeName' => 'Diné bizaad',
			],
			'ND' => [
				'isoName' => 'North Ndebele',
				'nativeName' => 'isiNdebele',
			],
			'NE' => [
				'isoName' => 'Nepali',
				'nativeName' => 'नेपाली',
			],
			'NG' => [
				'isoName' => 'Ndonga',
				'nativeName' => 'Owambo',
			],
			'NB' => [
				'isoName' => 'Norwegian Bokmål',
				'nativeName' => 'Norsk Bokmål',
			],
			'NN' => [
				'isoName' => 'Norwegian Nynorsk',
				'nativeName' => 'Norsk Nynorsk',
			],
			'NO' => [
				'isoName' => 'Norwegian',
				'nativeName' => 'Norsk',
			],
			'II' => [
				'isoName' => 'Sichuan Yi, Nuosu',
				'nativeName' => 'ꆈꌠ꒿ Nuosuhxop',
			],
			'NR' => [
				'isoName' => 'South Ndebele',
				'nativeName' => 'isiNdebele',
			],
			'OC' => [
				'isoName' => 'Occitan',
				'nativeName' => 'occitan, lenga d\'òc',
			],
			'OJ' => [
				'isoName' => 'Ojibwa',
				'nativeName' => 'ᐊᓂᔑᓈᐯᒧᐎᓐ',
			],
			'CU' => [
				'isoName' => 'Church Slavic, Church Slavonic, Old Church Slavonic, Old Slavonic, Old Bulgarian',
				'nativeName' => 'ѩзыкъ словѣньскъ',
			],
			'OM' => [
				'isoName' => 'Oromo',
				'nativeName' => 'Afaan Oromoo',
			],
			'OR' => [
				'isoName' => 'Oriya',
				'nativeName' => 'ଓଡ଼ିଆ',
			],
			'OS' => [
				'isoName' => 'Ossetian, Ossetic',
				'nativeName' => 'ирон æвзаг',
			],
			'PA' => [
				'isoName' => 'Panjabi, Punjabi',
				'nativeName' => 'ਪੰਜਾਬੀ',
			],
			'PI' => [
				'isoName' => 'Pali',
				'nativeName' => 'पाऴि',
			],
			'FA' => [
				'isoName' => 'Persian',
				'nativeName' => 'فارسی',
			],
			'PL' => [
				'isoName' => 'Polish',
				'nativeName' => 'język polski, polszczyzna',
			],
			'PS' => [
				'isoName' => 'Pashto, Pushto',
				'nativeName' => 'پښتو',
			],
			'PT' => [
				'isoName' => 'Portuguese',
				'nativeName' => 'Português',
			],
			'QU' => [
				'isoName' => 'Quechua',
				'nativeName' => 'Runa Simi, Kichwa',
			],
			'RM' => [
				'isoName' => 'Romansh',
				'nativeName' => 'Rumantsch Grischun',
			],
			'RN' => [
				'isoName' => 'Rundi',
				'nativeName' => 'Ikirundi',
			],
			'RO' => [
				'isoName' => 'Romanian, Moldavian, Moldovan',
				'nativeName' => 'Română',
			],
			'RU' => [
				'isoName' => 'Russian',
				'nativeName' => 'русский',
			],
			'SA' => [
				'isoName' => 'Sanskrit',
				'nativeName' => 'संस्कृतम्',
			],
			'SC' => [
				'isoName' => 'Sardinian',
				'nativeName' => 'sardu',
			],
			'SD' => [
				'isoName' => 'Sindhi',
				'nativeName' => 'सिन्धी, سنڌي، سندھی‎',
			],
			'SE' => [
				'isoName' => 'Northern Sami',
				'nativeName' => 'Davvisámegiella',
			],
			'SM' => [
				'isoName' => 'Samoan',
				'nativeName' => 'gagana fa\'a Samoa',
			],
			'SG' => [
				'isoName' => 'Sango',
				'nativeName' => 'yângâ tî sängö',
			],
			'SR' => [
				'isoName' => 'Serbian',
				'nativeName' => 'српски језик',
			],
			'GD' => [
				'isoName' => 'Gaelic, Scottish Gaelic',
				'nativeName' => 'Gàidhlig',
			],
			'SN' => [
				'isoName' => 'Shona',
				'nativeName' => 'chiShona',
			],
			'SI' => [
				'isoName' => 'Sinhala, Sinhalese',
				'nativeName' => 'සිංහල',
			],
			'SK' => [
				'isoName' => 'Slovak',
				'nativeName' => 'Slovenčina, Slovenský Jazyk',
			],
			'SL' => [
				'isoName' => 'Slovene',
				'nativeName' => 'Slovenski Jezik, Slovenščina',
			],
			'SO' => [
				'isoName' => 'Somali',
				'nativeName' => 'Soomaaliga, af Soomaali',
			],
			'ST' => [
				'isoName' => 'Southern Sotho',
				'nativeName' => 'Sesotho',
			],
			'ES' => [
				'isoName' => 'Spanish, Castilian',
				'nativeName' => 'Español',
			],
			'SU' => [
				'isoName' => 'Sundanese',
				'nativeName' => 'Basa Sunda',
			],
			'SW' => [
				'isoName' => 'Swahili',
				'nativeName' => 'Kiswahili',
			],
			'SS' => [
				'isoName' => 'Swati',
				'nativeName' => 'SiSwati',
			],
			'SV' => [
				'isoName' => 'Swedish',
				'nativeName' => 'Svenska',
			],
			'TA' => [
				'isoName' => 'Tamil',
				'nativeName' => 'தமிழ்',
			],
			'TE' => [
				'isoName' => 'Telugu',
				'nativeName' => 'తెలుగు',
			],
			'TG' => [
				'isoName' => 'Tajik',
				'nativeName' => 'тоҷикӣ, toçikī, تاجیکی‎',
			],
			'TH' => [
				'isoName' => 'Thai',
				'nativeName' => 'ไทย',
			],
			'TI' => [
				'isoName' => 'Tigrinya',
				'nativeName' => 'ትግርኛ',
			],
			'BO' => [
				'isoName' => 'Tibetan',
				'nativeName' => 'བོད་ཡིག',
			],
			'TK' => [
				'isoName' => 'Turkmen',
				'nativeName' => 'Türkmen, Түркмен',
			],
			'TL' => [
				'isoName' => 'Tagalog',
				'nativeName' => 'Wikang Tagalog',
			],
			'TN' => [
				'isoName' => 'Tswana',
				'nativeName' => 'Setswana',
			],
			'TO' => [
				'isoName' => 'Tongan (Tonga Islands)',
				'nativeName' => 'Faka Tonga',
			],
			'TR' => [
				'isoName' => 'Turkish',
				'nativeName' => 'Türkçe',
			],
			'TS' => [
				'isoName' => 'Tsonga',
				'nativeName' => 'Xitsonga',
			],
			'TT' => [
				'isoName' => 'Tatar',
				'nativeName' => 'татар теле, tatar tele',
			],
			'TW' => [
				'isoName' => 'Twi',
				'nativeName' => 'Twi',
			],
			'TY' => [
				'isoName' => 'Tahitian',
				'nativeName' => 'Reo Tahiti',
			],
			'UG' => [
				'isoName' => 'Uighur, Uyghur',
				'nativeName' => 'Uyƣurqə, ‫ئۇيغۇرچ',
			],
			'UK' => [
				'isoName' => 'Ukrainian',
				'nativeName' => 'Українська',
			],
			'UR' => [
				'isoName' => 'Urdu',
				'nativeName' => 'اردو',
			],
			'UZ' => [
				'isoName' => 'Uzbek',
				'nativeName' => 'Oʻzbek, Ўзбек, أۇزبېك‎',
			],
			'VE' => [
				'isoName' => 'Venda',
				'nativeName' => 'Tshivenḓa',
			],
			'VI' => [
				'isoName' => 'Vietnamese',
				'nativeName' => 'Tiếng Việt',
			],
			'VO' => [
				'isoName' => 'Volapük',
				'nativeName' => 'Volapük',
			],
			'WA' => [
				'isoName' => 'Walloon',
				'nativeName' => 'Walon',
			],
			'CY' => [
				'isoName' => 'Welsh',
				'nativeName' => 'Cymraeg',
			],
			'WO' => [
				'isoName' => 'Wolof',
				'nativeName' => 'Wollof',
			],
			'FY' => [
				'isoName' => 'Western Frisian',
				'nativeName' => 'Frysk',
			],
			'XH' => [
				'isoName' => 'Xhosa',
				'nativeName' => 'isiXhosa',
			],
			'YI' => [
				'isoName' => 'Yiddish',
				'nativeName' => 'ייִדיש',
			],
			'YO' => [
				'isoName' => 'Yoruba',
				'nativeName' => 'Yorùbá',
			],
			'ZA' => [
				'isoName' => 'Zhuang, Chuang',
				'nativeName' => 'Saɯ cueŋƅ, Saw cuengh',
			],
			'ZU' => [
				'isoName' => 'Zulu',
				'nativeName' => 'isiZulu',
			],
			/*
			* Add ISO 639-3 languages available in Carbon
			*/
			'AGQ' => [
				'isoName' => 'Aghem',
				'nativeName' => 'Aghem',
			],
			'AGR' => [
				'isoName' => 'Aguaruna',
				'nativeName' => 'Aguaruna',
			],
			'ANP' => [
				'isoName' => 'Angika',
				'nativeName' => 'Angika',
			],
			'ASA' => [
				'isoName' => 'Asu',
				'nativeName' => 'Asu',
			],
			'AST' => [
				'isoName' => 'Asturian',
				'nativeName' => 'Asturian',
			],
			'AYC' => [
				'isoName' => 'Southern Aymara',
				'nativeName' => 'Southern Aymara',
			],
			'BAS' => [
				'isoName' => 'Basaa',
				'nativeName' => 'Basaa',
			],
			'BEM' => [
				'isoName' => 'Bemba',
				'nativeName' => 'Bemba',
			],
			'BEZ' => [
				'isoName' => 'Bena',
				'nativeName' => 'Bena',
			],
			'BHB' => [
				'isoName' => 'Bhili',
				'nativeName' => 'Bhili',
			],
			'BHO' => [
				'isoName' => 'Bhojpuri',
				'nativeName' => 'Bhojpuri',
			],
			'BRX' => [
				'isoName' => 'Bodo',
				'nativeName' => 'Bodo',
			],
			'BYN' => [
				'isoName' => 'Bilin',
				'nativeName' => 'Bilin',
			],
			'CCP' => [
				'isoName' => 'Chakma',
				'nativeName' => 'Chakma',
			],
			'CGG' => [
				'isoName' => 'Chiga',
				'nativeName' => 'Chiga',
			],
			'CHR' => [
				'isoName' => 'Cherokee',
				'nativeName' => 'Cherokee',
			],
			'CMN' => [
				'isoName' => 'Chinese',
				'nativeName' => 'Chinese',
			],
			'CRH' => [
				'isoName' => 'Crimean Turkish',
				'nativeName' => 'Crimean Turkish',
			],
			'CSB' => [
				'isoName' => 'Kashubian',
				'nativeName' => 'Kashubian',
			],
			'DAV' => [
				'isoName' => 'Taita',
				'nativeName' => 'Taita',
			],
			'DJE' => [
				'isoName' => 'Zarma',
				'nativeName' => 'Zarma',
			],
			'DOI' => [
				'isoName' => 'Dogri (macrolanguage)',
				'nativeName' => 'Dogri (macrolanguage)',
			],
			'DSB' => [
				'isoName' => 'Lower Sorbian',
				'nativeName' => 'Lower Sorbian',
			],
			'DUA' => [
				'isoName' => 'Duala',
				'nativeName' => 'Duala',
			],
			'DYO' => [
				'isoName' => 'Jola-Fonyi',
				'nativeName' => 'Jola-Fonyi',
			],
			'EBU' => [
				'isoName' => 'Embu',
				'nativeName' => 'Embu',
			],
			'EWO' => [
				'isoName' => 'Ewondo',
				'nativeName' => 'Ewondo',
			],
			'FIL' => [
				'isoName' => 'Filipino',
				'nativeName' => 'Filipino',
			],
			'FUR' => [
				'isoName' => 'Friulian',
				'nativeName' => 'Friulian',
			],
			'GEZ' => [
				'isoName' => 'Geez',
				'nativeName' => 'Geez',
			],
			'GOM' => [
				'isoName' => 'Konkani, Goan',
				'nativeName' => 'ಕೊಂಕಣಿ',
			],
			'GSW' => [
				'isoName' => 'Swiss German',
				'nativeName' => 'Swiss German',
			],
			'GUZ' => [
				'isoName' => 'Gusii',
				'nativeName' => 'Gusii',
			],
			'HAK' => [
				'isoName' => 'Hakka Chinese',
				'nativeName' => 'Hakka Chinese',
			],
			'HAW' => [
				'isoName' => 'Hawaiian',
				'nativeName' => 'Hawaiian',
			],
			'HIF' => [
				'isoName' => 'Fiji Hindi',
				'nativeName' => 'Fiji Hindi',
			],
			'HNE' => [
				'isoName' => 'Chhattisgarhi',
				'nativeName' => 'Chhattisgarhi',
			],
			'HSB' => [
				'isoName' => 'Upper Sorbian',
				'nativeName' => 'Upper Sorbian',
			],
			'JGO' => [
				'isoName' => 'Ngomba',
				'nativeName' => 'Ngomba',
			],
			'JMC' => [
				'isoName' => 'Machame',
				'nativeName' => 'Machame',
			],
			'KAB' => [
				'isoName' => 'Kabyle',
				'nativeName' => 'Kabyle',
			],
			'KAM' => [
				'isoName' => 'Kamba',
				'nativeName' => 'Kamba',
			],
			'KDE' => [
				'isoName' => 'Makonde',
				'nativeName' => 'Makonde',
			],
			'KEA' => [
				'isoName' => 'Kabuverdianu',
				'nativeName' => 'Kabuverdianu',
			],
			'KHQ' => [
				'isoName' => 'Koyra Chiini',
				'nativeName' => 'Koyra Chiini',
			],
			'KKJ' => [
				'isoName' => 'Kako',
				'nativeName' => 'Kako',
			],
			'KLN' => [
				'isoName' => 'Kalenjin',
				'nativeName' => 'Kalenjin',
			],
			'KOK' => [
				'isoName' => 'Konkani',
				'nativeName' => 'Konkani',
			],
			'KSB' => [
				'isoName' => 'Shambala',
				'nativeName' => 'Shambala',
			],
			'KSF' => [
				'isoName' => 'Bafia',
				'nativeName' => 'Bafia',
			],
			'KSH' => [
				'isoName' => 'Colognian',
				'nativeName' => 'Colognian',
			],
			'LAG' => [
				'isoName' => 'Langi',
				'nativeName' => 'Langi',
			],
			'LIJ' => [
				'isoName' => 'Ligurian',
				'nativeName' => 'Ligurian',
			],
			'LKT' => [
				'isoName' => 'Lakota',
				'nativeName' => 'Lakota',
			],
			'LRC' => [
				'isoName' => 'Northern Luri',
				'nativeName' => 'Northern Luri',
			],
			'LUO' => [
				'isoName' => 'Luo',
				'nativeName' => 'Luo',
			],
			'LUY' => [
				'isoName' => 'Luyia',
				'nativeName' => 'Luyia',
			],
			'LZH' => [
				'isoName' => 'Literary Chinese',
				'nativeName' => 'Literary Chinese',
			],
			'MAG' => [
				'isoName' => 'Magahi',
				'nativeName' => 'Magahi',
			],
			'MAI' => [
				'isoName' => 'Maithili',
				'nativeName' => 'Maithili',
			],
			'MAS' => [
				'isoName' => 'Masai',
				'nativeName' => 'Masai',
			],
			'MER' => [
				'isoName' => 'Meru',
				'nativeName' => 'Meru',
			],
			'MFE' => [
				'isoName' => 'Morisyen',
				'nativeName' => 'Morisyen',
			],
			'MGH' => [
				'isoName' => 'Makhuwa-Meetto',
				'nativeName' => 'Makhuwa-Meetto',
			],
			'MGO' => [
				'isoName' => 'Metaʼ',
				'nativeName' => 'Metaʼ',
			],
			'MHR' => [
				'isoName' => 'Eastern Mari',
				'nativeName' => 'Eastern Mari',
			],
			'MIQ' => [
				'isoName' => 'Mískito',
				'nativeName' => 'Mískito',
			],
			'MJW' => [
				'isoName' => 'Karbi',
				'nativeName' => 'Karbi',
			],
			'MNI' => [
				'isoName' => 'Manipuri',
				'nativeName' => 'Manipuri',
			],
			'MUA' => [
				'isoName' => 'Mundang',
				'nativeName' => 'Mundang',
			],
			'MZN' => [
				'isoName' => 'Mazanderani',
				'nativeName' => 'Mazanderani',
			],
			'NAN' => [
				'isoName' => 'Min Nan Chinese',
				'nativeName' => 'Min Nan Chinese',
			],
			'NAQ' => [
				'isoName' => 'Nama',
				'nativeName' => 'Nama',
			],
			'NDS' => [
				'isoName' => 'Low German',
				'nativeName' => 'Low German',
			],
			'NHN' => [
				'isoName' => 'Central Nahuatl',
				'nativeName' => 'Central Nahuatl',
			],
			'NIU' => [
				'isoName' => 'Niuean',
				'nativeName' => 'Niuean',
			],
			'NMG' => [
				'isoName' => 'Kwasio',
				'nativeName' => 'Kwasio',
			],
			'NNH' => [
				'isoName' => 'Ngiemboon',
				'nativeName' => 'Ngiemboon',
			],
			'NSO' => [
				'isoName' => 'Northern Sotho',
				'nativeName' => 'Northern Sotho',
			],
			'NUS' => [
				'isoName' => 'Nuer',
				'nativeName' => 'Nuer',
			],
			'NYN' => [
				'isoName' => 'Nyankole',
				'nativeName' => 'Nyankole',
			],
			'PAP' => [
				'isoName' => 'Papiamento',
				'nativeName' => 'Papiamento',
			],
			'PRG' => [
				'isoName' => 'Prussian',
				'nativeName' => 'Prussian',
			],
			'QUZ' => [
				'isoName' => 'Cusco Quechua',
				'nativeName' => 'Cusco Quechua',
			],
			'RAJ' => [
				'isoName' => 'Rajasthani',
				'nativeName' => 'Rajasthani',
			],
			'ROF' => [
				'isoName' => 'Rombo',
				'nativeName' => 'Rombo',
			],
			'RWK' => [
				'isoName' => 'Rwa',
				'nativeName' => 'Rwa',
			],
			'SAH' => [
				'isoName' => 'Sakha',
				'nativeName' => 'Sakha',
			],
			'SAQ' => [
				'isoName' => 'Samburu',
				'nativeName' => 'Samburu',
			],
			'SAT' => [
				'isoName' => 'Santali',
				'nativeName' => 'Santali',
			],
			'SBP' => [
				'isoName' => 'Sangu',
				'nativeName' => 'Sangu',
			],
			'SCR' => [
				'isoName' => 'Serbo Croatian',
				'nativeName' => 'Serbo Croatian',
			],
			'SEH' => [
				'isoName' => 'Sena',
				'nativeName' => 'Sena',
			],
			'SES' => [
				'isoName' => 'Koyraboro Senni',
				'nativeName' => 'Koyraboro Senni',
			],
			'SGS' => [
				'isoName' => 'Samogitian',
				'nativeName' => 'Samogitian',
			],
			'SHI' => [
				'isoName' => 'Tachelhit',
				'nativeName' => 'Tachelhit',
			],
			'SHN' => [
				'isoName' => 'Shan',
				'nativeName' => 'Shan',
			],
			'SHS' => [
				'isoName' => 'Shuswap',
				'nativeName' => 'Shuswap',
			],
			'SID' => [
				'isoName' => 'Sidamo',
				'nativeName' => 'Sidamo',
			],
			'SMN' => [
				'isoName' => 'Inari Sami',
				'nativeName' => 'Inari Sami',
			],
			'SZL' => [
				'isoName' => 'Silesian',
				'nativeName' => 'Silesian',
			],
			'TCY' => [
				'isoName' => 'Tulu',
				'nativeName' => 'Tulu',
			],
			'TEO' => [
				'isoName' => 'Teso',
				'nativeName' => 'Teso',
			],
			'TET' => [
				'isoName' => 'Tetum',
				'nativeName' => 'Tetum',
			],
			'THE' => [
				'isoName' => 'Chitwania Tharu',
				'nativeName' => 'Chitwania Tharu',
			],
			'TIG' => [
				'isoName' => 'Tigre',
				'nativeName' => 'Tigre',
			],
			'TLH' => [
				'isoName' => 'Klingon',
				'nativeName' => 'tlhIngan Hol',
			],
			'TPI' => [
				'isoName' => 'Tok Pisin',
				'nativeName' => 'Tok Pisin',
			],
			'TWQ' => [
				'isoName' => 'Tasawaq',
				'nativeName' => 'Tasawaq',
			],
			'TZL' => [
				'isoName' => 'Talossan',
				'nativeName' => 'Talossan',
			],
			'TZM' => [
				'isoName' => 'Tamazight, Central Atlas',
				'nativeName' => 'ⵜⵎⴰⵣⵉⵖⵜ',
			],
			'UNM' => [
				'isoName' => 'Unami',
				'nativeName' => 'Unami',
			],
			'VAI' => [
				'isoName' => 'Vai',
				'nativeName' => 'Vai',
			],
			'VUN' => [
				'isoName' => 'Vunjo',
				'nativeName' => 'Vunjo',
			],
			'WAE' => [
				'isoName' => 'Walser',
				'nativeName' => 'Walser',
			],
			'WAL' => [
				'isoName' => 'Wolaytta',
				'nativeName' => 'Wolaytta',
			],
			'XOG' => [
				'isoName' => 'Soga',
				'nativeName' => 'Soga',
			],
			'YAV' => [
				'isoName' => 'Yangben',
				'nativeName' => 'Yangben',
			],
			'YUE' => [
				'isoName' => 'Cantonese',
				'nativeName' => 'Cantonese',
			],
			'YUW' => [
				'isoName' => 'Yau (Morobe Province)',
				'nativeName' => 'Yau (Morobe Province)',
			],
			'ZGH' => [
				'isoName' => 'Standard Moroccan Tamazight',
				'nativeName' => 'Standard Moroccan Tamazight',
			],
		]);
	}
}
