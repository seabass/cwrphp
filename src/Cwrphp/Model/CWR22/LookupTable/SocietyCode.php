<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class SocietyCode extends \Cwrphp\Model\BaseLookupTable
{
	// CWR08-3615R1
	// https://members.cisac.org/CisacPortal/consulterDocument.do?id=41805

	public function findByCode($code)
	{
		foreach ($this->getData() as $key => $item) {
			if ($item['code'] == $code) {
				return $key;
			}
		}
		return false;
	}
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'0' => [
				"code" => "DP",
				"description" => "Public Domain",
			],
			'1' => [
				"code" => "ACUM",
				"description" => "Israel",
			],
			'2' => [
				"code" => "ADDAF",
				"description" => "Brazil",
			],
			'3' => [
				"code" => "AEPI",
				"description" => "Greece",
			],
			'4' => [
				"code" => "AGADU",
				"description" => "Uruguay",
			],
			'5' => [
				"code" => "AKM",
				"description" => "Austria",
			],
			'6' => [
				"code" => "BUCUDA",
				"description" => "Central Afr Rep",
			],
			'7' => [
				"code" => "APDAYC",
				"description" => "Peru",
			],
			'8' => [
				"code" => "APRA",
				"description" => "Australia",
			],
			'9' => [
				"code" => "ARTISJUS",
				"description" => "Hungary",
			],
			'10' => [
				"code" => "ASCAP",
				"description" => "USA",
			],
			'11' => [
				"code" => "AUSTRO-MECHANA",
				"description" => "Austria",
			],
			'12' => [
				"code" => "AMCOS",
				"description" => "Australia",
			],
			'13' => [
				"code" => "AWA",
				"description" => "German Dem Rep",
			],
			'14' => [
				"code" => "ARGENTORES",
				"description" => "Argentina",
			],
			'15' => [
				"code" => "APA",
				"description" => "Paraguay",
			],
			'16' => [
				"code" => "BUMDA",
				"description" => "Mali",
			],
			'17' => [
				"code" => "AMRA",
				"description" => "USA",
			],
			'18' => [
				"code" => "BGDA",
				"description" => "Guinea",
			],
			'19' => [
				"code" => "BMDA",
				"description" => "Morocco",
			],
			'20' => [
				"code" => "SODRAC",
				"description" => "Canada",
			],
			'21' => [
				"code" => "BMI",
				"description" => "USA",
			],
			'22' => [
				"code" => "MCSN",
				"description" => "Nigeria",
			],
			'23' => [
				"code" => "BUMA",
				"description" => "Netherlands",
			],
			'24' => [
				"code" => "BURIDA",
				"description" => "Ivory Coast",
			],
			'25' => [
				"code" => "BSDA",
				"description" => "Senegal",
			],
			'26' => [
				"code" => "CASH",
				"description" => "Hong Kong",
			],
			'27' => [
				"code" => "CAPAC",
				"description" => "Canada",
			],
			'28' => [
				"code" => "LITA",
				"description" => "Slovakia",
			],
			'29' => [
				"code" => "SCD",
				"description" => "Chile",
			],
			'30' => [
				"code" => "AMAR",
				"description" => "Brazil",
			],
			'31' => [
				"code" => "DILIA",
				"description" => "Czech Republic",
			],
			'32' => [
				"code" => "FILSCAP",
				"description" => "Philippines",
			],
			'33' => [
				"code" => "OMDA",
				"description" => "Madagascar",
			],
			'34' => [
				"code" => "HARRY FOX AGENCY",
				"description" => "USA",
			],
			'35' => [
				"code" => "GEMA",
				"description" => "German Fed Rep",
			],
			'36' => [
				"code" => "IPRS",
				"description" => "India",
			],
			'37' => [
				"code" => "BUBEDRA",
				"description" => "Benin",
			],
			'38' => [
				"code" => "JASRAC",
				"description" => "Japan",
			],
			'39' => [
				"code" => "MUSICAUTOR",
				"description" => "Bulgaria",
			],
			'40' => [
				"code" => "KODA",
				"description" => "Denmark",
			],
			'41' => [
				"code" => "LITERAR-MECHANA",
				"description" => "Austria",
			],
			'42' => [
				"code" => "LVG",
				"description" => "Austria",
			],
			'43' => [
				"code" => "MCSK",
				"description" => "Kenya",
			],
			'44' => [
				"code" => "MCPS",
				"description" => "United Kingdom",
			],
			'45' => [
				"code" => "BBDA",
				"description" => "Burkina Faso",
			],
			'46' => [
				"code" => "MRS",
				"description" => "United Kingdom",
			],
			'47' => [
				"code" => "BCDA",
				"description" => "Congo",
			],
			'48' => [
				"code" => "NCB",
				"description" => "Scandinavia",
			],
			'49' => [
				"code" => "ONDA",
				"description" => "Algeria",
			],
			'50' => [
				"code" => "OSA",
				"description" => "Czech Republic",
			],
			'51' => [
				"code" => "PROLITTERIS",
				"description" => "Switzerland",
			],
			'52' => [
				"code" => "PRS",
				"description" => "United Kingdom",
			],
			'53' => [
				"code" => "PROCAN",
				"description" => "Canada",
			],
			'54' => [
				"code" => "ALCS",
				"description" => "United Kingdom",
			],
			'55' => [
				"code" => "SABAM",
				"description" => "Belgium",
			],
			'56' => [
				"code" => "SACD",
				"description" => "France",
			],
			'57' => [
				"code" => "SACERAU",
				"description" => "Egypt",
			],
			'58' => [
				"code" => "SACEM",
				"description" => "France",
			],
			'59' => [
				"code" => "SACM",
				"description" => "Mexico",
			],
			'60' => [
				"code" => "SACVEN",
				"description" => "Venezuela",
			],
			'61' => [
				"code" => "SADAIC",
				"description" => "Argentina",
			],
			'62' => [
				"code" => "SADEMBRA",
				"description" => "Brazil",
			],
			'63' => [
				"code" => "SAMRO",
				"description" => "South Africa",
			],
			'64' => [
				"code" => "SOKOJ",
				"description" => "Yugoslavia",
			],
			'65' => [
				"code" => "SAYCE",
				"description" => "Ecuador",
			],
			'66' => [
				"code" => "SBACEM",
				"description" => "Brazil",
			],
			'67' => [
				"code" => "SBAT",
				"description" => "Brazil",
			],
			'69' => [
				"code" => "SPA",
				"description" => "Portugal",
			],
			'70' => [
				"code" => "SOGEM",
				"description" => "Mexico",
			],
			'71' => [
				"code" => "SESAC",
				"description" => "USA",
			],
			'72' => [
				"code" => "SGAE",
				"description" => "Spain",
			],
			'73' => [
				"code" => "SCAM",
				"description" => "France",
			],
			'74' => [
				"code" => "SIAE",
				"description" => "Italy",
			],
			'75' => [
				"code" => "SUISSIMAGE",
				"description" => "Switzerland",
			],
			'76' => [
				"code" => "ACEMLA",
				"description" => "Puerto Rico",
			],
			'77' => [
				"code" => "STEF",
				"description" => "Iceland",
			],
			'78' => [
				"code" => "STEMRA",
				"description" => "Netherlands",
			],
			'79' => [
				"code" => "STIM",
				"description" => "Sweden",
			],
			'80' => [
				"code" => "SUISA",
				"description" => "Switzerland",
			],
			'81' => [
				"code" => "SARRAL",
				"description" => "South Africa",
			],
			'82' => [
				"code" => "OTPDA",
				"description" => "Tunisia",
			],
			'83' => [
				"code" => "SONECA",
				"description" => "Zaire",
			],
			'84' => [
				"code" => "SAYCO",
				"description" => "Columbia",
			],
			'85' => [
				"code" => "SOZA",
				"description" => "Slovakia",
			],
			'86' => [
				"code" => "SICAM",
				"description" => "Brazil",
			],
			'87' => [
				"code" => "SPACEMF",
				"description" => "French Polynesia",
			],
			'88' => [
				"code" => "CMRRA",
				"description" => "Canada",
			],
			'89' => [
				"code" => "TEOSTO",
				"description" => "Finland",
			],
			'90' => [
				"code" => "TONO",
				"description" => "Norway",
			],
			'91' => [
				"code" => "SSA",
				"description" => "Switzerland",
			],
			'92' => [
				"code" => "SOCINADA",
				"description" => "Cameroon Rep",
			],
			'93' => [
				"code" => "UBC",
				"description" => "Brazil",
			],
			'94' => [
				"code" => "RAO",
				"description" => "Russia",
			],
			'95' => [
				"code" => "VG WORT",
				"description" => "German",
			],
			'96' => [
				"code" => "COTT",
				"description" => "Trinidad & Tobago",
			],
			'97' => [
				"code" => "ZAIKS",
				"description" => "Poland",
			],
			'98' => [
				"code" => "ZIMRA",
				"description" => "Zimbabwe",
			],
			'99' => [
				"code" => "NS",
				"description" => "SOCAN 101 Canada",
			],
			'102' => [
				"code" => "NASCAM",
				"description" => "Namibia",
			],
			'103' => [
				"code" => "ACDAM",
				"description" => "Cuba",
			],
			'104' => [
				"code" => "MACP",
				"description" => "Malaysia",
			],
			'105' => [
				"code" => "MASA",
				"description" => "Mauritius",
			],
			'106' => [
				"code" => "COMPASS",
				"description" => "Singapore",
			],
			'107' => [
				"code" => "ACAM",
				"description" => "Costa Rica",
			],
			'108' => [
				"code" => "CHA",
				"description" => "Taiwan",
			],
			'109' => [
				"code" => "KCI",
				"description" => "Indonesia",
			],
			'110' => [
				"code" => "LATGA-A",
				"description" => "Lithuania",
			],
			'111' => [
				"code" => "HDS-ZAMP",
				"description" => "Croatia",
			],
			'112' => [
				"code" => "SAZAS",
				"description" => "Slovenia",
			],
			'113' => [
				"code" => "LAA",
				"description" => "Latvia",
			],
			'114' => [
				"code" => "AGAYC",
				"description" => "Guatemala",
			],
			'115' => [
				"code" => "UCMR-ADA",
				"description" => "Romania",
			],
			'116' => [
				"code" => "EAU",
				"description" => "Estonia",
			],
			'117' => [
				"code" => "MESAM",
				"description" => "Turkey",
			],
			'118' => [
				"code" => "KOMCA",
				"description" => "South Korea",
			],
			'119' => [
				"code" => "MCSC",
				"description" => "China",
			],
			'120' => [
				"code" => "LIRA",
				"description" => "Netherlands",
			],
			'121' => [
				"code" => "VDFS",
				"description" => "Austria",
			],
			'122' => [
				"code" => "AKKA/LAA",
				"description" => "Latvia",
			],
			'123' => [
				"code" => "COSGA",
				"description" => "Ghana",
			],
			'124' => [
				"code" => "COSOMA",
				"description" => "Malawi",
			],
			'125' => [
				"code" => "BNDA",
				"description" => "Niger",
			],
			'126' => [
				"code" => "MCT",
				"description" => "Thailand",
			],
			'127' => [
				"code" => "ALBAUTOR",
				"description" => "Albania",
			],
			'128' => [
				"code" => "IMRO",
				"description" => "Ireland",
			],
			'129' => [
				"code" => "SOBODAYCOM",
				"description" => "Bolivia",
			],
			'130' => [
				"code" => "BUTODRA",
				"description" => "Togo",
			],
			'131' => [
				"code" => "SADA",
				"description" => "Greece",
			],
			'132' => [
				"code" => "BILD-KUNST",
				"description" => "German Federal Republic",
			],
			'133' => [
				"code" => "ZAMCOPS",
				"description" => "Zambia",
			],
			'134' => [
				"code" => "SLPRS",
				"description" => "Sri Lanka",
			],
			'135' => [
				"code" => "SADH",
				"description" => "Greece",
			],
			'136' => [
				"code" => "ZAMP",
				"description" => "Macedonia",
			],
			'137' => [
				"code" => "SOFAM",
				"description" => "Belgium",
			],
			'138' => [
				"code" => "KOPIOSTO",
				"description" => "Finland",
			],
			'139' => [
				"code" => "COPY-DAN BILLEDKUNST",
				"description" => "Denmark",
			],
			'140' => [
				"code" => "UACRR",
				"description" => "Ukraine",
			],
			'141' => [
				"code" => "ATN",
				"description" => "Chile (formerly known as GESATCH)",
			],
			'142' => [
				"code" => "DALRO",
				"description" => "South Africa",
			],
			'143' => [
				"code" => "TEATERAUTOR",
				"description" => "Bulgaria",
			],
			'144' => [
				"code" => "HAA",
				"description" => "Croatia",
			],
			'145' => [
				"code" => "DPRS",
				"description" => "United Kingdom",
			],
			'146' => [
				"code" => "SPAC",
				"description" => "Panama",
			],
			'147' => [
				"code" => "FILMAUTOR",
				"description" => "Bulgaria",
			],
			'148' => [
				"code" => "ADAGP",
				"description" => "France",
			],
			'149' => [
				"code" => "ARS",
				"description" => "USA",
			],
			'150' => [
				"code" => "BEELDRECHT",
				"description" => "Netherlands",
			],
			'151' => [
				"code" => "BONO",
				"description" => "Norway",
			],
			'152' => [
				"code" => "BUS",
				"description" => "Sweden",
			],
			'153' => [
				"code" => "DACS",
				"description" => "United Kingdom",
			],
			'154' => [
				"code" => "HUNGART",
				"description" => "Hungary",
			],
			'155' => [
				"code" => "SOMAAP",
				"description" => "Mexico",
			],
			'156' => [
				"code" => "VAGA",
				"description" => "USA",
			],
			'157' => [
				"code" => "VBK",
				"description" => "Austria",
			],
			'158' => [
				"code" => "VEGAP",
				"description" => "Spain",
			],
			'159' => [
				"code" => "VISCOPY",
				"description" => "Australia",
			],
			'160' => [
				"code" => "RUPIS",
				"description" => "Belarus",
			],
			'161' => [
				"code" => "MUST",
				"description" => "Taiwan (Province Of China)",
			],
			'162' => [
				"code" => "AMPAL",
				"description" => "Australia",
			],
			'163' => [
				"code" => "APG-JAPAN",
				"description" => "Japan",
			],
			'164' => [
				"code" => "APSAV",
				"description" => "Peru",
			],
			'165' => [
				"code" => "ATN",
				"description" => "Chile",
			],
			'166' => [
				"code" => "AUTORARTE",
				"description" => "Venezuela",
			],
			'167' => [
				"code" => "BURAFO",
				"description" => "Netherlands",
			],
			'168' => [
				"code" => "CAL",
				"description" => "Australia",
			],
			'169' => [
				"code" => "COSCAP",
				"description" => "Barbados",
			],
			'170' => [
				"code" => "CPSN",
				"description" => "Nepal",
			],
			'171' => [
				"code" => "CREAIMAGEN",
				"description" => "Chile",
			],
			'172' => [
				"code" => "DGA",
				"description" => "United States",
			],
			'173' => [
				"code" => "DIRECTORES",
				"description" => "Mexico",
			],
			'174' => [
				"code" => "FLIM JUS",
				"description" => "Hungary",
			],
			'175' => [
				"code" => "COPYRO",
				"description" => "Romania",
			],
			'176' => [
				"code" => "JACAP",
				"description" => "Jamaica",
			],
			'177' => [
				"code" => "KAZAK",
				"description" => "Kazakhstan",
			],
			'178' => [
				"code" => "KOSA",
				"description" => "Korea Republic Of",
			],
			'179' => [
				"code" => "KUVASTO",
				"description" => "Finland",
			],
			'180' => [
				"code" => "MUSIKEDITION",
				"description" => "Austria",
			],
			'181' => [
				"code" => "NMPA",
				"description" => "United States",
			],
			'182' => [
				"code" => "PAPPRI",
				"description" => "Indonesia",
			],
			'183' => [
				"code" => "SACK",
				"description" => "Korea Republic Of",
			],
			'184' => [
				"code" => "SARTEC",
				"description" => "Canada",
			],
			'185' => [
				"code" => "SESAM",
				"description" => "France",
			],
			'186' => [
				"code" => "SGDL",
				"description" => "France",
			],
			'187' => [
				"code" => "SNAC",
				"description" => "France",
			],
			'188' => [
				"code" => "SOCIETE DE L’IMAGE",
				"description" => "France",
			],
			'189' => [
				"code" => "SOCINPRO",
				"description" => "Brazil",
			],
			'190' => [
				"code" => "SOPE",
				"description" => "Greece",
			],
			'191' => [
				"code" => "SPACQ",
				"description" => "Canada",
			],
			'192' => [
				"code" => "SFF",
				"description" => "Sweden",
			],
			'193' => [
				"code" => "THE SOCIETY OF AUTHORS",
				"description" => "United Kingdom",
			],
			'194' => [
				"code" => "UFFICIO LEGALE",
				"description" => "Holy See (Vatican City State)",
			],
			'195' => [
				"code" => "VEVAM",
				"description" => "Netherlands",
			],
			'196' => [
				"code" => "WGA",
				"description" => "United States",
			],
			'197' => [
				"code" => "WGJ",
				"description" => "Japan",
			],
			'198' => [
				"code" => "ZAMP",
				"description" => "Slovenia",
			],
			'199' => [
				"code" => "ZAPA",
				"description" => "Poland",
			],
			'200' => [
				"code" => "MSG",
				"description" => "Turkey",
			],
			'201' => [
				"code" => "ABRAMUS",
				"description" => "Brazil",
			],
			'202' => [
				"code" => "ASDAC",
				"description" => "Moldova - Republic Of",
			],
			'203' => [
				"code" => "AWGACS",
				"description" => "Australia",
			],
			'204' => [
				"code" => "SAS",
				"description" => "Georgia",
			],
			'205' => [
				"code" => "SODART",
				"description" => "Canada",
			],
			'206' => [
				"code" => "SUOMEN KIRJAILIJALIITTO",
				"description" => "Finland",
			],
			'207' => [
				"code" => "THE AUTHOR'S REGISTRY INC.",
				"description" => "United States",
			],
			'208' => [
				"code" => "SGA",
				"description" => "Guinea-Bissau",
			],
			'209' => [
				"code" => "ARMAUTHOR",
				"description" => "Armenia",
			],
			'210' => [
				"code" => "ACCESS",
				"description" => "Canada (Formerly CANCOPY)",
			],
			'212' => [
				"code" => "CSCS",
				"description" => "Canada",
			],
			'213' => [
				"code" => "DRCC",
				"description" => "Canada",
			],
			'214' => [
				"code" => "HMS",
				"description" => "Saint Lucia",
			],
			'215' => [
				"code" => "KYRGYZPATENT",
				"description" => "Kyrgyzstan",
			],
			'216' => [
				"code" => "SQN",
				"description" => "Bosnia And Herzegovina",
			],
			'217' => [
				"code" => "ABRAC",
				"description" => "Brazil",
			],
			'218' => [
				"code" => "ANACIM",
				"description" => "Brazil",
			],
			'219' => [
				"code" => "ASSIM",
				"description" => "Brazil",
			],
			'220' => [
				"code" => "ATIDA",
				"description" => "Brazil",
			],
			'221' => [
				"code" => "SABEM",
				"description" => "Brazil",
			],
			'222' => [
				"code" => "FONOPERU",
				"description" => "Peru",
			],
			'223' => [
				"code" => "COSOTA",
				"description" => "Tanzania, United Republic Of",
			],
			'224' => [
				"code" => "SOMAS",
				"description" => "Mozambique",
			],
			'225' => [
				"code" => "SAIF",
				"description" => "France",
			],
			'226' => [
				"code" => "AACIMH",
				"description" => "Honduras",
			],
			'227' => [
				"code" => "SGACEDOM",
				"description" => "Dominican Republic",
			],
			'228' => [
				"code" => "ROMS",
				"description" => "Russian Federation",
			],
			'229' => [
				"code" => "ICG",
				"description" => "United States",
			],
			'230' => [
				"code" => "ADAVIS",
				"description" => "Cuba",
			],
			'231' => [
				"code" => "AUTVIS",
				"description" => "Brazil",
			],
			'232' => [
				"code" => "GESTOR",
				"description" => "Czech Republic",
			],
			'233' => [
				"code" => "SACEMLUXEMBOURG",
				"description" => "Luxembourg",
			],
			'234' => [
				"code" => "UCOSO",
				"description" => "Uganda",
			],
			'235' => [
				"code" => "SACENC",
				"description" => "France",
			],
			'300' => [
				"code" => "WID CENTRE",
				"description" => "United States",
			],
			'301' => [
				"code" => "GESAC",
				"description" => "Belgium",
			],
			'302' => [
				"code" => "LATINAUTOR",
				"description" => "Uruguay",
			],
			'303' => [
				"code" => "NORD-DOC",
				"description" => "Sweden",
			],
			'304' => [
				"code" => "SONGCODE",
				"description" => "United States",
			],
			'305' => [
				"code" => "IMJV",
				"description" => "Netherlands",
			],
			'306' => [
				"code" => "CCL",
				"description" => "Trinidad And Tobago",
			],
			'307' => [
				"code" => "MISASIA",
				"description" => "Singapore",
			],
			'308' => [
				"code" => "ECAD",
				"description" => "Brazil",
			],
			'309' => [
				"code" => "LATINNET",
				"description" => "Spain",
			],
			'310' => [
				"code" => "DIVA",
				"description" => "Hong Kong",
			],
		]);
	}
}
