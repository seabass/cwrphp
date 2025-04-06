<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class SenderId extends BaseLookupTable
{
	// CWR06-1972
	// https://members.cisac.org/CisacPortal/consulterDocument.do?id=8558
	// Updates occasionally
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			"585500247" => [
				"SenderName" =>  "Royal Flame Music Gmbh",
				"SenderID" => "585500247",
				"Code"	=> "104",
			],
			"869779543" => [
				"SenderName" =>  "Rdb Conseil Rights Management",
				"SenderID" => "869779543",
				"Code"	=> "112",
			],
			"431857846" => [
				"SenderName" =>  "16 Art",
				"SenderID" => "431857846",
				"Code"	=> "16A",
			],
			"444258652" => [
				"SenderName" =>  "One Seven Publishing Aps",
				"SenderID" => "444258652",
				"Code"	=> "17P",
			],
			"450628759" => [
				"SenderName" =>  "Les Editions Du 22 Decembre",
				"SenderID" => "450628759",
				"Code"	=> "22D",
			],
			"1050225416" => [
				"SenderName" =>  "3tone Publishing Limited",
				"SenderID" => "1050225416",
				"Code"	=> "3TO",
			],
			"814224861" => [
				"SenderName" =>  "Mmp.Mute.Music.Publishing E.K.",
				"SenderID" => "814224861",
				"Code"	=> "468",
			],
			"293165943" => [
				"SenderName" =>  "4AD Music Limited",
				"SenderID" => "293165943",
				"Code"	=> "4AD",
			],
			"492182346" => [
				"SenderName" =>  "5mm Publishing",
				"SenderID" => "492182346",
				"Code"	=> "5MM",
			],
			"792755298" => [
				"SenderName" =>  "Seegang Musik Musikverlag E.K.",
				"SenderID" => "792755298",
				"Code"	=> "772",
			],
			"1213665769" => [
				"SenderName" =>  "7-Cut Music Publishing",
				"SenderID" => "1213665769",
				"Code"	=> "7CU",
			],
			"434925547" => [
				"SenderName" =>  "A A C Attention Aux Chiens",
				"SenderID" => "434925547",
				"Code"	=> "AAC",
			],
			"69817433" => [
				"SenderName" =>  "AIR EDEL ASSOCIATES LTD",
				"SenderID" => "69817433",
				"Code"	=> "AAL",
			],
			"711581465" => [
				"SenderName" =>  "Ceg Rights Usa",
				"SenderID" => "711581465",
				"Code"	=> "AAL",
			],
			"594786287" => [
				"SenderName" =>  "Airlane Avenue Music",
				"SenderID" => "594786287",
				"Code"	=> "AAM",
			],
			"868797449" => [
				"SenderName" =>  "Ambitious Media Productions",
				"SenderID" => "868797449",
				"Code"	=> "AAP",
			],
			"722094072" => [
				"SenderName" =>  "Altitude Balloon",
				"SenderID" => "722094072",
				"Code"	=> "AB",
			],
			"732044477" => [
				"SenderName" =>  "Abbesses Music Publishing",
				"SenderID" => "732044477",
				"Code"	=> "ABB",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"858918083" => [
				"SenderName" =>  "Editions Abinger Sprl",
				"SenderID" => "858918083",
				"Code"	=> "ABI",
			],
			"56388746" => [
				"SenderName" =>  "Abkco Music Inc",
				"SenderID" => "56388746",
				"Code"	=> "ABM",
			],
			"420344502" => [
				"SenderName" =>  "ABOOD MUSIC LIMITED",
				"SenderID" => "420344502",
				"Code"	=> "ABO",
			],
			"868692763" => [
				"SenderName" =>  "Alba Blue Music Publishing",
				"SenderID" => "868692763",
				"Code"	=> "ABP",
			],
			"1016785656" => [
				"SenderName" =>  "Alba Blue Music Services Llc",
				"SenderID" => "1016785656",
				"Code"	=> "ABP",
			],
			"1018265873" => [
				"SenderName" =>  "Alba Blue Uk Publishing",
				"SenderID" => "1018265873",
				"Code"	=> "ABP",
			],
			"1059920247" => [
				"SenderName" =>  "Alba Canada Music Publishing",
				"SenderID" => "1059920247",
				"Code"	=> "ABP",
			],
			"1009171593" => [
				"SenderName" =>  "Alba Ireland Music Publishing",
				"SenderID" => "1009171593",
				"Code"	=> "ABP",
			],
			"1012086121" => [
				"SenderName" =>  "Alba Koda Music Publishing",
				"SenderID" => "1012086121",
				"Code"	=> "ABP",
			],
			"1010614137" => [
				"SenderName" =>  "Alba Scandinavia Music Publishing",
				"SenderID" => "1010614137",
				"Code"	=> "ABP",
			],
			"868750192" => [
				"SenderName" =>  "Blue Alba Music Publishing",
				"SenderID" => "868750192",
				"Code"	=> "ABP",
			],
			"1220599957" => [
				"SenderName" =>  "Montura Brazil Music Publishing",
				"SenderID" => "1220599957",
				"Code"	=> "ABP",
			],
			"1208503879" => [
				"SenderName" =>  "Montura France Music Publishing",
				"SenderID" => "1208503879",
				"Code"	=> "ABP",
			],
			"1202180615" => [
				"SenderName" =>  "Montura Music Services",
				"SenderID" => "1202180615",
				"Code"	=> "ABP",
			],
			"1102334131" => [
				"SenderName" =>  "Abramus Digital Servicos De Identificacao De Repertorio Ltda",
				"SenderID" => "1102334131",
				"Code"	=> "ABR",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"546303074" => [
				"SenderName" =>  "Absilone Technologies",
				"SenderID" => "546303074",
				"Code"	=> "ABS",
			],
			"606033489" => [
				"SenderName" =>  "Accorder Music Publishing America",
				"SenderID" => "606033489",
				"Code"	=> "ACC",
			],
			"574766600" => [
				"SenderName" =>  "Accorder Music Publishing Ltd",
				"SenderID" => "574766600",
				"Code"	=> "ACC",
			],
			"1089418623" => [
				"SenderName" =>  "Abc Frontier Inc",
				"SenderID" => "1089418623",
				"Code"	=> "ACF",
			],
			"600491389" => [
				"SenderName" =>  "Galleryac Music",
				"SenderID" => "600491389",
				"Code"	=> "ACM",
			],
			"1033930195" => [
				"SenderName" =>  "Alternativas De Contenido S L",
				"SenderID" => "1033930195",
				"Code"	=> "ACO",
			],
			"389351814" => [
				"SenderName" =>  "Alcus",
				"SenderID" => "389351814",
				"Code"	=> "ACS",
			],
			"632147961" => [
				"SenderName" =>  "ACTIVE MUSIC PUBLISHING PTY LTD",
				"SenderID" => "632147961",
				"Code"	=> "ACT",
			],
			"293839320" => [
				"SenderName" =>  "Adrenalin Sounds Pty Ltd",
				"SenderID" => "293839320",
				"Code"	=> "AD",
			],
			"1063954154" => [
				"SenderName" =>  "Audiomachine",
				"SenderID" => "1063954154",
				"Code"	=> "ADM",
			],
			"397373707" => [
				"SenderName" =>  "Brighton Street Music",
				"SenderID" => "397373707",
				"Code"	=> "ADM",
			],
			"496384600" => [
				"SenderName" =>  "Naomiville Music",
				"SenderID" => "496384600",
				"Code"	=> "ADM",
			],
			"485167426" => [
				"SenderName" =>  "Trailer Machine Music",
				"SenderID" => "485167426",
				"Code"	=> "ADM",
			],
			"809352631" => [
				"SenderName" =>  "The Audio Kitchen Berlin",
				"SenderID" => "809352631",
				"Code"	=> "ADO",
			],
			"1076812156" => [
				"SenderName" =>  "Abc Digital Publishing",
				"SenderID" => "1076812156",
				"Code"	=> "ADP",
			],
			"343202113" => [
				"SenderName" =>  "Adria K Music",
				"SenderID" => "343202113",
				"Code"	=> "ADR",
			],
			"571046465" => [
				"SenderName" =>  "A AND E TELEVISION NETWORKS",
				"SenderID" => "571046465",
				"Code"	=> "AE",
			],
			"439458227" => [
				"SenderName" =>  "AETN MUSIC PUBLISHING",
				"SenderID" => "439458227",
				"Code"	=> "AE",
			],
			"563705052" => [
				"SenderName" =>  "AETN UK MUSIC PUBLISHING",
				"SenderID" => "563705052",
				"Code"	=> "AE",
			],
			"438585813" => [
				"SenderName" =>  "ESCAPE THE ORDINARY MUSIC",
				"SenderID" => "438585813",
				"Code"	=> "AE",
			],
			"451851458" => [
				"SenderName" =>  "HTV MUSIC",
				"SenderID" => "451851458",
				"Code"	=> "AE",
			],
			"606880144" => [
				"SenderName" =>  "Arcadia Entertainment Muzik Ve Belgesel Pazarlama Ltd Sti",
				"SenderID" => "606880144",
				"Code"	=> "AEM",
			],
			"796418492" => [
				"SenderName" =>  "Africori Sa",
				"SenderID" => "796418492",
				"Code"	=> "AFI",
			],
			"614700480" => [
				"SenderName" =>  "Amboss Film + Musik E.K.Scandinavia",
				"SenderID" => "614700480",
				"Code"	=> "AFK",
			],
			"511266881" => [
				"SenderName" =>  "Amboss Film + Musik E.K.",
				"SenderID" => "511266881",
				"Code"	=> "AFM",
			],
			"766878371" => [
				"SenderName" =>  "Africori Limited",
				"SenderID" => "766878371",
				"Code"	=> "AFR",
			],
			"726215459" => [
				"SenderName" =>  "Boom Sky Trade Pty Ltd",
				"SenderID" => "726215459",
				"Code"	=> "AFR",
			],
			"376205558" => [
				"SenderName" =>  "African Republic Strategic Partners (Pty) Ltd",
				"SenderID" => "376205558",
				"Code"	=> "AFS",
			],
			"376205656" => [
				"SenderName" =>  "Hitsville Africa",
				"SenderID" => "376205656",
				"Code"	=> "AFS",
			],
			"1152667749" => [
				"SenderName" =>  "Aimegmt",
				"SenderID" => "1152667749",
				"Code"	=> "AIM",
			],
			"538752522" => [
				"SenderName" =>  "AIRSTATE LTD",
				"SenderID" => "538752522",
				"Code"	=> "AIR",
			],
			"1032867859" => [
				"SenderName" =>  "Dh Co Ltd",
				"SenderID" => "1032867859",
				"Code"	=> "AKB",
			],
			"485086720" => [
				"SenderName" =>  "Akin Zaloznistvo In Storitve D O O",
				"SenderID" => "485086720",
				"Code"	=> "AKI",
			],
			"1012086121" => [
				"SenderName" =>  "Alba Koda Music Publishing",
				"SenderID" => "1012086121",
				"Code"	=> "AKM",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"721095663" => [
				"SenderName" =>  "Aks Co Ltd",
				"SenderID" => "721095663",
				"Code"	=> "AKS",
			],
			"361804176" => [
				"SenderName" =>  "Alternative Blueprint Music",
				"SenderID" => "361804176",
				"Code"	=> "ALB",
			],
			"60789262" => [
				"SenderName" =>  "Alchemical-Music Co",
				"SenderID" => "60789262",
				"Code"	=> "ALC",
			],
			"658100360" => [
				"SenderName" =>  "Allforone Music Sarl",
				"SenderID" => "658100360",
				"Code"	=> "ALF",
			],
			"511293878" => [
				"SenderName" =>  "Alter K",
				"SenderID" => "511293878",
				"Code"	=> "ALK",
			],
			"245975824" => [
				"SenderName" =>  "All Music Publishing",
				"SenderID" => "245975824",
				"Code"	=> "ALL",
			],
			"623117288" => [
				"SenderName" =>  "Alpha Music Publishing Uk Limited",
				"SenderID" => "623117288",
				"Code"	=> "ALP",
			],
			"361804274" => [
				"SenderName" =>  "Alternative Reality",
				"SenderID" => "361804274",
				"Code"	=> "ALR",
			],
			"756126240" => [
				"SenderName" =>  "Alvaro Music Bv",
				"SenderID" => "756126240",
				"Code"	=> "ALV",
			],
			"803150" => [
				"SenderName" =>  "AME MUSIKVERLAG EDWARD KASSNER GMBH",
				"SenderID" => "803150",
				"Code"	=> "AME",
			],
			"723469435" => [
				"SenderName" =>  "Atlas Music Group",
				"SenderID" => "723469435",
				"Code"	=> "AMG",
			],
			"747633515" => [
				"SenderName" =>  "Alibi Music Library Limited",
				"SenderID" => "747633515",
				"Code"	=> "AML",
			],
			"612692063" => [
				"SenderName" =>  "Angry Mob Music Llc D/B/A Angry Mob Music",
				"SenderID" => "612692063",
				"Code"	=> "AMM",
			],
			"677638098" => [
				"SenderName" =>  "Mob Mentality Music",
				"SenderID" => "677638098",
				"Code"	=> "AMM",
			],
			"613285464" => [
				"SenderName" =>  "Torches And Pitchforks Music",
				"SenderID" => "613285464",
				"Code"	=> "AMM",
			],
			"613824363" => [
				"SenderName" =>  "Songs Of The Blomerati",
				"SenderID" => "613824363",
				"Code"	=> "AMP",
			],
			"374849022" => [
				"SenderName" =>  "Approved Music Rights Management",
				"SenderID" => "374849022",
				"Code"	=> "AMR",
			],
			"36771961" => [
				"SenderName" =>  "AMPLITUDE EDITIONS MUSICALES",
				"SenderID" => "36771961",
				"Code"	=> "AMS",
			],
			"1072267959" => [
				"SenderName" =>  "Amusica Song Management",
				"SenderID" => "1072267959",
				"Code"	=> "AMU",
			],
			"1034777162" => [
				"SenderName" =>  "Abora Music Worldwide",
				"SenderID" => "1034777162",
				"Code"	=> "AMW",
			],
			"1157067749" => [
				"SenderName" =>  "Amazon Japan G K",
				"SenderID" => "1157067749",
				"Code"	=> "AMZ",
			],
			"1014823987" => [
				"SenderName" =>  "Anara Publishing Uk",
				"SenderID" => "1014823987",
				"Code"	=> "ANA",
			],
			"1041566" => [
				"SenderName" =>  "Angusa Music Co Ltd",
				"SenderID" => "1041566",
				"Code"	=> "ANG",
			],
			"853748010" => [
				"SenderName" =>  "Antfood Bv",
				"SenderID" => "853748010",
				"Code"	=> "ANT",
			],
			"125420903" => [
				"SenderName" =>  "Associated Production Music",
				"SenderID" => "125420903",
				"Code"	=> "AP",
			],
			"753029352" => [
				"SenderName" =>  "Amphibious Zoo (Uk) Limited",
				"SenderID" => "753029352",
				"Code"	=> "APH",
			],
			"221836292" => [
				"SenderName" =>  "Apollo Music",
				"SenderID" => "221836292",
				"Code"	=> "APL",
			],
			"1054275081" => [
				"SenderName" =>  "Asset Music Publishing Association",
				"SenderID" => "1054275081",
				"Code"	=> "APM",
			],
			"1062553183" => [
				"SenderName" =>  "Asset Music Publishing Works",
				"SenderID" => "1062553183",
				"Code"	=> "APM",
			],
			"500838968" => [
				"SenderName" =>  "Aporai Records Inc",
				"SenderID" => "500838968",
				"Code"	=> "APO",
			],
			"538783703" => [
				"SenderName" =>  "Aporetic Music Publishing",
				"SenderID" => "538783703",
				"Code"	=> "APO",
			],
			"380973432" => [
				"SenderName" =>  "Apl Publishing Gmbh",
				"SenderID" => "380973432",
				"Code"	=> "APP",
			],
			"834323649" => [
				"SenderName" =>  "Aparataje Music Group",
				"SenderID" => "834323649",
				"Code"	=> "APR",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"886963951" => [
				"SenderName" =>  "Aparataje Music Group Ac",
				"SenderID" => "886963951",
				"Code"	=> "APR",
			],
			"1213879841" => [
				"SenderName" =>  "Armada Publishing Usa",
				"SenderID" => "1213879841",
				"Code"	=> "APU",
			],
			"53670679" => [
				"SenderName" =>  "Arbos Musikverlag Prom Verlagsgesellschaft Mb",
				"SenderID" => "53670679",
				"Code"	=> "ARB",
			],
			"145452678" => [
				"SenderName" =>  "Arcadia (Msi)",
				"SenderID" => "145452678",
				"Code"	=> "ARC",
			],
			"1010642817" => [
				"SenderName" =>  "Artlist Original Music",
				"SenderID" => "1010642817",
				"Code"	=> "ARL",
			],
			"500843097" => [
				"SenderName" =>  "Annie Reed Music Ltd",
				"SenderID" => "500843097",
				"Code"	=> "ARM",
			],
			"894868260" => [
				"SenderName" =>  "Armada Publishing B.V.",
				"SenderID" => "894868260",
				"Code"	=> "ARP",
			],
			"682686891" => [
				"SenderName" =>  "Discovering Arts Music Group Edition",
				"SenderID" => "682686891",
				"Code"	=> "ART",
			],
			"669313814" => [
				"SenderName" =>  "Agencia Son Barcelona S L",
				"SenderID" => "669313814",
				"Code"	=> "ASB",
			],
			"736318340" => [
				"SenderName" =>  "Alcon Sleeping Giant",
				"SenderID" => "736318340",
				"Code"	=> "ASG",
			],
			"468909599" => [
				"SenderName" =>  "Asiabooboo Music",
				"SenderID" => "468909599",
				"Code"	=> "ASI",
			],
			"468164333" => [
				"SenderName" =>  "Grow Your Own Music",
				"SenderID" => "468164333",
				"Code"	=> "ASM",
			],
			"766660504" => [
				"SenderName" =>  "Modern Works Music Publishing",
				"SenderID" => "766660504",
				"Code"	=> "ASM",
			],
			"1213492188" => [
				"SenderName" =>  "Acupuncture Sound System",
				"SenderID" => "1213492188",
				"Code"	=> "ASS",
			],
			"87442160" => [
				"SenderName" =>  "International Aten Music",
				"SenderID" => "87442160",
				"Code"	=> "ATE",
			],
			"418870341" => [
				"SenderName" =>  "Atal Music Limited",
				"SenderID" => "418870341",
				"Code"	=> "ATM",
			],
			"292124184" => [
				"SenderName" =>  "At Publishing",
				"SenderID" => "292124184",
				"Code"	=> "ATP",
			],
			"152573673" => [
				"SenderName" =>  "Artsound",
				"SenderID" => "152573673",
				"Code"	=> "ATS",
			],
			"1002916503" => [
				"SenderName" =>  "Audilus Music",
				"SenderID" => "1002916503",
				"Code"	=> "AUD",
			],
			"385661525" => [
				"SenderName" =>  "Augusto Fortes Simao",
				"SenderID" => "385661525",
				"Code"	=> "AUG",
			],
			"558005946" => [
				"SenderName" =>  "Audiomicro Publishing",
				"SenderID" => "558005946",
				"Code"	=> "AUM",
			],
			"662273543" => [
				"SenderName" =>  "A-music eurl",
				"SenderID" => "662273543",
				"Code"	=> "AUN",
			],
			"606242674" => [
				"SenderName" =>  "Audio Network (Holland) B.V.",
				"SenderID" => "606242674",
				"Code"	=> "AUN",
			],
			"796038501" => [
				"SenderName" =>  "Audio Network Gmbh",
				"SenderID" => "796038501",
				"Code"	=> "AUN",
			],
			"864875678" => [
				"SenderName" =>  "Audio Network Japan K K",
				"SenderID" => "864875678",
				"Code"	=> "AUN",
			],
			"400327711" => [
				"SenderName" =>  "Audio Network Plc",
				"SenderID" => "400327711",
				"Code"	=> "AUN",
			],
			"1111421432" => [
				"SenderName" =>  "Aurign Inc",
				"SenderID" => "1111421432",
				"Code"	=> "AUR",
			],
			"1090769044" => [
				"SenderName" =>  "Aurign Publishing",
				"SenderID" => "1090769044",
				"Code"	=> "AUR",
			],
			"1228046865" => [
				"SenderName" =>  "Aux In Music",
				"SenderID" => "1228046865",
				"Code"	=> "AUX",
			],
			"741320677" => [
				"SenderName" =>  "Avalon Publishing Company",
				"SenderID" => "741320677",
				"Code"	=> "AVA",
			],
			"368312749" => [
				"SenderName" =>  "ARMIN AUDIO BV",
				"SenderID" => "368312749",
				"Code"	=> "AVB",
			],
			"457759896" => [
				"SenderName" =>  "Avenue Editorial Suisse",
				"SenderID" => "457759896",
				"Code"	=> "AVE",
			],
			"344251975" => [
				"SenderName" =>  "Another Victory Inc",
				"SenderID" => "344251975",
				"Code"	=> "AVI",
			],
			"612446277" => [
				"SenderName" =>  "Avex Music Publishing Inc",
				"SenderID" => "612446277",
				"Code"	=> "AVX",
			],
			"721890834" => [
				"SenderName" =>  "Wessel Alisa Musikverlag",
				"SenderID" => "721890834",
				"Code"	=> "AWM",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"571922832" => [
				"SenderName" =>  "Alliance Audiosparx",
				"SenderID" => "571922832",
				"Code"	=> "AX",
			],
			"148506663" => [
				"SenderName" =>  "Axile",
				"SenderID" => "148506663",
				"Code"	=> "AXI",
			],
			"1216153296" => [
				"SenderName" =>  "Ayo Alapocas Songs",
				"SenderID" => "1216153296",
				"Code"	=> "AYO",
			],
			"1096715334" => [
				"SenderName" =>  "Gestion Mignault Inc",
				"SenderID" => "1096715334",
				"Code"	=> "MTM",
			],
			"563351652" => [
				"SenderName" =>  "Back 2 Da Future Music",
				"SenderID" => "563351652",
				"Code"	=> "B2F",
			],
			"1145121402" => [
				"SenderName" =>  "Baco Music",
				"SenderID" => "1145121402",
				"Code"	=> "BAC",
			],
			"668314523" => [
				"SenderName" =>  "Baj Inc",
				"SenderID" => "668314523",
				"Code"	=> "BAJ",
			],
			"1153464370" => [
				"SenderName" =>  "Balandras Mouloudji Publishing Llc",
				"SenderID" => "1153464370",
				"Code"	=> "BAL",
			],
			"485092042" => [
				"SenderName" =>  "Broken Arrow Music Corporation",
				"SenderID" => "485092042",
				"Code"	=> "BAM",
			],
			"1134605683" => [
				"SenderName" =>  "Baranka Music B.V.",
				"SenderID" => "1134605683",
				"Code"	=> "BAR",
			],
			"722785724" => [
				"SenderName" =>  "BAVARIA MEDIA GMBH",
				"SenderID" => "722785724",
				"Code"	=> "BAV",
			],
			"48748541" => [
				"SenderName" =>  "Bridge Building Music Inc",
				"SenderID" => "48748541",
				"Code"	=> "BB",
			],
			"517074367" => [
				"SenderName" =>  "Bing Bang Boom Music Library",
				"SenderID" => "517074367",
				"Code"	=> "BBB",
			],
			"190718460" => [
				"SenderName" =>  "Big Bang And Fuzz Pty Ltd",
				"SenderID" => "190718460",
				"Code"	=> "BBF",
			],
			"1090334287" => [
				"SenderName" =>  "Backbeat Music International",
				"SenderID" => "1090334287",
				"Code"	=> "BBI",
			],
			"812741653" => [
				"SenderName" =>  "Big Branch Music Inc",
				"SenderID" => "812741653",
				"Code"	=> "BBM",
			],
			"1146329855" => [
				"SenderName" =>  "BBN Holding",
				"SenderID" => "1146329855",
				"Code"	=> "BBN",
			],
			"1051078688" => [
				"SenderName" =>  "Blonde Beats Music Publishing Limited",
				"SenderID" => "1051078688",
				"Code"	=> "BBP",
			],
			"470529551" => [
				"SenderName" =>  "Because Editions",
				"SenderID" => "470529551",
				"Code"	=> "BEC",
			],
			"669031729" => [
				"SenderName" =>  "Bedtracks Inc",
				"SenderID" => "669031729",
				"Code"	=> "BED",
			],
			"618102088" => [
				"SenderName" =>  "Beggars Music Limited",
				"SenderID" => "618102088",
				"Code"	=> "BEG",
			],
			"1133481777" => [
				"SenderName" =>  "Bella Figura Music Ltd",
				"SenderID" => "1133481777",
				"Code"	=> "BEL",
			],
			"1025348682" => [
				"SenderName" =>  "THEBESTMUSICCO",
				"SenderID" => "1025348682",
				"Code"	=> "BES",
			],
			"895760577" => [
				"SenderName" =>  "Beats Fresh Music",
				"SenderID" => "895760577",
				"Code"	=> "BF",
			],
			"51848081" => [
				"SenderName" =>  "Broken Fiddle Music Inc",
				"SenderID" => "51848081",
				"Code"	=> "BFM",
			],
			"127696446" => [
				"SenderName" =>  "BMG",
				"SenderID" => "127696446",
				"Code"	=> "BG",
			],
			"598230813" => [
				"SenderName" =>  "Big Music Machine",
				"SenderID" => "598230813",
				"Code"	=> "BGM",
			],
			"39985231" => [
				"SenderName" =>  "Boosey And Hawkes Inc",
				"SenderID" => "39985231",
				"Code"	=> "BHI",
			],
			"3696688" => [
				"SenderName" =>  "Boosey-And-Hawkes-Music-Publ-Ltd",
				"SenderID" => "3696688",
				"Code"	=> "BHM",
			],
			"1149277240" => [
				"SenderName" =>  "2826 Publishing Gmbh",
				"SenderID" => "1149277240",
				"Code"	=> "BHZ",
			],
			"3259516" => [
				"SenderName" =>  "Bixio Cemsa Edizioni Musicali Srl",
				"SenderID" => "3259516",
				"Code"	=> "BIC",
			],
			"88540449" => [
				"SenderName" =>  "Bixio Cesare Andrea Ed Mus Srl",
				"SenderID" => "88540449",
				"Code"	=> "BIC",
			],
			"3259712" => [
				"SenderName" =>  "Bixio S A M Edizioni Musicali S R L",
				"SenderID" => "3259712",
				"Code"	=> "BIC",
			],
			"64145590" => [
				"SenderName" =>  "Gale Italiana Edizioni Musicali S R L",
				"SenderID" => "64145590",
				"Code"	=> "BIC",
			],
			"47581856" => [
				"SenderName" =>  "Granadine Music Edizioni Musicali Srl",
				"SenderID" => "47581856",
				"Code"	=> "BIC",
			],
			"12520931" => [
				"SenderName" =>  "Grandi Firme Della Canzone Ed Mus S R L",
				"SenderID" => "12520931",
				"Code"	=> "BIC",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"41149607" => [
				"SenderName" =>  "Nido Edizioni Musicali S R L",
				"SenderID" => "41149607",
				"Code"	=> "BIC",
			],
			"38960848" => [
				"SenderName" =>  "Stero Oceania Edizioni Musicali S R L",
				"SenderID" => "38960848",
				"Code"	=> "BIC",
			],
			"609353056" => [
				"SenderName" =>  "Bind En Willink Bv",
				"SenderID" => "609353056",
				"Code"	=> "BIN",
			],
			"335716364" => [
				"SenderName" =>  "Bixio Music Group Ltd",
				"SenderID" => "335716364",
				"Code"	=> "BIX",
			],
			"55248283" => [
				"SenderName" =>  "Bucks Music Limited",
				"SenderID" => "55248283",
				"Code"	=> "BK",
			],
			"790133743" => [
				"SenderName" =>  "Bespoke Records Limited",
				"SenderID" => "790133743",
				"Code"	=> "BKR",
			],
			"204488674" => [
				"SenderName" =>  "Bug Music B V",
				"SenderID" => "204488674",
				"Code"	=> "BL",
			],
			"571724052" => [
				"SenderName" =>  "BUG MUSIC BENELUX B.V.",
				"SenderID" => "571724052",
				"Code"	=> "BL",
			],
			"571724150" => [
				"SenderName" =>  "BUG MUSIC BENELUX TQ",
				"SenderID" => "571724150",
				"Code"	=> "BL",
			],
			"572102286" => [
				"SenderName" =>  "BUG MUSIC BENELUX WINDSWEPT",
				"SenderID" => "572102286",
				"Code"	=> "BL",
			],
			"176871136" => [
				"SenderName" =>  "BUG MUSIC LIMITED",
				"SenderID" => "176871136",
				"Code"	=> "BL",
			],
			"555439430" => [
				"SenderName" =>  "Bleepmachine",
				"SenderID" => "555439430",
				"Code"	=> "BLP",
			],
			"42006925" => [
				"SenderName" =>  "Belletulipe Sa",
				"SenderID" => "42006925",
				"Code"	=> "BLT",
			],
			"602417391" => [
				"SenderName" =>  "Blue Island Productions",
				"SenderID" => "602417391",
				"Code"	=> "BLU",
			],
			"267686120" => [
				"SenderName" =>  "Blow Up Songs",
				"SenderID" => "267686120",
				"Code"	=> "BLW",
			],
			"533895718" => [
				"SenderName" =>  "The Bicycle Music Company",
				"SenderID" => "533895718",
				"Code"	=> "BM",
			],
			"362955534" => [
				"SenderName" =>  "Broma 16 Nl B.V.",
				"SenderID" => "362955534",
				"Code"	=> "BMA",
			],
			"161970171" => [
				"SenderName" =>  "BLUEWATER MUSIC CORP",
				"SenderID" => "161970171",
				"Code"	=> "BMC",
			],
			"779415595" => [
				"SenderName" =>  "Bailer Music Publishing Gmbh",
				"SenderID" => "779415595",
				"Code"	=> "BMD",
			],
			"791325921" => [
				"SenderName" =>  "Bam Fr Publishing",
				"SenderID" => "791325921",
				"Code"	=> "BMF",
			],
			"890287502" => [
				"SenderName" =>  "Bam Music Limited",
				"SenderID" => "890287502",
				"Code"	=> "BMF",
			],
			"719850221" => [
				"SenderName" =>  "Editions Laurier",
				"SenderID" => "719850221",
				"Code"	=> "BMF",
			],
			"711685448" => [
				"SenderName" =>  "Bibliotheque Music Ltd",
				"SenderID" => "711685448",
				"Code"	=> "BML",
			],
			"3429518" => [
				"SenderName" =>  "BLUE MOUNTAIN MUSIC LTD",
				"SenderID" => "3429518",
				"Code"	=> "BMM",
			],
			"1189839293" => [
				"SenderName" =>  "Bmm Network",
				"SenderID" => "1189839293",
				"Code"	=> "BMN",
			],
			"1096022178" => [
				"SenderName" =>  "Big Mouse Music Publishing",
				"SenderID" => "1096022178",
				"Code"	=> "BMO",
			],
			"786304125" => [
				"SenderName" =>  "Bailer Music Publishing Limited",
				"SenderID" => "786304125",
				"Code"	=> "BMP",
			],
			"761912729" => [
				"SenderName" =>  "Bailers Music Publishing",
				"SenderID" => "761912729",
				"Code"	=> "BMP",
			],
			"1032707003" => [
				"SenderName" =>  "Bushiroad Music Publishing Inc",
				"SenderID" => "1032707003",
				"Code"	=> "BMU",
			],
			"138210895" => [
				"SenderName" =>  "BLOC NOTES ED",
				"SenderID" => "138210895",
				"Code"	=> "BN",
			],
			"887064791" => [
				"SenderName" =>  "Bandai Namco Arts Inc",
				"SenderID" => "887064791",
				"Code"	=> "BNA",
			],
			"637426829" => [
				"SenderName" =>  "Business Nieuws Holding Bv",
				"SenderID" => "637426829",
				"Code"	=> "BNH",
			],
			"615006785" => [
				"SenderName" =>  "Bno Publishing",
				"SenderID" => "615006785",
				"Code"	=> "BNO",
			],
			"1211431224" => [
				"SenderName" =>  "Boa Musica Europa S L",
				"SenderID" => "1211431224",
				"Code"	=> "BOA",
			],
			"282451467" => [
				"SenderName" =>  "Bonnier Music Publishing",
				"SenderID" => "282451467",
				"Code"	=> "BON",
			],
			"401455106" => [
				"SenderName" =>  "Boom Music Limited",
				"SenderID" => "401455106",
				"Code"	=> "BOO",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"1048703563" => [
				"SenderName" =>  "Bonsai Publishing S.N.C. Di Borzelli Ludovica & C.",
				"SenderID" => "1048703563",
				"Code"	=> "BOP",
			],
			"842754227" => [
				"SenderName" =>  "Alvdigital Systems Ug (Haftungsbeschraenkt)",
				"SenderID" => "842754227",
				"Code"	=> "BOU",
			],
			"6520277645" => [
				"SenderName" =>  "Bethel Music Publishing",
				"SenderID" => "6520277645",
				"Code"	=> "BP",
			],
			"798115798" => [
				"SenderName" =>  "Bulletproof Bear Llc",
				"SenderID" => "798115798",
				"Code"	=> "BPB",
			],
			"855504232" => [
				"SenderName" =>  "Bmg Production Music (Benelux) Bv",
				"SenderID" => "855504232",
				"Code"	=> "BPM",
			],
			"794632403" => [
				"SenderName" =>  "Brazilica Music",
				"SenderID" => "794632403",
				"Code"	=> "BRA",
			],
			"463242568" => [
				"SenderName" =>  "Brazil Deluxe Producoes Musicais Ltda",
				"SenderID" => "463242568",
				"Code"	=> "BRD",
			],
			"538838017" => [
				"SenderName" =>  "Want A Fresh One Music",
				"SenderID" => "538838017",
				"Code"	=> "BRE",
			],
			"567521924" => [
				"SenderName" =>  "BMG RIGHTS MANAGEMENT GMBH",
				"SenderID" => "567521924",
				"Code"	=> "BRM",
			],
			"578365994" => [
				"SenderName" =>  "Ricordi E C Spa",
				"SenderID" => "578365994",
				"Code"	=> "BRM",
			],
			"174473946" => [
				"SenderName" =>  "Brain Company Limited",
				"SenderID" => "174473946",
				"Code"	=> "BRN",
			],
			"4261236" => [
				"SenderName" =>  "Broadway-Music Corp",
				"SenderID" => "4261236",
				"Code"	=> "BRO",
			],
			"765101164" => [
				"SenderName" =>  "Broon Songs Gmbh & Co. Kg",
				"SenderID" => "765101164",
				"Code"	=> "BS",
			],
			"428307170" => [
				"SenderName" =>  "Bs Management Music",
				"SenderID" => "428307170",
				"Code"	=> "BSM",
			],
			"1054925654" => [
				"SenderName" =>  "Pacon Music Group",
				"SenderID" => "1054925654",
				"Code"	=> "BSM",
			],
			"829935687" => [
				"SenderName" =>  "Silva Bandit Songs",
				"SenderID" => "829935687",
				"Code"	=> "BSM",
			],
			"689639860" => [
				"SenderName" =>  "Silva Lining Music",
				"SenderID" => "689639860",
				"Code"	=> "BSM",
			],
			"688702303" => [
				"SenderName" =>  "Silva Tone Music",
				"SenderID" => "688702303",
				"Code"	=> "BSM",
			],
			"1229059552" => [
				"SenderName" =>  "Blast Music House",
				"SenderID" => "1229059552",
				"Code"	=> "BST",
			],
			"36210128" => [
				"SenderName" =>  "BUG MUSIC, INC.",
				"SenderID" => "36210128",
				"Code"	=> "BU",
			],
			"52898545" => [
				"SenderName" =>  "Budde Music France",
				"SenderID" => "52898545",
				"Code"	=> "BUD",
			],
			"850685712" => [
				"SenderName" =>  "BUDDE MUSIC PUBLISHING GMBH",
				"SenderID" => "850685712",
				"Code"	=> "BUD",
			],
			"624652550" => [
				"SenderName" =>  "Budde Music Scandinavia",
				"SenderID" => "624652550",
				"Code"	=> "BUD",
			],
			"567790301" => [
				"SenderName" =>  "Budde Music Uk",
				"SenderID" => "567790301",
				"Code"	=> "BUD",
			],
			"249626636" => [
				"SenderName" =>  "Rolf Budde Musikverlag Gmbh",
				"SenderID" => "249626636",
				"Code"	=> "BUD",
			],
			"802058180" => [
				"SenderName" =>  "Burnett Production Music",
				"SenderID" => "802058180",
				"Code"	=> "BUR",
			],
			"123582589" => [
				"SenderName" =>  "Bucks Music Italia Srl",
				"SenderID" => "123582589",
				"Code"	=> "BUX",
			],
			"1096377226" => [
				"SenderName" =>  "Black Cat White Cat Music Inc",
				"SenderID" => "1096377226",
				"Code"	=> "BWC",
			],
			"351046985" => [
				"SenderName" =>  "Big Yellow Dog Music",
				"SenderID" => "351046985",
				"Code"	=> "BYD",
			],
			"757197203" => [
				"SenderName" =>  "Produtora C1c2 Consultoria Em Gestao Empresarial Ltda Me",
				"SenderID" => "757197203",
				"Code"	=> "C1C",
			],
			"360662762" => [
				"SenderName" =>  "Bobby Cole Music",
				"SenderID" => "360662762",
				"Code"	=> "C22",
			],
			"1145103600" => [
				"SenderName" =>  "C6 Music B.V.",
				"SenderID" => "1145103600",
				"Code"	=> "C6M",
			],
			"1127749345" => [
				"SenderName" =>  "Caro B Music Publishing",
				"SenderID" => "1127749345",
				"Code"	=> "CAB",
			],
			"162528671" => [
				"SenderName" =>  "Cacophony Ltd",
				"SenderID" => "162528671",
				"Code"	=> "CAC",
			],
			"184962039" => [
				"SenderName" =>  "Cafe Concerto S R L",
				"SenderID" => "184962039",
				"Code"	=> "CAF",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"473087148" => [
				"SenderName" =>  "Candid Music Publishing Limited",
				"SenderID" => "473087148",
				"Code"	=> "CAN",
			],
			"5223240" => [
				"SenderName" =>  "Carlin Music Corp",
				"SenderID" => "5223240",
				"Code"	=> "CAR",
			],
			"502643585" => [
				"SenderName" =>  "Copyright Administration Services Limited",
				"SenderID" => "502643585",
				"Code"	=> "CAS",
			],
			"741373158" => [
				"SenderName" =>  "Innercat Global Publishing",
				"SenderID" => "741373158",
				"Code"	=> "CAT",
			],
			"710682855" => [
				"SenderName" =>  "Innercat Music Publishing",
				"SenderID" => "710682855",
				"Code"	=> "CAT",
			],
			"5637400" => [
				"SenderName" =>  "Cavendish-Music-Co-Ltd",
				"SenderID" => "5637400",
				"Code"	=> "CAV",
			],
			"531881354" => [
				"SenderName" =>  "Cordova Bay Mus Pubg Ii",
				"SenderID" => "531881354",
				"Code"	=> "CBE",
			],
			"279496894" => [
				"SenderName" =>  "Cordova Bay Music Publishing",
				"SenderID" => "279496894",
				"Code"	=> "CBE",
			],
			"88396617" => [
				"SenderName" =>  "Quarrington Worthy Music",
				"SenderID" => "88396617",
				"Code"	=> "CBE",
			],
			"874014833" => [
				"SenderName" =>  "Cbm Brugger Music Gmbh",
				"SenderID" => "874014833",
				"Code"	=> "CBM",
			],
			"634032777" => [
				"SenderName" =>  "Cbm Brugger Und Co Kg",
				"SenderID" => "634032777",
				"Code"	=> "CBM",
			],
			"633629834" => [
				"SenderName" =>  "Clearbox Advantage",
				"SenderID" => "633629834",
				"Code"	=> "CBR",
			],
			"52018026" => [
				"SenderName" =>  "Cam Cine TV Music Inc",
				"SenderID" => "52018026",
				"Code"	=> "CC",
			],
			"271288359" => [
				"SenderName" =>  "Campbell Connelly Holland Bv",
				"SenderID" => "271288359",
				"Code"	=> "CCH",
			],
			"1205470589" => [
				"SenderName" =>  "Chill Cloud Publishing",
				"SenderID" => "1205470589",
				"Code"	=> "CCL",
			],
			"868824873" => [
				"SenderName" =>  "Concord Sounds",
				"SenderID" => "868824873",
				"Code"	=> "CCM",
			],
			"1011862401" => [
				"SenderName" =>  "Cc Publishing",
				"SenderID" => "1011862401",
				"Code"	=> "CCP",
			],
			"662121476" => [
				"SenderName" =>  "Ccs Rights Management Corp I",
				"SenderID" => "662121476",
				"Code"	=> "CCS",
			],
			"478650219" => [
				"SenderName" =>  "CODISCOS S A",
				"SenderID" => "478650219",
				"Code"	=> "CDC",
			],
			"478650121" => [
				"SenderName" =>  "EDITORA COMPANIA COLOMBIANA DE DISCOS S A",
				"SenderID" => "478650121",
				"Code"	=> "CDC",
			],
			"483062164" => [
				"SenderName" =>  "Cafe De La Danse De La Musique Et Des Arts",
				"SenderID" => "483062164",
				"Code"	=> "CDM",
			],
			"705206186" => [
				"SenderName" =>  "Ceg Rights B.V.",
				"SenderID" => "705206186",
				"Code"	=> "CEG",
			],
			"1133708185" => [
				"SenderName" =>  "Cartel Bv",
				"SenderID" => "1133708185",
				"Code"	=> "CEL",
			],
			"32399091" => [
				"SenderName" =>  "C O M Events",
				"SenderID" => "32399091",
				"Code"	=> "CEM",
			],
			"468824412" => [
				"SenderName" =>  "Centricity Music Publishing",
				"SenderID" => "468824412",
				"Code"	=> "CEN",
			],
			"532282865" => [
				"SenderName" =>  "Centricity Songs",
				"SenderID" => "532282865",
				"Code"	=> "CEN",
			],
			"659512324" => [
				"SenderName" =>  "Cezame Music Uk Limited",
				"SenderID" => "659512324",
				"Code"	=> "CEZ",
			],
			"1028234293" => [
				"SenderName" =>  "Circonflex Prod",
				"SenderID" => "1028234293",
				"Code"	=> "CFX",
			],
			"150590196" => [
				"SenderName" =>  "Cristal Publishing",
				"SenderID" => "150590196",
				"Code"	=> "CGP",
			],
			"1122364400" => [
				"SenderName" =>  "Concord Grooves",
				"SenderID" => "1122364400",
				"Code"	=> "CGR",
			],
			"29" => [
				"SenderName" =>  "Cherry Lane CH",
				"SenderID" => "29",
				"Code"	=> "6014735",
			],
			"1238327358" => [
				"SenderName" =>  "Chill Cloud Publishing Uk",
				"SenderID" => "1238327358",
				"Code"	=> "CHC",
			],
			"61174106" => [
				"SenderName" =>  "Chelsea-Music Publishing Co Ltd",
				"SenderID" => "61174106",
				"Code"	=> "CHE",
			],
			"568761895" => [
				"SenderName" =>  "Cricket Hill",
				"SenderID" => "568761895",
				"Code"	=> "CHI",
			],
			"443358947" => [
				"SenderName" =>  "Clay Hill Music Neil Grant",
				"SenderID" => "443358947",
				"Code"	=> "CHM",
			],
			"615824351" => [
				"SenderName" =>  "Chrysalis One Music",
				"SenderID" => "615824351",
				"Code"	=> "CHO",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"616432171" => [
				"SenderName" =>  "Chrysalis One Publishing Uk Ltd",
				"SenderID" => "616432171",
				"Code"	=> "CHO",
			],
			"616928132" => [
				"SenderName" =>  "Chrysalis One Sweden",
				"SenderID" => "616928132",
				"Code"	=> "CHO",
			],
			"169842624" => [
				"SenderName" =>  "Club House Publishers Inc",
				"SenderID" => "169842624",
				"Code"	=> "CHP",
			],
			"128481959" => [
				"SenderName" =>  "Chrysalis Music",
				"SenderID" => "128481959",
				"Code"	=> "CHR",
			],
			"39991729" => [
				"SenderName" =>  "CHRYSALIS MUSIC LTD",
				"SenderID" => "39991729",
				"Code"	=> "CHR",
			],
			"590664327" => [
				"SenderName" =>  "CHRYSALIS SONGS BENELUX",
				"SenderID" => "590664327",
				"Code"	=> "CHR",
			],
			"429886306" => [
				"SenderName" =>  "La Chunga Music Publishing Gmbh",
				"SenderID" => "429886306",
				"Code"	=> "CHU",
			],
			"1204382296" => [
				"SenderName" =>  "Goxpel Music Publishing",
				"SenderID" => "1204382296",
				"Code"	=> "CIE",
			],
			"583260740" => [
				"SenderName" =>  "Cafe' Concerto International S",
				"SenderID" => "583260740",
				"Code"	=> "CIN",
			],
			"535962036" => [
				"SenderName" =>  "Cinephonix Music",
				"SenderID" => "535962036",
				"Code"	=> "CIP",
			],
			"801474072" => [
				"SenderName" =>  "Colton Sounds",
				"SenderID" => "801474072",
				"Code"	=> "CIS",
			],
			"423433979" => [
				"SenderName" =>  "Cafe' Concerto Italia Ed Mus",
				"SenderID" => "423433979",
				"Code"	=> "CIT",
			],
			"1036118002" => [
				"SenderName" =>  "Cleerkut Royalty Publishing",
				"SenderID" => "1036118002",
				"Code"	=> "CKR",
			],
			"466551142" => [
				"SenderName" =>  "Cloud 9 Holland Music Publishing",
				"SenderID" => "466551142",
				"Code"	=> "CL9",
			],
			"6369394" => [
				"SenderName" =>  "Ediciones Musicales Clipper S S L",
				"SenderID" => "6369394",
				"Code"	=> "CLI",
			],
			"1088536524" => [
				"SenderName" =>  "Ctm Latin Llc",
				"SenderID" => "1088536524",
				"Code"	=> "CLL",
			],
			"720493165" => [
				"SenderName" =>  "Ctso Music",
				"SenderID" => "720493165",
				"Code"	=> "CM",
			],
			"1087759307" => [
				"SenderName" =>  "Ctm Media B.V.",
				"SenderID" => "1087759307",
				"Code"	=> "CMB",
			],
			"449373722" => [
				"SenderName" =>  "Astonishing Music",
				"SenderID" => "449373722",
				"Code"	=> "CMC",
			],
			"652280163" => [
				"SenderName" =>  "Better Than The Rest",
				"SenderID" => "652280163",
				"Code"	=> "CMC",
			],
			"652585623" => [
				"SenderName" =>  "Bold Moves",
				"SenderID" => "652585623",
				"Code"	=> "CMC",
			],
			"482406750" => [
				"SenderName" =>  "Branded Music",
				"SenderID" => "482406750",
				"Code"	=> "CMC",
			],
			"871486898" => [
				"SenderName" =>  "Crucial Music Corporation",
				"SenderID" => "871486898",
				"Code"	=> "CMC",
			],
			"477564018" => [
				"SenderName" =>  "Hard Wired Music",
				"SenderID" => "477564018",
				"Code"	=> "CMC",
			],
			"441276276" => [
				"SenderName" =>  "Music Expressions",
				"SenderID" => "441276276",
				"Code"	=> "CMC",
			],
			"473902346" => [
				"SenderName" =>  "Nextrax Music",
				"SenderID" => "473902346",
				"Code"	=> "CMC",
			],
			"1071161596" => [
				"SenderName" =>  "Carlin Music Delaware Llc",
				"SenderID" => "1071161596",
				"Code"	=> "CMD",
			],
			"147145774" => [
				"SenderName" =>  "Complete Music Editions",
				"SenderID" => "147145774",
				"Code"	=> "CMF",
			],
			"383202284" => [
				"SenderName" =>  "Create Songs Publishing",
				"SenderID" => "383202284",
				"Code"	=> "CMG",
			],
			"768798944" => [
				"SenderName" =>  "Cmg Holding Ab",
				"SenderID" => "768798944",
				"Code"	=> "CMH",
			],
			"627689894" => [
				"SenderName" =>  "Conexion Media Group Inc",
				"SenderID" => "627689894",
				"Code"	=> "CMI",
			],
			"584135442" => [
				"SenderName" =>  "Conexion Music Limited",
				"SenderID" => "584135442",
				"Code"	=> "CMI",
			],
			"296767105" => [
				"SenderName" =>  "Casablanca Media Publishing Inc",
				"SenderID" => "296767105",
				"Code"	=> "CMP",
			],
			"1096171842" => [
				"SenderName" =>  "CMRRA",
				"SenderID" => "1096171842",
				"Code"	=> "CMR",
			],
			"646140069" => [
				"SenderName" =>  "Compact Music Services Ltd",
				"SenderID" => "646140069",
				"Code"	=> "CMS",
			],
			"578539100" => [
				"SenderName" =>  "Color Of Music Publishing",
				"SenderID" => "578539100",
				"Code"	=> "CMU",
			],
			"30" => [
				"SenderName" =>  "Copyright.Net CN",
				"SenderID" => "30",
				"Code"	=> "204966565",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"831812943" => [
				"SenderName" =>  "Cinq Publishing",
				"SenderID" => "831812943",
				"Code"	=> "CNQ",
			],
			"832201680" => [
				"SenderName" =>  "Cinq Songs",
				"SenderID" => "832201680",
				"Code"	=> "CNQ",
			],
			"1002926009" => [
				"SenderName" =>  "Cinq Trax",
				"SenderID" => "1002926009",
				"Code"	=> "CNQ",
			],
			"535661936" => [
				"SenderName" =>  "Coin Coin Publishing",
				"SenderID" => "535661936",
				"Code"	=> "COI",
			],
			"483715826" => [
				"SenderName" =>  "COLLECT MUSIC PUBLISHERS BV",
				"SenderID" => "483715826",
				"Code"	=> "COL",
			],
			"600865859" => [
				"SenderName" =>  "Compact Collections Ltd",
				"SenderID" => "600865859",
				"Code"	=> "COM",
			],
			"627689894" => [
				"SenderName" =>  "Conexion Media Group Inc",
				"SenderID" => "627689894",
				"Code"	=> "CON",
			],
			"584135442" => [
				"SenderName" =>  "Conexion Music Limited",
				"SenderID" => "584135442",
				"Code"	=> "CON",
			],
			"267803837" => [
				"SenderName" =>  "Corbeau Publishing Scandinavia Ab",
				"SenderID" => "267803837",
				"Code"	=> "COR",
			],
			"494297800" => [
				"SenderName" =>  "Cosmind Musikverlag Frank Loef",
				"SenderID" => "494297800",
				"Code"	=> "COS",
			],
			"503060215" => [
				"SenderName" =>  "Copyright Power International B V",
				"SenderID" => "503060215",
				"Code"	=> "CPI",
			],
			"601006421" => [
				"SenderName" =>  "Cp Masters Scandinavia",
				"SenderID" => "601006421",
				"Code"	=> "CPS",
			],
			"702865741" => [
				"SenderName" =>  "Campello Queiroz Rights Ltda",
				"SenderID" => "702865741",
				"Code"	=> "CQR",
			],
			"871559501" => [
				"SenderName" =>  "Concord Bicycle Assets Llc",
				"SenderID" => "871559501",
				"Code"	=> "CRD",
			],
			"871559994" => [
				"SenderName" =>  "Concord Music Publishing Llc",
				"SenderID" => "871559994",
				"Code"	=> "CRD",
			],
			"827747797" => [
				"SenderName" =>  "Criskos Music",
				"SenderID" => "827747797",
				"Code"	=> "CRI",
			],
			"427513762" => [
				"SenderName" =>  "CROSSROAD PUBLISHING",
				"SenderID" => "427513762",
				"Code"	=> "CRO",
			],
			"258525251" => [
				"SenderName" =>  "Crunchy Tunes",
				"SenderID" => "258525251",
				"Code"	=> "CRU",
			],
			"425077763" => [
				"SenderName" =>  "Columbia Songs Inc",
				"SenderID" => "425077763",
				"Code"	=> "CSI",
			],
			"416253970" => [
				"SenderName" =>  "Carthage Music Limited",
				"SenderID" => "416253970",
				"Code"	=> "CTH",
			],
			"753309443" => [
				"SenderName" =>  "CTM Entertainment Belgium",
				"SenderID" => "753309443",
				"Code"	=> "CTM",
			],
			"738594889" => [
				"SenderName" =>  "Ctm Publishing Bv",
				"SenderID" => "738594889",
				"Code"	=> "CTM",
			],
			"1089603338" => [
				"SenderName" =>  "Ctm Outlander",
				"SenderID" => "1089603338",
				"Code"	=> "CTO",
			],
			"715245754" => [
				"SenderName" =>  "Cultura Sonora S L",
				"SenderID" => "715245754",
				"Code"	=> "CUL",
			],
			"102874" => [
				"SenderName" =>  "Accordo Edizioni Musicali S R L",
				"SenderID" => "102874",
				"Code"	=> "CUR",
			],
			"29765354" => [
				"SenderName" =>  "ANZI EDITORE SRL D",
				"SenderID" => "29765354",
				"Code"	=> "CUR",
			],
			"58111891" => [
				"SenderName" =>  "Carosello Ed. Mus. E Disc. C.E.M.E.D. Srl",
				"SenderID" => "58111891",
				"Code"	=> "CUR",
			],
			"5755788" => [
				"SenderName" =>  "Cervino Edizioni Musicali S R L",
				"SenderID" => "5755788",
				"Code"	=> "CUR",
			],
			"7231426" => [
				"SenderName" =>  "Curci Edizioni S R L",
				"SenderID" => "7231426",
				"Code"	=> "CUR",
			],
			"1124462" => [
				"SenderName" =>  "D ANZI EDITORE S R L",
				"SenderID" => "1124462",
				"Code"	=> "CUR",
			],
			"7659671" => [
				"SenderName" =>  "Dea Edizioni Musicali S R L",
				"SenderID" => "7659671",
				"Code"	=> "CUR",
			],
			"198742320" => [
				"SenderName" =>  "Donkey Shot S.R.L.",
				"SenderID" => "198742320",
				"Code"	=> "CUR",
			],
			"628043067" => [
				"SenderName" =>  "Edizioni Accordo",
				"SenderID" => "628043067",
				"Code"	=> "CUR",
			],
			"241326304" => [
				"SenderName" =>  "ELISABETTA EDIZIONI MUSICALI",
				"SenderID" => "241326304",
				"Code"	=> "CUR",
			],
			"74978718" => [
				"SenderName" =>  "LUIGI MATTIELLO EDIZIONI MUSICALI",
				"SenderID" => "74978718",
				"Code"	=> "CUR",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"58571553" => [
				"SenderName" =>  "MATTIELLO EDIZIONI MUSICALI",
				"SenderID" => "58571553",
				"Code"	=> "CUR",
			],
			"21872007" => [
				"SenderName" =>  "Music Union S R L",
				"SenderID" => "21872007",
				"Code"	=> "CUR",
			],
			"155773645" => [
				"SenderName" =>  "Nisa Ediz Mus Srl",
				"SenderID" => "155773645",
				"Code"	=> "CUR",
			],
			"628046744" => [
				"SenderName" =>  "Nisa Srl",
				"SenderID" => "628046744",
				"Code"	=> "CUR",
			],
			"38624377" => [
				"SenderName" =>  "NUMBER TWO EDIZ MUS SRL",
				"SenderID" => "38624377",
				"Code"	=> "CUR",
			],
			"627609923" => [
				"SenderName" =>  "SENSO UNICO EDIZ MUS",
				"SenderID" => "627609923",
				"Code"	=> "CUR",
			],
			"47445277" => [
				"SenderName" =>  "SENSO UNICO EDIZIONI MUSICALI S N C",
				"SenderID" => "47445277",
				"Code"	=> "CUR",
			],
			"220671206" => [
				"SenderName" =>  "Star Edizioni Musicali",
				"SenderID" => "220671206",
				"Code"	=> "CUR",
			],
			"220671108" => [
				"SenderName" =>  "Star Srl Ed Mus",
				"SenderID" => "220671108",
				"Code"	=> "CUR",
			],
			"29477555" => [
				"SenderName" =>  "STARSON EDIZIONI MUSICALI",
				"SenderID" => "29477555",
				"Code"	=> "CUR",
			],
			"70369185" => [
				"SenderName" =>  "Union-Music Srl",
				"SenderID" => "70369185",
				"Code"	=> "CUR",
			],
			"894875755" => [
				"SenderName" =>  "CUT",
				"SenderID" => "894875755",
				"Code"	=> "CUT",
			],
			"687177002" => [
				"SenderName" =>  "CV America Music",
				"SenderID" => "687177002",
				"Code"	=> "CVA",
			],
			"630343877" => [
				"SenderName" =>  "Cooking Vinyl Publishing",
				"SenderID" => "630343877",
				"Code"	=> "CVP",
			],
			"698695161" => [
				"SenderName" =>  "C2w Music Ltd",
				"SenderID" => "698695161",
				"Code"	=> "CWW",
			],
			"457146642" => [
				"SenderName" =>  "Cymba Music",
				"SenderID" => "457146642",
				"Code"	=> "CYM",
			],
			"531881942" => [
				"SenderName" =>  "Cymba Music Ii",
				"SenderID" => "531881942",
				"Code"	=> "CYM",
			],
			"676727596" => [
				"SenderName" =>  "District 6 France Publishing",
				"SenderID" => "676727596",
				"Code"	=> "D6M",
			],
			"615325863" => [
				"SenderName" =>  "District 6 Music Publishing Limited",
				"SenderID" => "615325863",
				"Code"	=> "D6M",
			],
			"652545541" => [
				"SenderName" =>  "Dao Co Ltd",
				"SenderID" => "652545541",
				"Code"	=> "DAO",
			],
			"250568078" => [
				"SenderName" =>  "David Media",
				"SenderID" => "250568078",
				"Code"	=> "DAV",
			],
			"350965549" => [
				"SenderName" =>  "Bicycle Spanaird Music",
				"SenderID" => "350965549",
				"Code"	=> "DCL",
			],
			"132813400" => [
				"SenderName" =>  "Deco",
				"SenderID" => "132813400",
				"Code"	=> "DCO",
			],
			"1049253758" => [
				"SenderName" =>  "Dectm Bv",
				"SenderID" => "1049253758",
				"Code"	=> "DEC",
			],
			"649703812" => [
				"SenderName" =>  "Defensive Music Ltd",
				"SenderID" => "649703812",
				"Code"	=> "DEF",
			],
			"611452389" => [
				"SenderName" =>  "Del Melodies",
				"SenderID" => "611452389",
				"Code"	=> "DEL",
			],
			"677035036" => [
				"SenderName" =>  "Del New Music",
				"SenderID" => "677035036",
				"Code"	=> "DEL",
			],
			"674600933" => [
				"SenderName" =>  "Del World Song",
				"SenderID" => "674600933",
				"Code"	=> "DEL",
			],
			"532423974" => [
				"SenderName" =>  "Deep East Music Ltd",
				"SenderID" => "532423974",
				"Code"	=> "DEM",
			],
			"40105935" => [
				"SenderName" =>  "Dennis Music International Ltd",
				"SenderID" => "40105935",
				"Code"	=> "DEN",
			],
			"244935650" => [
				"SenderName" =>  "Downforce Music",
				"SenderID" => "244935650",
				"Code"	=> "DFR",
			],
			"403653485" => [
				"SenderName" =>  "Dargaud",
				"SenderID" => "403653485",
				"Code"	=> "DGM",
			],
			"270960460" => [
				"SenderName" =>  "David Gresham Entertainment Group (Pty) Ltd",
				"SenderID" => "270960460",
				"Code"	=> "DGR",
			],
			"379432919" => [
				"SenderName" =>  "Dgtl Bv",
				"SenderID" => "379432919",
				"Code"	=> "DGT",
			],
			"554652439" => [
				"SenderName" =>  "Dan Hodges Publishing Llc",
				"SenderID" => "554652439",
				"Code"	=> "DHM",
			],
			"575114258" => [
				"SenderName" =>  "Hodges House Of Songwriters",
				"SenderID" => "575114258",
				"Code"	=> "DHP",
			],
			"362795038" => [
				"SenderName" =>  "Digital Music Publishing Greece (Dmpg)",
				"SenderID" => "362795038",
				"Code"	=> "DIM",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"1056587730" => [
				"SenderName" =>  "Ditto Music Publishing",
				"SenderID" => "1056587730",
				"Code"	=> "DIT",
			],
			"1066930254" => [
				"SenderName" =>  "Ditto Plus Music Publishing",
				"SenderID" => "1066930254",
				"Code"	=> "DIT",
			],
			"1072174675" => [
				"SenderName" =>  "Ditto Plus Music Publishing (ASCAP)",
				"SenderID" => "1072174675",
				"Code"	=> "DIT",
			],
			"1094037563" => [
				"SenderName" =>  "Ditto Plus Music Publishing Worldwide",
				"SenderID" => "1094037563",
				"Code"	=> "DIT",
			],
			"856061726" => [
				"SenderName" =>  "Divergence Music",
				"SenderID" => "856061726",
				"Code"	=> "DIV",
			],
			"472380650" => [
				"SenderName" =>  "Dj Publishing",
				"SenderID" => "472380650",
				"Code"	=> "DJP",
			],
			"507134091" => [
				"SenderName" =>  "Dne Music Publishing Limited",
				"SenderID" => "507134091",
				"Code"	=> "DM",
			],
			"899937436" => [
				"SenderName" =>  "Doite Media Llc",
				"SenderID" => "899937436",
				"Code"	=> "DMA",
			],
			"473506746" => [
				"SenderName" =>  "DAVID MURPHY ET CIE",
				"SenderID" => "473506746",
				"Code"	=> "DMC",
			],
			"1073817943" => [
				"SenderName" =>  "Diamond Publisher Producao Musical Editora E",
				"SenderID" => "1073817943",
				"Code"	=> "DMD",
			],
			"421793854" => [
				"SenderName" =>  "Dentsu Music And Entertainment Inc",
				"SenderID" => "421793854",
				"Code"	=> "DME",
			],
			"249145656" => [
				"SenderName" =>  "Dennis Music Limited (Gb)",
				"SenderID" => "249145656",
				"Code"	=> "DML",
			],
			"1138200890" => [
				"SenderName" =>  "Drifting Melody Music",
				"SenderID" => "1138200890",
				"Code"	=> "DMM",
			],
			"690490819" => [
				"SenderName" =>  "Donner Management",
				"SenderID" => "690490819",
				"Code"	=> "DMN",
			],
			"573663228" => [
				"SenderName" =>  "Dreamer Music Publishing Cc",
				"SenderID" => "573663228",
				"Code"	=> "DMP",
			],
			"798012319" => [
				"SenderName" =>  "Digital 1 Music Publishing",
				"SenderID" => "798012319",
				"Code"	=> "DMS",
			],
			"601961958" => [
				"SenderName" =>  "Dna Musik Gmbh",
				"SenderID" => "601961958",
				"Code"	=> "DNA",
			],
			"659908195" => [
				"SenderName" =>  "22d Music Netherlands",
				"SenderID" => "659908195",
				"Code"	=> "DNM",
			],
			"662295823" => [
				"SenderName" =>  "Doorn Music Publishing",
				"SenderID" => "662295823",
				"Code"	=> "DO",
			],
			"148960539" => [
				"SenderName" =>  "Do Diese Editions",
				"SenderID" => "148960539",
				"Code"	=> "DOD",
			],
			"182021602" => [
				"SenderName" =>  "New Dog Old Trix",
				"SenderID" => "182021602",
				"Code"	=> "DOG",
			],
			"480281853" => [
				"SenderName" =>  "DOMINO PUBLISHING COMPANY LIMITED",
				"SenderID" => "480281853",
				"Code"	=> "DOM",
			],
			"556729609" => [
				"SenderName" =>  "DOMINO PUBLISHING COMPANY SCANDINAVIA",
				"SenderID" => "556729609",
				"Code"	=> "DOM",
			],
			"8477477" => [
				"SenderName" =>  "Donemus Publishing Bv",
				"SenderID" => "8477477",
				"Code"	=> "DON",
			],
			"41943490" => [
				"SenderName" =>  "Doors-Music Company",
				"SenderID" => "41943490",
				"Code"	=> "DOR",
			],
			"647171538" => [
				"SenderName" =>  "Downtown Dlj Songs",
				"SenderID" => "647171538",
				"Code"	=> "DOW",
			],
			"508176945" => [
				"SenderName" =>  "Downtown Dmp Songs",
				"SenderID" => "508176945",
				"Code"	=> "DOW",
			],
			"603603979" => [
				"SenderName" =>  "Dox Records",
				"SenderID" => "603603979",
				"Code"	=> "DOX",
			],
			"161589356" => [
				"SenderName" =>  "Di Piu S R L",
				"SenderID" => "161589356",
				"Code"	=> "DP",
			],
			"274223968" => [
				"SenderName" =>  "Deck Producoes Artisticas Ltda",
				"SenderID" => "274223968",
				"Code"	=> "DPA",
			],
			"136885344" => [
				"SenderName" =>  "David Platz Music Editions",
				"SenderID" => "136885344",
				"Code"	=> "DPM",
			],
			"380800572" => [
				"SenderName" =>  "Dpm Network Music Publishing",
				"SenderID" => "380800572",
				"Code"	=> "DPN",
			],
			"494997866" => [
				"SenderName" =>  "Sauter Dr Musikverlag Gmbh",
				"SenderID" => "494997866",
				"Code"	=> "DRS",
			],
			"812652259" => [
				"SenderName" =>  "Zoodiak Musikverlag Gmbh",
				"SenderID" => "812652259",
				"Code"	=> "DRS",
			],
			"402357001" => [
				"SenderName" =>  "Discovery Trademark Holding",
				"SenderID" => "402357001",
				"Code"	=> "DSC",
			],
			"843922229" => [
				"SenderName" =>  "Day Shift Publishing",
				"SenderID" => "843922229",
				"Code"	=> "DSP",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"402357001" => [
				"SenderName" =>  "DISCOVERY TRADEMARK HOLDING COMPANY INC",
				"SenderID" => "402357001",
				"Code"	=> "DT",
			],
			"747639598" => [
				"SenderName" =>  "Downtown Music Benelux",
				"SenderID" => "747639598",
				"Code"	=> "DTN",
			],
			"248041875" => [
				"SenderName" =>  "Dubas Musica Ltda",
				"SenderID" => "248041875",
				"Code"	=> "DUB",
			],
			"443889221" => [
				"SenderName" =>  "1830 Music",
				"SenderID" => "443889221",
				"Code"	=> "DUC",
			],
			"627938311" => [
				"SenderName" =>  "DUCHAMP INCD/B/A",
				"SenderID" => "627938311",
				"Code"	=> "DUC",
			],
			"557351929" => [
				"SenderName" =>  "Dueto Edicoes Musicais Ltda Me",
				"SenderID" => "557351929",
				"Code"	=> "DUE",
			],
			"1199117332" => [
				"SenderName" =>  "Dvout Music Publishing",
				"SenderID" => "1199117332",
				"Code"	=> "DVM",
			],
			"394202173" => [
				"SenderName" =>  "Dvtd Music Publishing",
				"SenderID" => "394202173",
				"Code"	=> "DVT",
			],
			"17049500" => [
				"SenderName" =>  "Dyad Music Ltd",
				"SenderID" => "17049500",
				"Code"	=> "DYA",
			],
			"150333022" => [
				"SenderName" =>  "Editions 4 4",
				"SenderID" => "150333022",
				"Code"	=> "E44",
			],
			"151271994" => [
				"SenderName" =>  "Editer A Paris",
				"SenderID" => "151271994",
				"Code"	=> "EAP",
			],
			"734569613" => [
				"SenderName" =>  "Earmotion Audio Creation Gmbh",
				"SenderID" => "734569613",
				"Code"	=> "EAR",
			],
			"86203875" => [
				"SenderName" =>  "Eaton Music Ltd",
				"SenderID" => "86203875",
				"Code"	=> "EAT",
			],
			"279914806" => [
				"SenderName" =>  "Barna Alper Productions Inc",
				"SenderID" => "279914806",
				"Code"	=> "EAV",
			],
			"742468724" => [
				"SenderName" =>  "Bm Trax Music",
				"SenderID" => "742468724",
				"Code"	=> "EAV",
			],
			"715047562" => [
				"SenderName" =>  "Boomtrax Beat",
				"SenderID" => "715047562",
				"Code"	=> "EAV",
			],
			"609846124" => [
				"SenderName" =>  "Boomtrax Publishing",
				"SenderID" => "609846124",
				"Code"	=> "EAV",
			],
			"1084022491" => [
				"SenderName" =>  "Bron Studios Music Publishing Inc",
				"SenderID" => "1084022491",
				"Code"	=> "EAV",
			],
			"623481851" => [
				"SenderName" =>  "Bronman Music Publishing",
				"SenderID" => "623481851",
				"Code"	=> "EAV",
			],
			"797775652" => [
				"SenderName" =>  "Bronman Us Music Publishing",
				"SenderID" => "797775652",
				"Code"	=> "EAV",
			],
			"588344309" => [
				"SenderName" =>  "E1 Television International Ltd",
				"SenderID" => "588344309",
				"Code"	=> "EAV",
			],
			"617454151" => [
				"SenderName" =>  "E1 Television Intl Ltd Ii",
				"SenderID" => "617454151",
				"Code"	=> "EAV",
			],
			"1033854082" => [
				"SenderName" =>  "Entertainment One Compositions",
				"SenderID" => "1033854082",
				"Code"	=> "EAV",
			],
			"793359200" => [
				"SenderName" =>  "Entertainment One Television Productions Ltd",
				"SenderID" => "793359200",
				"Code"	=> "EAV",
			],
			"680567322" => [
				"SenderName" =>  "Entertainment One Uk Limited",
				"SenderID" => "680567322",
				"Code"	=> "EAV",
			],
			"787713395" => [
				"SenderName" =>  "Eone Av Usa",
				"SenderID" => "787713395",
				"Code"	=> "EAV",
			],
			"846248416" => [
				"SenderName" =>  "Eone Television Unscripted Bc Inc",
				"SenderID" => "846248416",
				"Code"	=> "EAV",
			],
			"846248710" => [
				"SenderName" =>  "Eone Television Unscripted Bc Inc B",
				"SenderID" => "846248710",
				"Code"	=> "EAV",
			],
			"799272086" => [
				"SenderName" =>  "Eone Tv Av",
				"SenderID" => "799272086",
				"Code"	=> "EAV",
			],
			"801030607" => [
				"SenderName" =>  "Eone Tv Av B",
				"SenderID" => "801030607",
				"Code"	=> "EAV",
			],
			"1100234344" => [
				"SenderName" =>  "Eone Tv Av G",
				"SenderID" => "1100234344",
				"Code"	=> "EAV",
			],
			"1100265329" => [
				"SenderName" =>  "Eone Tv Av S",
				"SenderID" => "1100265329",
				"Code"	=> "EAV",
			],
			"267948507" => [
				"SenderName" =>  "Firecorp Music Inc 1",
				"SenderID" => "267948507",
				"Code"	=> "EAV",
			],
			"267948703" => [
				"SenderName" =>  "Firecorp Music Inc 2",
				"SenderID" => "267948703",
				"Code"	=> "EAV",
			],
			"787660487" => [
				"SenderName" =>  "Music By Eone Productions",
				"SenderID" => "787660487",
				"Code"	=> "EAV",
			],
			"477918793" => [
				"SenderName" =>  "Paperny Releasing Inc",
				"SenderID" => "477918793",
				"Code"	=> "EAV",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"832148452" => [
				"SenderName" =>  "Powers Music Company",
				"SenderID" => "832148452",
				"Code"	=> "EAV",
			],
			"660476242" => [
				"SenderName" =>  "Editions Cyril Dohar",
				"SenderID" => "660476242",
				"Code"	=> "ECD",
			],
			"713315087" => [
				"SenderName" =>  "Echo Orange",
				"SenderID" => "713315087",
				"Code"	=> "ECH",
			],
			"149762733" => [
				"SenderName" =>  "Encore Merci",
				"SenderID" => "149762733",
				"Code"	=> "ECM",
			],
			"1050993558" => [
				"SenderName" =>  "Ediciones Cono Sur Uruguay Srl",
				"SenderID" => "1050993558",
				"Code"	=> "ECS",
			],
			"291278447" => [
				"SenderName" =>  "Editorial Avenue",
				"SenderID" => "291278447",
				"Code"	=> "EDA",
			],
			"42703" => [
				"SenderName" =>  "Edition Bjorlund EDB",
				"SenderID" => "42703",
				"Code"	=> "00645926025",
			],
			"636026267" => [
				"SenderName" =>  "Les Editions Du Miel",
				"SenderID" => "636026267",
				"Code"	=> "EDM",
			],
			"148651359" => [
				"SenderName" =>  "Editions De Paris Sas",
				"SenderID" => "148651359",
				"Code"	=> "EDP",
			],
			"146273475" => [
				"SenderName" =>  "Editions 26",
				"SenderID" => "146273475",
				"Code"	=> "EDV",
			],
			"600652490" => [
				"SenderName" =>  "De Efteling Bv",
				"SenderID" => "600652490",
				"Code"	=> "EFT",
			],
			"808728415" => [
				"SenderName" =>  "Downtown Music Uk Limited",
				"SenderID" => "808728415",
				"Code"	=> "EIM",
			],
			"149484048" => [
				"SenderName" =>  "Levallois Editions",
				"SenderID" => "149484048",
				"Code"	=> "EL",
			],
			"150745681" => [
				"SenderName" =>  "Editions Latino Americaines",
				"SenderID" => "150745681",
				"Code"	=> "ELA",
			],
			"392049452" => [
				"SenderName" =>  "ELECTRONIC MUSIC DISTRIBUTION LTD",
				"SenderID" => "392049452",
				"Code"	=> "ELE",
			],
			"466774605" => [
				"SenderName" =>  "Elevate Music Productions Limited",
				"SenderID" => "466774605",
				"Code"	=> "ELV",
			],
			"817856600" => [
				"SenderName" =>  "Elypsia Music Publishing",
				"SenderID" => "817856600",
				"Code"	=> "ELY",
			],
			"1035655763" => [
				"SenderName" =>  "Elyaz",
				"SenderID" => "1035655763",
				"Code"	=> "ELZ",
			],
			"806205861" => [
				"SenderName" =>  "Embed Music Group S L",
				"SenderID" => "806205861",
				"Code"	=> "EMB",
			],
			"257557533" => [
				"SenderName" =>  "EMI CHRISTIAN MUSIC PUBLISHING",
				"SenderID" => "257557533",
				"Code"	=> "EMC",
			],
			"223437493" => [
				"SenderName" =>  "EMI",
				"SenderID" => "223437493",
				"Code"	=> "EMI",
			],
			"241326402" => [
				"SenderName" =>  "Emi Music Publishing Italia Srl",
				"SenderID" => "241326402",
				"Code"	=> "EMI",
			],
			"223437493" => [
				"SenderName" =>  "EMI MUSIC PUBLISHING LTD",
				"SenderID" => "223437493",
				"Code"	=> "EMI",
			],
			"738771798" => [
				"SenderName" =>  "Emp Elements Music Publishing",
				"SenderID" => "738771798",
				"Code"	=> "EMO",
			],
			"774947092" => [
				"SenderName" =>  "So Essential Tunes",
				"SenderID" => "774947092",
				"Code"	=> "EMP",
			],
			"831164756" => [
				"SenderName" =>  "Ekko Music Rights Europe",
				"SenderID" => "831164756",
				"Code"	=> "EMR",
			],
			"267602262" => [
				"SenderName" =>  "European Media Support (Ems) Bv",
				"SenderID" => "267602262",
				"Code"	=> "EMS",
			],
			"1188404343" => [
				"SenderName" =>  "Ls Emusik Publishing Gmbh",
				"SenderID" => "1188404343",
				"Code"	=> "EMU",
			],
			"506141788" => [
				"SenderName" =>  "ENDEMOL MUSIC NEDERLAND",
				"SenderID" => "506141788",
				"Code"	=> "END",
			],
			"728124549" => [
				"SenderName" =>  "Ensemble Editions",
				"SenderID" => "728124549",
				"Code"	=> "ENS",
			],
			"180282972" => [
				"SenderName" =>  "E O Smith Music",
				"SenderID" => "180282972",
				"Code"	=> "EOS",
			],
			"771394910" => [
				"SenderName" =>  "Epm Electronic",
				"SenderID" => "771394910",
				"Code"	=> "EP",
			],
			"767119320" => [
				"SenderName" =>  "Epm Music Usa",
				"SenderID" => "767119320",
				"Code"	=> "EP",
			],
			"600428984" => [
				"SenderName" =>  "Epm Online",
				"SenderID" => "600428984",
				"Code"	=> "EP",
			],
			"643952135" => [
				"SenderName" =>  "Emi Pakistan Ltd",
				"SenderID" => "643952135",
				"Code"	=> "EPA",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"253551281" => [
				"SenderName" =>  "EL PEDROSILLO S L ED MUSICALES",
				"SenderID" => "253551281",
				"Code"	=> "EPE",
			],
			"662786701" => [
				"SenderName" =>  "Peters C F Ltd Co Kg",
				"SenderID" => "662786701",
				"Code"	=> "EPG",
			],
			"1070108014" => [
				"SenderName" =>  "Epheritee",
				"SenderID" => "1070108014",
				"Code"	=> "EPH",
			],
			"587391699" => [
				"SenderName" =>  "Next Era",
				"SenderID" => "587391699",
				"Code"	=> "ERA",
			],
			"27638962" => [
				"SenderName" =>  "Saravah Editions Musicales Soc",
				"SenderID" => "27638962",
				"Code"	=> "ESA",
			],
			"407185370" => [
				"SenderName" =>  "ENTERPRISES SONOR MUSIK GMBH",
				"SenderID" => "407185370",
				"Code"	=> "ESM",
			],
			"688921389" => [
				"SenderName" =>  "Easy Tempo Europe Sl",
				"SenderID" => "688921389",
				"Code"	=> "ETE",
			],
			"455793515" => [
				"SenderName" =>  "E T Music Publishing",
				"SenderID" => "455793515",
				"Code"	=> "ETM",
			],
			"671667024" => [
				"SenderName" =>  "Easy Tempo Too",
				"SenderID" => "671667024",
				"Code"	=> "ETT",
			],
			"1015377092" => [
				"SenderName" =>  "Eap Uk",
				"SenderID" => "1015377092",
				"Code"	=> "EUK",
			],
			"369937889" => [
				"SenderName" =>  "Evertone Music Publishing",
				"SenderID" => "369937889",
				"Code"	=> "EVE",
			],
			"705772537" => [
				"SenderName" =>  "Evolution Media",
				"SenderID" => "705772537",
				"Code"	=> "EVO",
			],
			"713257756" => [
				"SenderName" =>  "Evolution Media (Uk) Limited",
				"SenderID" => "713257756",
				"Code"	=> "EVO",
			],
			"825740925" => [
				"SenderName" =>  "Evolving Sound Ltd",
				"SenderID" => "825740925",
				"Code"	=> "EVS",
			],
			"384203079" => [
				"SenderName" =>  "Les Editions Write Here Music",
				"SenderID" => "384203079",
				"Code"	=> "EWH",
			],
			"757578975" => [
				"SenderName" =>  "Exhibeo North America",
				"SenderID" => "757578975",
				"Code"	=> "EXH",
			],
			"759822101" => [
				"SenderName" =>  "Exhibeo Publishing",
				"SenderID" => "759822101",
				"Code"	=> "EXH",
			],
			"454570744" => [
				"SenderName" =>  "BAD BOYS PRODUCTIONS MUSIC BV",
				"SenderID" => "454570744",
				"Code"	=> "EXT",
			],
			"358038941" => [
				"SenderName" =>  "BAYHAM MUSIC LIBRARY",
				"SenderID" => "358038941",
				"Code"	=> "EXT",
			],
			"400308324" => [
				"SenderName" =>  "EXTREME AUSTRALIA PTY LTD",
				"SenderID" => "400308324",
				"Code"	=> "EXT",
			],
			"345600874" => [
				"SenderName" =>  "EXTREME PRODUCTION MUSIC USA",
				"SenderID" => "345600874",
				"Code"	=> "EXT",
			],
			"500879361" => [
				"SenderName" =>  "THE EXTREME MUSIC LIBRARY LTD",
				"SenderID" => "500879361",
				"Code"	=> "EXT",
			],
			"471983029" => [
				"SenderName" =>  "Songs To Your Eyes Publishing",
				"SenderID" => "471983029",
				"Code"	=> "EYE",
			],
			"886547281" => [
				"SenderName" =>  "Ediciones Zantas S L",
				"SenderID" => "886547281",
				"Code"	=> "EZE",
			],
			"9740391" => [
				"SenderName" =>  "Famous Music Corporation",
				"SenderID" => "9740391",
				"Code"	=> "FA",
			],
			"53332998" => [
				"SenderName" =>  "Faber Music Ltd",
				"SenderID" => "53332998",
				"Code"	=> "FAB",
			],
			"759969356" => [
				"SenderName" =>  "La Familia",
				"SenderID" => "759969356",
				"Code"	=> "FAM",
			],
			"692114744" => [
				"SenderName" =>  "Fanfan Music Liechti & Cie",
				"SenderID" => "692114744",
				"Code"	=> "FAN",
			],
			"593191135" => [
				"SenderName" =>  "Farrell Music Limited",
				"SenderID" => "593191135",
				"Code"	=> "FAR",
			],
			"433076085" => [
				"SenderName" =>  "Fat Mama Publishing Cc",
				"SenderID" => "433076085",
				"Code"	=> "FAT",
			],
			"445821355" => [
				"SenderName" =>  "Mama Dance Publishing",
				"SenderID" => "445821355",
				"Code"	=> "FAT",
			],
			"223367388" => [
				"SenderName" =>  "F B I Planning",
				"SenderID" => "223367388",
				"Code"	=> "FBI",
			],
			"216373875" => [
				"SenderName" =>  "Freibank Musikverlage Mark Chung E. K.",
				"SenderID" => "216373875",
				"Code"	=> "FBM",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"126621002" => [
				"SenderName" =>  "Firstcom",
				"SenderID" => "126621002",
				"Code"	=> "FC",
			],
			"700548571" => [
				"SenderName" =>  "411 Publishing Co 10",
				"SenderID" => "700548571",
				"Code"	=> "FCM",
			],
			"701691267" => [
				"SenderName" =>  "411 Publishing Company 20",
				"SenderID" => "701691267",
				"Code"	=> "FCM",
			],
			"701162889" => [
				"SenderName" =>  "Faircloud Music",
				"SenderID" => "701162889",
				"Code"	=> "FCM",
			],
			"774969176" => [
				"SenderName" =>  "Final Cue Music Library",
				"SenderID" => "774969176",
				"Code"	=> "FCU",
			],
			"284426746" => [
				"SenderName" =>  "Fc Walvisch Bv",
				"SenderID" => "284426746",
				"Code"	=> "FCW",
			],
			"462985612" => [
				"SenderName" =>  "Felt Music",
				"SenderID" => "462985612",
				"Code"	=> "FEL",
			],
			"45303215" => [
				"SenderName" =>  "Fever-Music",
				"SenderID" => "45303215",
				"Code"	=> "FEV",
			],
			"1005286789" => [
				"SenderName" =>  "Skygrazing Music",
				"SenderID" => "1005286789",
				"Code"	=> "FGP",
			],
			"183571750" => [
				"SenderName" =>  "Fie",
				"SenderID" => "183571750",
				"Code"	=> "FIE",
			],
			"896901974" => [
				"SenderName" =>  "Figure And Groove Publishing Uk",
				"SenderID" => "896901974",
				"Code"	=> "FIG",
			],
			"274063276" => [
				"SenderName" =>  "FINTAGE PUBLISHING AND COLLECTION B.V.",
				"SenderID" => "274063276",
				"Code"	=> "FIN",
			],
			"405227591" => [
				"SenderName" =>  "Engine Co 35 Music Publishing",
				"SenderID" => "405227591",
				"Code"	=> "FIV",
			],
			"1016537778" => [
				"SenderName" =>  "Filmkunst Musikverlag Gmbh",
				"SenderID" => "1016537778",
				"Code"	=> "FKM",
			],
			"280824364" => [
				"SenderName" =>  "FILMKUNST-MUSIKVERLAGS- UND PRODUKTIONSGESELLSCHAFT MBH",
				"SenderID" => "280824364",
				"Code"	=> "FKM",
			],
			"146928641" => [
				"SenderName" =>  "Frederic Leibovitz Editeur",
				"SenderID" => "146928641",
				"Code"	=> "FLE",
			],
			"1056604864" => [
				"SenderName" =>  "Felipe Barros Maia",
				"SenderID" => "1056604864",
				"Code"	=> "FLP",
			],
			"202282515" => [
				"SenderName" =>  "Flat Town Music Company",
				"SenderID" => "202282515",
				"Code"	=> "FLT",
			],
			"161238296" => [
				"SenderName" =>  "Fable Music Pty Ltd",
				"SenderID" => "161238296",
				"Code"	=> "FM",
			],
			"230301732" => [
				"SenderName" =>  "Fm Entretenimiento Sas",
				"SenderID" => "230301732",
				"Code"	=> "FME",
			],
			"471891918" => [
				"SenderName" =>  "Fairwood Music (Germany) Gmbh",
				"SenderID" => "471891918",
				"Code"	=> "FMG",
			],
			"642290754" => [
				"SenderName" =>  "Firstworks Music International Limited",
				"SenderID" => "642290754",
				"Code"	=> "FMI",
			],
			"538273242" => [
				"SenderName" =>  "Final Mix Online Cc",
				"SenderID" => "538273242",
				"Code"	=> "FMO",
			],
			"406788337" => [
				"SenderName" =>  "First Music Publishing",
				"SenderID" => "406788337",
				"Code"	=> "FMP",
			],
			"1209026195" => [
				"SenderName" =>  "First Note Music Trust",
				"SenderID" => "1209026195",
				"Code"	=> "FNM",
			],
			"356076943" => [
				"SenderName" =>  "Canto Del Mundo Music",
				"SenderID" => "356076943",
				"Code"	=> "FON",
			],
			"701691267" => [
				"SenderName" =>  "411 Publishing Company 20",
				"SenderID" => "701691267",
				"Code"	=> "FOO",
			],
			"369155434" => [
				"SenderName" =>  "New Fox Pico Songs Llc",
				"SenderID" => "369155434",
				"Code"	=> "FOX",
			],
			"1177536235" => [
				"SenderName" =>  "French Parade",
				"SenderID" => "1177536235",
				"Code"	=> "FPA",
			],
			"762539126" => [
				"SenderName" =>  "Fujipacific Music Inc",
				"SenderID" => "762539126",
				"Code"	=> "FPM",
			],
			"439013376" => [
				"SenderName" =>  "Finger Printz Music",
				"SenderID" => "439013376",
				"Code"	=> "FPR",
			],
			"1099211353" => [
				"SenderName" =>  "Freshtracks S.R.O.",
				"SenderID" => "1099211353",
				"Code"	=> "FRE",
			],
			"1167353155" => [
				"SenderName" =>  "Word Collections",
				"SenderID" => "1167353155",
				"Code"	=> "FRI",
			],
			"245694050" => [
				"SenderName" =>  "Frog Music",
				"SenderID" => "245694050",
				"Code"	=> "FRM",
			],
			"1072266864" => [
				"SenderName" =>  "Fromwithin B.V.",
				"SenderID" => "1072266864",
				"Code"	=> "FRO",
			],
			"716043274" => [
				"SenderName" =>  "Featherstone Music Publishing Limited",
				"SenderID" => "716043274",
				"Code"	=> "FRS",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"610931087" => [
				"SenderName" =>  "Frontline Publishing",
				"SenderID" => "610931087",
				"Code"	=> "FTL",
			],
			"197634721" => [
				"SenderName" =>  "F T Music",
				"SenderID" => "197634721",
				"Code"	=> "FTM",
			],
			"470632857" => [
				"SenderName" =>  "Finely Tuned Music",
				"SenderID" => "470632857",
				"Code"	=> "FTM",
			],
			"375316650" => [
				"SenderName" =>  "Super Fine Tunes",
				"SenderID" => "375316650",
				"Code"	=> "FTM",
			],
			"211541910" => [
				"SenderName" =>  "French Trade",
				"SenderID" => "211541910",
				"Code"	=> "FTP",
			],
			"1202154125" => [
				"SenderName" =>  "Freshtracks Music Ltd",
				"SenderID" => "1202154125",
				"Code"	=> "FTR",
			],
			"508968119" => [
				"SenderName" =>  "F & M Film Und Mediascore Musikverlag Gmbh",
				"SenderID" => "508968119",
				"Code"	=> "FUM",
			],
			"804904743" => [
				"SenderName" =>  "Future Songs Ltd",
				"SenderID" => "804904743",
				"Code"	=> "FUT",
			],
			"159896501" => [
				"SenderName" =>  "Fairwood Music Ltd",
				"SenderID" => "159896501",
				"Code"	=> "FWD",
			],
			"493749994" => [
				"SenderName" =>  "Fairwood Music Italia Srl",
				"SenderID" => "493749994",
				"Code"	=> "FWI",
			],
			"122369494" => [
				"SenderName" =>  "FIREWORKS MUSIC LTD",
				"SenderID" => "122369494",
				"Code"	=> "FWM",
			],
			"641760845" => [
				"SenderName" =>  "Frontier Works Inc",
				"SenderID" => "641760845",
				"Code"	=> "FWP",
			],
			"214142125" => [
				"SenderName" =>  "FOX",
				"SenderID" => "214142125",
				"Code"	=> "FX",
			],
			"719754802" => [
				"SenderName" =>  "Fox Fuse Llc",
				"SenderID" => "719754802",
				"Code"	=> "FXF",
			],
			"286256634" => [
				"SenderName" =>  "G 7 Music",
				"SenderID" => "286256634",
				"Code"	=> "G7M",
			],
			"618148936" => [
				"SenderName" =>  "Gentleman Gaga Music",
				"SenderID" => "618148936",
				"Code"	=> "GAG",
			],
			"891744499" => [
				"SenderName" =>  "Gifted Arts Management",
				"SenderID" => "891744499",
				"Code"	=> "GAM",
			],
			"675693591" => [
				"SenderName" =>  "Gargantuan Music",
				"SenderID" => "675693591",
				"Code"	=> "GAR",
			],
			"400153721" => [
				"SenderName" =>  "BOTE BOCK DER BOOSEY HAWKES BOTE BOCK GMBH CO EDITION",
				"SenderID" => "400153721",
				"Code"	=> "GBH",
			],
			"222891865" => [
				"SenderName" =>  "Grandcascade Music",
				"SenderID" => "222891865",
				"Code"	=> "GCM",
			],
			"1000896589" => [
				"SenderName" =>  "Gd Seventy Eight Music Ltd",
				"SenderID" => "1000896589",
				"Code"	=> "GDM",
			],
			"896450296" => [
				"SenderName" =>  "Gd Seventy Eight Se",
				"SenderID" => "896450296",
				"Code"	=> "GDS",
			],
			"270068579" => [
				"SenderName" =>  "Gemini Songs",
				"SenderID" => "270068579",
				"Code"	=> "GEM",
			],
			"87596711" => [
				"SenderName" =>  "Genevieve Music",
				"SenderID" => "87596711",
				"Code"	=> "GEN",
			],
			"590527731" => [
				"SenderName" =>  "Greengate Media",
				"SenderID" => "590527731",
				"Code"	=> "GGM",
			],
			"1029771059" => [
				"SenderName" =>  "Grange House Music",
				"SenderID" => "1029771059",
				"Code"	=> "GHM",
			],
			"54166194" => [
				"SenderName" =>  "Gismonti Edition",
				"SenderID" => "54166194",
				"Code"	=> "GIS",
			],
			"621722085" => [
				"SenderName" =>  "Gerard Et Jerome Music",
				"SenderID" => "621722085",
				"Code"	=> "GJM",
			],
			"1179129238" => [
				"SenderName" =>  "Good Kids Company",
				"SenderID" => "1179129238",
				"Code"	=> "GKC",
			],
			"504600794" => [
				"SenderName" =>  "Globe Art Publishing Gmbh",
				"SenderID" => "504600794",
				"Code"	=> "GLA",
			],
			"S" => [
				"SenderName" =>  "Gl Music",
				"SenderID" => "S",
				"Code"	=> "A",
			],
			"1192387140" => [
				"SenderName" =>  "Glory Box Music",
				"SenderID" => "1192387140",
				"Code"	=> "GLO",
			],
			"284361064" => [
				"SenderName" =>  "Glm Musikverlag E K",
				"SenderID" => "284361064",
				"Code"	=> "GLP",
			],
			"530120615" => [
				"SenderName" =>  "Galileo Music Communication Gmbh",
				"SenderID" => "530120615",
				"Code"	=> "GMC",
			],
			"1208533083" => [
				"SenderName" =>  "Gmi Rights Management",
				"SenderID" => "1208533083",
				"Code"	=> "GMI",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"21865593" => [
				"SenderName" =>  "Gallo (Africa) Ltd",
				"SenderID" => "21865593",
				"Code"	=> "GMP",
			],
			"845499686" => [
				"SenderName" =>  "4good",
				"SenderID" => "845499686",
				"Code"	=> "GOD",
			],
			"1102168411" => [
				"SenderName" =>  "Goldmann Music Gmbh",
				"SenderID" => "1102168411",
				"Code"	=> "GOL",
			],
			"49535754" => [
				"SenderName" =>  "Gone Gator Music",
				"SenderID" => "49535754",
				"Code"	=> "GON",
			],
			"62947262" => [
				"SenderName" =>  "Good-Tunes-Music Ag",
				"SenderID" => "62947262",
				"Code"	=> "GOT",
			],
			"249800554" => [
				"SenderName" =>  "GIA Publications Inc.",
				"SenderID" => "249800554",
				"Code"	=> "GP",
			],
			"505183380" => [
				"SenderName" =>  "Gramoscope Music",
				"SenderID" => "505183380",
				"Code"	=> "GRA",
			],
			"46955058" => [
				"SenderName" =>  "GREENSLEEVES PUBLISHING LIMITED",
				"SenderID" => "46955058",
				"Code"	=> "GRE",
			],
			"784585977" => [
				"SenderName" =>  "Gelfand Rennert & Feldman Publishing",
				"SenderID" => "784585977",
				"Code"	=> "GRF",
			],
			"588175500" => [
				"SenderName" =>  "Grounded Music France",
				"SenderID" => "588175500",
				"Code"	=> "GRM",
			],
			"1133708087" => [
				"SenderName" =>  "Greenroom Bv",
				"SenderID" => "1133708087",
				"Code"	=> "GRR",
			],
			"431452195" => [
				"SenderName" =>  "Grayson Matthews Publishing",
				"SenderID" => "431452195",
				"Code"	=> "GRY",
			],
			"541906163" => [
				"SenderName" =>  "Good Sounds Amsterdam Publishing Bv",
				"SenderID" => "541906163",
				"Code"	=> "GSA",
			],
			"630169273" => [
				"SenderName" =>  "Gothic Storm Music",
				"SenderID" => "630169273",
				"Code"	=> "GTH",
			],
			"768972274" => [
				"SenderName" =>  "Global Entertainment Songs",
				"SenderID" => "768972274",
				"Code"	=> "GTP",
			],
			"154214697" => [
				"SenderName" =>  "Global Talent Publishing",
				"SenderID" => "154214697",
				"Code"	=> "GTP",
			],
			"769033519" => [
				"SenderName" =>  "House Of Global Entertainment",
				"SenderID" => "769033519",
				"Code"	=> "GTP",
			],
			"769330121" => [
				"SenderName" =>  "Songs Of Global Entertainment",
				"SenderID" => "769330121",
				"Code"	=> "GTP",
			],
			"730778626" => [
				"SenderName" =>  "Guesstimate Gmbh",
				"SenderID" => "730778626",
				"Code"	=> "GUE",
			],
			"1047670653" => [
				"SenderName" =>  "Gvngaroo Publishing",
				"SenderID" => "1047670653",
				"Code"	=> "GVN",
			],
			"1034555970" => [
				"SenderName" =>  "Get The Work Done",
				"SenderID" => "1034555970",
				"Code"	=> "GWD",
			],
			"1006758960" => [
				"SenderName" =>  "Kr2 Publishing",
				"SenderID" => "1006758960",
				"Code"	=> "GWP",
			],
			"770983501" => [
				"SenderName" =>  "Haus Collection Musik",
				"SenderID" => "770983501",
				"Code"	=> "H03",
			],
			"750128760" => [
				"SenderName" =>  "Hacate Scandinavia",
				"SenderID" => "750128760",
				"Code"	=> "HAC",
			],
			"339377137" => [
				"SenderName" =>  "Hal Leonard LLC",
				"SenderID" => "339377137",
				"Code"	=> "HAL",
			],
			"690001774" => [
				"SenderName" =>  "That Boy That Beats Publishing",
				"SenderID" => "690001774",
				"Code"	=> "HAM",
			],
			"1165051482" => [
				"SenderName" =>  "Hapilos Publishing",
				"SenderID" => "1165051482",
				"Code"	=> "HAP",
			],
			"264241581" => [
				"SenderName" =>  "Hatfish Music Limited",
				"SenderID" => "264241581",
				"Code"	=> "HAT",
			],
			"383798303" => [
				"SenderName" =>  "Haawk Publishing",
				"SenderID" => "383798303",
				"Code"	=> "HAW",
			],
			"261774357" => [
				"SenderName" =>  "HORNALL BROTHERS MUSIC",
				"SenderID" => "261774357",
				"Code"	=> "HB",
			],
			"1233306791" => [
				"SenderName" =>  "Heartfeldt Publishing B.V.",
				"SenderID" => "1233306791",
				"Code"	=> "HEA",
			],
			"293839124" => [
				"SenderName" =>  "Hebbes Music Group Pty Ltd",
				"SenderID" => "293839124",
				"Code"	=> "HEB",
			],
			"335470079" => [
				"SenderName" =>  "Horipro Entertainment Group",
				"SenderID" => "335470079",
				"Code"	=> "HEG",
			],
			"599825769" => [
				"SenderName" =>  "Hen'S Teeth Music Pty Ltd",
				"SenderID" => "599825769",
				"Code"	=> "HEN",
			],
			"342139682" => [
				"SenderName" =>  "Hereinafter Music",
				"SenderID" => "342139682",
				"Code"	=> "HER",
			],
			"750807736" => [
				"SenderName" =>  "Hey Listen Publishing",
				"SenderID" => "750807736",
				"Code"	=> "HEY",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"NULL" => [
				"SenderName" =>  "Harry Fox",
				"SenderID" => "NULL",
				"Code"	=> "HF",
			],
			"254462469" => [
				"SenderName" =>  "High Fashion Music Bv",
				"SenderID" => "254462469",
				"Code"	=> "HFM",
			],
			"84934739" => [
				"SenderName" =>  "Cornet Buehnen-Und Musikverlag Heinz Gietz-Co Kg",
				"SenderID" => "84934739",
				"Code"	=> "HGM",
			],
			"773936791" => [
				"SenderName" =>  "Edition Cinevox August Seith Gbr",
				"SenderID" => "773936791",
				"Code"	=> "HGM",
			],
			"140111347" => [
				"SenderName" =>  "Edition Rialto Hans Gerig Kg",
				"SenderID" => "140111347",
				"Code"	=> "HGM",
			],
			"459094621" => [
				"SenderName" =>  "Presto Musik-Verlag Hans Gerig Kg",
				"SenderID" => "459094621",
				"Code"	=> "HGM",
			],
			"452620477" => [
				"SenderName" =>  "Rhine-Music Edition Hans Gerig Ohg",
				"SenderID" => "452620477",
				"Code"	=> "HGM",
			],
			"451562270" => [
				"SenderName" =>  "Viktoria Musik-Verlag Hans Gerig Kg",
				"SenderID" => "451562270",
				"Code"	=> "HGM",
			],
			"128910671" => [
				"SenderName" =>  "Heavy Hitters",
				"SenderID" => "128910671",
				"Code"	=> "HHM",
			],
			"290016983" => [
				"SenderName" =>  "John Sansone Music",
				"SenderID" => "290016983",
				"Code"	=> "HHM",
			],
			"238578628" => [
				"SenderName" =>  "Mopsy Music",
				"SenderID" => "238578628",
				"Code"	=> "HHM",
			],
			"653593325" => [
				"SenderName" =>  "Hi Five",
				"SenderID" => "653593325",
				"Code"	=> "HI5",
			],
			"1104376492" => [
				"SenderName" =>  "Hi Finesse Sonix Uk",
				"SenderID" => "1104376492",
				"Code"	=> "HIF",
			],
			"48155968" => [
				"SenderName" =>  "HANS KUSTERS MUSIC",
				"SenderID" => "48155968",
				"Code"	=> "HKM",
			],
			"11106359" => [
				"SenderName" =>  "PAPA'S MUSIC BV",
				"SenderID" => "11106359",
				"Code"	=> "HKM",
			],
			"509033087" => [
				"SenderName" =>  "Horus Music",
				"SenderID" => "509033087",
				"Code"	=> "HM",
			],
			"538169037" => [
				"SenderName" =>  "House Of Hassle Llc",
				"SenderID" => "538169037",
				"Code"	=> "HOH",
			],
			"535181463" => [
				"SenderName" =>  "Songs in the House of Hassle",
				"SenderID" => "535181463",
				"Code"	=> "HOH",
			],
			"680144065" => [
				"SenderName" =>  "Hot Streak Music B.V.",
				"SenderID" => "680144065",
				"Code"	=> "HOT",
			],
			"174232093" => [
				"SenderName" =>  "Horipro Inc",
				"SenderID" => "174232093",
				"Code"	=> "HPC",
			],
			"853820723" => [
				"SenderName" =>  "Hipgnosis Songs Fund Limited",
				"SenderID" => "853820723",
				"Code"	=> "HSF",
			],
			"1066528646" => [
				"SenderName" =>  "Hipgnosis Side A",
				"SenderID" => "1066528646",
				"Code"	=> "HSG",
			],
			"664621047" => [
				"SenderName" =>  "Hillsong Music Publishing Uk",
				"SenderID" => "664621047",
				"Code"	=> "HSP",
			],
			"268140271" => [
				"SenderName" =>  "HILLSONG PUBLISHING",
				"SenderID" => "268140271",
				"Code"	=> "HSP",
			],
			"289485009" => [
				"SenderName" =>  "SHOUT PUBLISHING",
				"SenderID" => "289485009",
				"Code"	=> "HSP",
			],
			"664566511" => [
				"SenderName" =>  "Shout! Music Publishing Uk",
				"SenderID" => "664566511",
				"Code"	=> "HSP",
			],
			"511290887" => [
				"SenderName" =>  "HTE",
				"SenderID" => "511290887",
				"Code"	=> "HTE",
			],
			"152393381" => [
				"SenderName" =>  "Editions Hurlantes",
				"SenderID" => "152393381",
				"Code"	=> "HUR",
			],
			"478853791" => [
				"SenderName" =>  "Have We Got Music For You",
				"SenderID" => "478853791",
				"Code"	=> "HWG",
			],
			"1132751486" => [
				"SenderName" =>  "Hydrus Music Publishing",
				"SenderID" => "1132751486",
				"Code"	=> "HYD",
			],
			"665005753" => [
				"SenderName" =>  "Hyvetown Music Inc",
				"SenderID" => "665005753",
				"Code"	=> "HYV",
			],
			"1015093304" => [
				"SenderName" =>  "Independent Culture Agency Ltd",
				"SenderID" => "1015093304",
				"Code"	=> "ICA",
			],
			"724812548" => [
				"SenderName" =>  "Intercym Music Publishing",
				"SenderID" => "724812548",
				"Code"	=> "ICM",
			],
			"729020952" => [
				"SenderName" =>  "Intercym Music Publishing Ii",
				"SenderID" => "729020952",
				"Code"	=> "ICM",
			],
			"346234962" => [
				"SenderName" =>  "IDM MUSIC LTD",
				"SenderID" => "346234962",
				"Code"	=> "IDM",
			],
			"1132443300" => [
				"SenderName" =>  "Identity Music Publishing",
				"SenderID" => "1132443300",
				"Code"	=> "IDN",
			],
			"162091983" => [
				"SenderName" =>  "THE INTERNATIONAL MUSIC NETWORK LTD",
				"SenderID" => "162091983",
				"Code"	=> "IG",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"1146267948" => [
				"SenderName" =>  "iGroove Publishing",
				"SenderID" => "1146267948",
				"Code"	=> "IGP",
			],
			"1090691159" => [
				"SenderName" =>  "Interlinked Productions",
				"SenderID" => "1090691159",
				"Code"	=> "ILK",
			],
			"1107465574" => [
				"SenderName" =>  "Iris Live Music Publishing",
				"SenderID" => "1107465574",
				"Code"	=> "ILM",
			],
			"445728241" => [
				"SenderName" =>  "IMRAS",
				"SenderID" => "445728241",
				"Code"	=> "IM",
			],
			"69676520" => [
				"SenderName" =>  "Boosey And Hawkes",
				"SenderID" => "69676520",
				"Code"	=> "IMA",
			],
			"576859189" => [
				"SenderName" =>  "SONGS OF IMAGEM MUSIC",
				"SenderID" => "576859189",
				"Code"	=> "IMA",
			],
			"621238676" => [
				"SenderName" =>  "Izdatelstvo Monolit Limited Liability Company",
				"SenderID" => "621238676",
				"Code"	=> "IMC",
			],
			"458511349" => [
				"SenderName" =>  "Editions Img Liechti Et Cie",
				"SenderID" => "458511349",
				"Code"	=> "IMG",
			],
			"438087734" => [
				"SenderName" =>  "Ingrooves",
				"SenderID" => "438087734",
				"Code"	=> "IMP",
			],
			"1168815428" => [
				"SenderName" =>  "Interstellar Music Services",
				"SenderID" => "1168815428",
				"Code"	=> "IMS",
			],
			"745598888" => [
				"SenderName" =>  "Integrity Music",
				"SenderID" => "745598888",
				"Code"	=> "IMU",
			],
			"575957098" => [
				"SenderName" =>  "Integrity Worship Music",
				"SenderID" => "575957098",
				"Code"	=> "IMU",
			],
			"1124578364" => [
				"SenderName" =>  "INSTNCT GmbH",
				"SenderID" => "1124578364",
				"Code"	=> "IN5",
			],
			"618723537" => [
				"SenderName" =>  "Before Indigi Music",
				"SenderID" => "618723537",
				"Code"	=> "IND",
			],
			"568298495" => [
				"SenderName" =>  "Infine",
				"SenderID" => "568298495",
				"Code"	=> "INF",
			],
			"822560455" => [
				"SenderName" =>  "Ink Music Gmbh",
				"SenderID" => "822560455",
				"Code"	=> "INK",
			],
			"753566320" => [
				"SenderName" =>  "Instyle Music",
				"SenderID" => "753566320",
				"Code"	=> "INS",
			],
			"264311588" => [
				"SenderName" =>  "Interzone Music Publishing Ltd",
				"SenderID" => "264311588",
				"Code"	=> "INT",
			],
			"859766465" => [
				"SenderName" =>  "Inverted Music Uk Ltd",
				"SenderID" => "859766465",
				"Code"	=> "INV",
			],
			"778924771" => [
				"SenderName" =>  "Ingrooves Music Publishing Llc",
				"SenderID" => "778924771",
				"Code"	=> "IPL",
			],
			"122468590" => [
				"SenderName" =>  "Iq Music Ltd",
				"SenderID" => "122468590",
				"Code"	=> "IQM",
			],
			"802587636" => [
				"SenderName" =>  "Interstellar Music Gmbh",
				"SenderID" => "802587636",
				"Code"	=> "IST",
			],
			"1216293667" => [
				"SenderName" =>  "Invicta Sound & Vision Unipessoal Lda",
				"SenderID" => "1216293667",
				"Code"	=> "ISV",
			],
			"150775375" => [
				"SenderName" =>  "Interference",
				"SenderID" => "150775375",
				"Code"	=> "ITF",
			],
			"32187500" => [
				"SenderName" =>  "Irmaos Vitale Editores Ltda",
				"SenderID" => "32187500",
				"Code"	=> "IVE",
			],
			"547358327" => [
				"SenderName" =>  "Intervox Production Music Publishing Gmbh",
				"SenderID" => "547358327",
				"Code"	=> "IVX",
			],
			"865057711" => [
				"SenderName" =>  "Jeune A Jamais",
				"SenderID" => "865057711",
				"Code"	=> "JAJ",
			],
			"1037029389" => [
				"SenderName" =>  "J8 Blue Street Music",
				"SenderID" => "1037029389",
				"Code"	=> "JAM",
			],
			"48696434" => [
				"SenderName" =>  "JANMAR MUSIC",
				"SenderID" => "48696434",
				"Code"	=> "JAN",
			],
			"129926839" => [
				"SenderName" =>  "Jdm Songs Ltd",
				"SenderID" => "129926839",
				"Code"	=> "JDM",
			],
			"340162308" => [
				"SenderName" =>  "Jordan Fields Music",
				"SenderID" => "340162308",
				"Code"	=> "JFM",
			],
			"160248788" => [
				"SenderName" =>  "Just Isnt Music Limited",
				"SenderID" => "160248788",
				"Code"	=> "JIM",
			],
			"1005548098" => [
				"SenderName" =>  "PUSTAKA JEKA PUBLISHING",
				"SenderID" => "1005548098",
				"Code"	=> "JK",
			],
			"132140823" => [
				"SenderName" =>  "Kluger Jean",
				"SenderID" => "132140823",
				"Code"	=> "JKM",
			],
			"857448298" => [
				"SenderName" =>  "Songs Of Jdm Music And Sound",
				"SenderID" => "857448298",
				"Code"	=> "JMS",
			],
			"129754059" => [
				"SenderName" =>  "Juan & Nelson Publishing",
				"SenderID" => "129754059",
				"Code"	=> "JNP",
			],
			"36901587" => [
				"SenderName" =>  "Johnny Company",
				"SenderID" => "36901587",
				"Code"	=> "JOC",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"568648100" => [
				"SenderName" =>  "Jingle Punks Music",
				"SenderID" => "568648100",
				"Code"	=> "JPM",
			],
			"519369427" => [
				"SenderName" =>  "JACK RUSSELL MUSIC LIMITED",
				"SenderID" => "519369427",
				"Code"	=> "JRM",
			],
			"780736711" => [
				"SenderName" =>  "Juston Records",
				"SenderID" => "780736711",
				"Code"	=> "JUS",
			],
			"262095571" => [
				"SenderName" =>  "Jw Media Music Ltd",
				"SenderID" => "262095571",
				"Code"	=> "JWM",
			],
			"534638737" => [
				"SenderName" =>  "K9 Music Publishing",
				"SenderID" => "534638737",
				"Code"	=> "K9M",
			],
			"1089896286" => [
				"SenderName" =>  "Kablamo Music Ltd",
				"SenderID" => "1089896286",
				"Code"	=> "KAB",
			],
			"791604721" => [
				"SenderName" =>  "KALAN MUZIK FILM VE YAYIM LIMITED SIRKETI",
				"SenderID" => "791604721",
				"Code"	=> "KAL",
			],
			"425343968" => [
				"SenderName" =>  "KASSNER ASSOCIATED PUBLISHERS LIMITED",
				"SenderID" => "425343968",
				"Code"	=> "KAP",
			],
			"376555425" => [
				"SenderName" =>  "Kara Muzik Edisyon Limited Sirketi",
				"SenderID" => "376555425",
				"Code"	=> "KAR",
			],
			"558168614" => [
				"SenderName" =>  "Kobrow Musikverlag Gmbh",
				"SenderID" => "558168614",
				"Code"	=> "KBR",
			],
			"750546346" => [
				"SenderName" =>  "Keep Clear Music Limited",
				"SenderID" => "750546346",
				"Code"	=> "KCM",
			],
			"1123142613" => [
				"SenderName" =>  "Kalmar Dansar Och Ler",
				"SenderID" => "1123142613",
				"Code"	=> "KDL",
			],
			"131183510" => [
				"SenderName" =>  "Kew Music B.V.",
				"SenderID" => "131183510",
				"Code"	=> "KEW",
			],
			"707985208" => [
				"SenderName" =>  "K6",
				"SenderID" => "707985208",
				"Code"	=> "KGN",
			],
			"730910272" => [
				"SenderName" =>  "Kgn Six",
				"SenderID" => "730910272",
				"Code"	=> "KGN",
			],
			"705881433" => [
				"SenderName" =>  "Kgn Six Music",
				"SenderID" => "705881433",
				"Code"	=> "KGN",
			],
			"486709016" => [
				"SenderName" =>  "Keep Hold Srl",
				"SenderID" => "486709016",
				"Code"	=> "KHS",
			],
			"856968369" => [
				"SenderName" =>  "Killer Sync",
				"SenderID" => "856968369",
				"Code"	=> "KIS",
			],
			"723843049" => [
				"SenderName" =>  "Harmonium Music",
				"SenderID" => "723843049",
				"Code"	=> "KIT",
			],
			"743454832" => [
				"SenderName" =>  "Kithara Entertainment",
				"SenderID" => "743454832",
				"Code"	=> "KIT",
			],
			"639575501" => [
				"SenderName" =>  "Kithara Musique",
				"SenderID" => "639575501",
				"Code"	=> "KIT",
			],
			"359708128" => [
				"SenderName" =>  "Act Music Publishing E.K.",
				"SenderID" => "359708128",
				"Code"	=> "KLA",
			],
			"296955301" => [
				"SenderName" =>  "Kobalt Songs Music Publishing",
				"SenderID" => "296955301",
				"Code"	=> "KM",
			],
			"456474529" => [
				"SenderName" =>  "Kobalt Music Publishing Italia",
				"SenderID" => "456474529",
				"Code"	=> "KOB",
			],
			"832688803" => [
				"SenderName" =>  "Kobalt Music Publishing Ltd",
				"SenderID" => "832688803",
				"Code"	=> "KOB",
			],
			"296955301" => [
				"SenderName" =>  "KOBALT MUSIC PUBLISHING LTD (KMP)",
				"SenderID" => "296955301",
				"Code"	=> "KOB",
			],
			"274018085" => [
				"SenderName" =>  "Songs In The Key Of Knife",
				"SenderID" => "274018085",
				"Code"	=> "KOK",
			],
			"1106381687" => [
				"SenderName" =>  "Korrect Services Ltd",
				"SenderID" => "1106381687",
				"Code"	=> "KOR",
			],
			"394572130" => [
				"SenderName" =>  "Compositions of Koze",
				"SenderID" => "394572130",
				"Code"	=> "KOZ",
			],
			"1005016628" => [
				"SenderName" =>  "Koze Music",
				"SenderID" => "1005016628",
				"Code"	=> "KOZ",
			],
			"397217332" => [
				"SenderName" =>  "Koze Songs",
				"SenderID" => "397217332",
				"Code"	=> "KOZ",
			],
			"830601770" => [
				"SenderName" =>  "Killphonic",
				"SenderID" => "830601770",
				"Code"	=> "KPH",
			],
			"393616241" => [
				"SenderName" =>  "Killphonic Llc",
				"SenderID" => "393616241",
				"Code"	=> "KPH",
			],
			"1076065461" => [
				"SenderName" =>  "Killphonic Rights",
				"SenderID" => "1076065461",
				"Code"	=> "KPH",
			],
			"873845983" => [
				"SenderName" =>  "Killphonic Worldwide",
				"SenderID" => "873845983",
				"Code"	=> "KPH",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"1129149363" => [
				"SenderName" =>  "Kick The Flame Publishing Gmbh",
				"SenderID" => "1129149363",
				"Code"	=> "KTF",
			],
			"839187300" => [
				"SenderName" =>  "Koei Tecmo Music Co Ltd",
				"SenderID" => "839187300",
				"Code"	=> "KTM",
			],
			"897561082" => [
				"SenderName" =>  "Kutmusic Italhouse Produzioni Musicali Di Nicola Battista",
				"SenderID" => "897561082",
				"Code"	=> "KUT",
			],
			"782389399" => [
				"SenderName" =>  "KVN PUBLISHING PTY LTD",
				"SenderID" => "782389399",
				"Code"	=> "KVN",
			],
			"435348848" => [
				"SenderName" =>  "Kingsway Music",
				"SenderID" => "435348848",
				"Code"	=> "KWM",
			],
			"891573105" => [
				"SenderName" =>  "Kycker",
				"SenderID" => "891573105",
				"Code"	=> "KYC",
			],
			"795703992" => [
				"SenderName" =>  "Know Your Rights",
				"SenderID" => "795703992",
				"Code"	=> "KYR",
			],
			"360820088" => [
				"SenderName" =>  "La Foux Bv",
				"SenderID" => "360820088",
				"Code"	=> "LAF",
			],
			"836953301" => [
				"SenderName" =>  "Little Assembly Limited",
				"SenderID" => "836953301",
				"Code"	=> "LAL",
			],
			"52491292" => [
				"SenderName" =>  "L A M Larghetto Music B V",
				"SenderID" => "52491292",
				"Code"	=> "LAM",
			],
			"617831246" => [
				"SenderName" =>  "Latin America Publishing",
				"SenderID" => "617831246",
				"Code"	=> "LAP",
			],
			"234379855" => [
				"SenderName" =>  "Little Big Beat Musikverlag Und Produktion Th",
				"SenderID" => "234379855",
				"Code"	=> "LBB",
			],
			"817919111" => [
				"SenderName" =>  "Little Brother Music Inc",
				"SenderID" => "817919111",
				"Code"	=> "LBM",
			],
			"818592999" => [
				"SenderName" =>  "Loose Club Edition",
				"SenderID" => "818592999",
				"Code"	=> "LCE",
			],
			"1169917215" => [
				"SenderName" =>  "Lofi Chill Radio Publishing",
				"SenderID" => "1169917215",
				"Code"	=> "LCR",
			],
			"179532342" => [
				"SenderName" =>  "Little Dreamer Music",
				"SenderID" => "179532342",
				"Code"	=> "LDM",
			],
			"683696195" => [
				"SenderName" =>  "Leg Warmers Music",
				"SenderID" => "683696195",
				"Code"	=> "LEG",
			],
			"378030657" => [
				"SenderName" =>  "Lemont Media Publishing Limited",
				"SenderID" => "378030657",
				"Code"	=> "LEM",
			],
			"886505300" => [
				"SenderName" =>  "Lemont Publishing",
				"SenderID" => "886505300",
				"Code"	=> "LEM",
			],
			"827030462" => [
				"SenderName" =>  "Le Grand Divertissement B.V.",
				"SenderID" => "827030462",
				"Code"	=> "LGD",
			],
			"871703333" => [
				"SenderName" =>  "Libzik",
				"SenderID" => "871703333",
				"Code"	=> "LIB",
			],
			"18062212" => [
				"SenderName" =>  "Lido Melodies",
				"SenderID" => "18062212",
				"Code"	=> "LID",
			],
			"518001398" => [
				"SenderName" =>  "LIONHEART MUSIC AB",
				"SenderID" => "518001398",
				"Code"	=> "LIO",
			],
			"1045607182" => [
				"SenderName" =>  "Lofi Jazz Radio",
				"SenderID" => "1045607182",
				"Code"	=> "LJR",
			],
			"652333463" => [
				"SenderName" =>  "Likade",
				"SenderID" => "652333463",
				"Code"	=> "LKD",
			],
			"865553502" => [
				"SenderName" =>  "Lost Kakapo Songs",
				"SenderID" => "865553502",
				"Code"	=> "LKS",
			],
			"1100450534" => [
				"SenderName" =>  "Laughter Music Ltd",
				"SenderID" => "1100450534",
				"Code"	=> "LML",
			],
			"1153671561" => [
				"SenderName" =>  "Lmnrecordsfr",
				"SenderID" => "1153671561",
				"Code"	=> "LMN",
			],
			"832957019" => [
				"SenderName" =>  "Ldh Music And Publishing Inc",
				"SenderID" => "832957019",
				"Code"	=> "LMP",
			],
			"130970590" => [
				"SenderName" =>  "Lorenz Corporation The",
				"SenderID" => "130970590",
				"Code"	=> "LOR",
			],
			"719169911" => [
				"SenderName" =>  "Lovecat Music Inc",
				"SenderID" => "719169911",
				"Code"	=> "LOV",
			],
			"1070758751" => [
				"SenderName" =>  "Luzonic Entertainment Publishing",
				"SenderID" => "1070758751",
				"Code"	=> "LPG",
			],
			"47938051" => [
				"SenderName" =>  "London Publishing House",
				"SenderID" => "47938051",
				"Code"	=> "LPH",
			],
			"1051362793" => [
				"SenderName" =>  "Shanghai Lyra Culture Co Ltd",
				"SenderID" => "1051362793",
				"Code"	=> "LRH",
			],
			"1202721704" => [
				"SenderName" =>  "Liberry",
				"SenderID" => "1202721704",
				"Code"	=> "LRR",
			],
			"888530980" => [
				"SenderName" =>  "Last Sonic Frontier",
				"SenderID" => "888530980",
				"Code"	=> "LSF",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"260819857" => [
				"SenderName" =>  "Lokdhun Telemedia Private Limited",
				"SenderID" => "260819857",
				"Code"	=> "LTP",
			],
			"1129257556" => [
				"SenderName" =>  "Lullify Publishing Blvd",
				"SenderID" => "1129257556",
				"Code"	=> "LUL",
			],
			"734446145" => [
				"SenderName" =>  "Saraiva Canejo Leitao Unipessoal Lda",
				"SenderID" => "734446145",
				"Code"	=> "LUS",
			],
			"1160578752" => [
				"SenderName" =>  "Levantine Music Uk Limited",
				"SenderID" => "1160578752",
				"Code"	=> "LVN",
			],
			"257008183" => [
				"SenderName" =>  "Lx-Editora-Lda",
				"SenderID" => "257008183",
				"Code"	=> "LXE",
			],
			"610972166" => [
				"SenderName" =>  "Lemon Yellow Music Services",
				"SenderID" => "610972166",
				"Code"	=> "LYM",
			],
			"1145968720" => [
				"SenderName" =>  "Lyric Global Copyright Services Crescendo Bv",
				"SenderID" => "1145968720",
				"Code"	=> "LYR",
			],
			"277979684" => [
				"SenderName" =>  "Musicallstars Bv",
				"SenderID" => "277979684",
				"Code"	=> "MA",
			],
			"661012194" => [
				"SenderName" =>  "Minha Autoria Assessoria Em Direitos Musicais Ltda Epp",
				"SenderID" => "661012194",
				"Code"	=> "MAA",
			],
			"730990926" => [
				"SenderName" =>  "Macloud Bv",
				"SenderID" => "730990926",
				"Code"	=> "MAC",
			],
			"391943529" => [
				"SenderName" =>  "Madyv Editions",
				"SenderID" => "391943529",
				"Code"	=> "MAD",
			],
			"658143825" => [
				"SenderName" =>  "Magic Arts Musikverlag Inh. Oliver Withoeft E.K.",
				"SenderID" => "658143825",
				"Code"	=> "MAG",
			],
			"282862048" => [
				"SenderName" =>  "Magic Arts Publishing Ltd",
				"SenderID" => "282862048",
				"Code"	=> "MAG",
			],
			"333861660" => [
				"SenderName" =>  "Magic Arts Publishing Usa",
				"SenderID" => "333861660",
				"Code"	=> "MAG",
			],
			"447654626" => [
				"SenderName" =>  "Make Sense",
				"SenderID" => "447654626",
				"Code"	=> "MAK",
			],
			"503733676" => [
				"SenderName" =>  "Songs Of Mam",
				"SenderID" => "503733676",
				"Code"	=> "MAM",
			],
			"659005834" => [
				"SenderName" =>  "Manners Mcdade Music Publishing Limited",
				"SenderID" => "659005834",
				"Code"	=> "MAN",
			],
			"497577876" => [
				"SenderName" =>  "Cloud Machine Music And Entertainment",
				"SenderID" => "497577876",
				"Code"	=> "MAP",
			],
			"586872783" => [
				"SenderName" =>  "Mars Music Ab",
				"SenderID" => "586872783",
				"Code"	=> "MAR",
			],
			"675558300" => [
				"SenderName" =>  "Mars Music Scandinavia",
				"SenderID" => "675558300",
				"Code"	=> "MAR",
			],
			"661395530" => [
				"SenderName" =>  "Masstrax Music Net",
				"SenderID" => "661395530",
				"Code"	=> "MAS",
			],
			"812305971" => [
				"SenderName" =>  "Mathambo Music",
				"SenderID" => "812305971",
				"Code"	=> "MAT",
			],
			"279262043" => [
				"SenderName" =>  "Mathambo Music Publishers",
				"SenderID" => "279262043",
				"Code"	=> "MAT",
			],
			"347550455" => [
				"SenderName" =>  "Mayimba Music",
				"SenderID" => "347550455",
				"Code"	=> "MAY",
			],
			"1076059061" => [
				"SenderName" =>  "Music By Blanks Publishing",
				"SenderID" => "1076059061",
				"Code"	=> "MBB",
			],
			"663869790" => [
				"SenderName" =>  "Mbmb Publishing Ltd",
				"SenderID" => "663869790",
				"Code"	=> "MBP",
			],
			"532770850" => [
				"SenderName" =>  "Music By Tafari Inc",
				"SenderID" => "532770850",
				"Code"	=> "MBT",
			],
			"621922173" => [
				"SenderName" =>  "Muziekuitgeverij Chrijoe",
				"SenderID" => "621922173",
				"Code"	=> "MCH",
			],
			"401474594" => [
				"SenderName" =>  "Mcjp Inc",
				"SenderID" => "401474594",
				"Code"	=> "MCJ",
			],
			"423304895" => [
				"SenderName" =>  "Music Code Limited",
				"SenderID" => "423304895",
				"Code"	=> "MCL",
			],
			"72077386" => [
				"SenderName" =>  "Mike Curb Music",
				"SenderID" => "72077386",
				"Code"	=> "MCM",
			],
			"514177665" => [
				"SenderName" =>  "Mcs Italia Ltd",
				"SenderID" => "514177665",
				"Code"	=> "MCS",
			],
			"405912183" => [
				"SenderName" =>  "MCS MUSIC LIMITED",
				"SenderID" => "405912183",
				"Code"	=> "MCS",
			],
			"209313888" => [
				"SenderName" =>  "Musicdirector Bv",
				"SenderID" => "209313888",
				"Code"	=> "MD",
			],
			"568696579" => [
				"SenderName" =>  "Marada France",
				"SenderID" => "568696579",
				"Code"	=> "MDA",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"85379634" => [
				"SenderName" =>  "Mummy Dust Music Ltd",
				"SenderID" => "85379634",
				"Code"	=> "MDM",
			],
			"1184603458" => [
				"SenderName" =>  "Meutone Digital Publishing",
				"SenderID" => "1184603458",
				"Code"	=> "MDP",
			],
			"645535338" => [
				"SenderName" =>  "Melodie Der Welt Gmbh & Co Kg",
				"SenderID" => "645535338",
				"Code"	=> "MDW",
			],
			"394809024" => [
				"SenderName" =>  "Memetics Ireland Limited",
				"SenderID" => "394809024",
				"Code"	=> "MEM",
			],
			"205636292" => [
				"SenderName" =>  "Metisse Music",
				"SenderID" => "205636292",
				"Code"	=> "MET",
			],
			"1142714388" => [
				"SenderName" =>  "Meutone Publications Llc",
				"SenderID" => "1142714388",
				"Code"	=> "MEU",
			],
			"508940347" => [
				"SenderName" =>  "Motion Focus Music",
				"SenderID" => "508940347",
				"Code"	=> "MFM",
			],
			"282431573" => [
				"SenderName" =>  "UNIVERSAL MUSIC PUBLISHING INTERNATIONAL LTD",
				"SenderID" => "282431573",
				"Code"	=> "MG",
			],
			"1111626505" => [
				"SenderName" =>  "Mc Lennan Global Isc",
				"SenderID" => "1111626505",
				"Code"	=> "MGI",
			],
			"647694891" => [
				"SenderName" =>  "Me Gusta 30 Music",
				"SenderID" => "647694891",
				"Code"	=> "MGM",
			],
			"802257565" => [
				"SenderName" =>  "Me Gusta Blue Music",
				"SenderID" => "802257565",
				"Code"	=> "MGM",
			],
			"802264178" => [
				"SenderName" =>  "Me Gusta Green Music",
				"SenderID" => "802264178",
				"Code"	=> "MGM",
			],
			"741485535" => [
				"SenderName" =>  "Me Gusta Music",
				"SenderID" => "741485535",
				"Code"	=> "MGM",
			],
			"796837761" => [
				"SenderName" =>  "Me Gusta Red Music",
				"SenderID" => "796837761",
				"Code"	=> "MGM",
			],
			"653166544" => [
				"SenderName" =>  "More Me Gusta Music",
				"SenderID" => "653166544",
				"Code"	=> "MGM",
			],
			"733092947" => [
				"SenderName" =>  "Tmgr",
				"SenderID" => "733092947",
				"Code"	=> "MGR",
			],
			"129857241" => [
				"SenderName" =>  "Jrm Music",
				"SenderID" => "129857241",
				"Code"	=> "MGT",
			],
			"1136534765" => [
				"SenderName" =>  "Musicgateway",
				"SenderID" => "1136534765",
				"Code"	=> "MGW",
			],
			"1178264140" => [
				"SenderName" =>  "Mhll Publishing",
				"SenderID" => "1178264140",
				"Code"	=> "MHL",
			],
			"580093355" => [
				"SenderName" =>  "Music And Images Gmbh",
				"SenderID" => "580093355",
				"Code"	=> "MI",
			],
			"1092046476" => [
				"SenderName" =>  "Music Incorporated Administration",
				"SenderID" => "1092046476",
				"Code"	=> "MIA",
			],
			"1237196839" => [
				"SenderName" =>  "Make It Happen Studio",
				"SenderID" => "1237196839",
				"Code"	=> "MIH",
			],
			"1005558192" => [
				"SenderName" =>  "Milo Publishing",
				"SenderID" => "1005558192",
				"Code"	=> "MIL",
			],
			"850853426" => [
				"SenderName" =>  "Mime Music Worldwide",
				"SenderID" => "850853426",
				"Code"	=> "MIM",
			],
			"205767860" => [
				"SenderName" =>  "Misty Music Ab",
				"SenderID" => "205767860",
				"Code"	=> "MIS",
			],
			"1012579780" => [
				"SenderName" =>  "Miura",
				"SenderID" => "1012579780",
				"Code"	=> "MIU",
			],
			"87524451" => [
				"SenderName" =>  "JOSEF WEINBERGER MUSIKVERLAG GMBH",
				"SenderID" => "87524451",
				"Code"	=> "MJW",
			],
			"463619539" => [
				"SenderName" =>  "Muziekuitgeverij Kassner Holland Bv",
				"SenderID" => "463619539",
				"Code"	=> "MKH",
			],
			"133347789" => [
				"SenderName" =>  "Music Sales LTD",
				"SenderID" => "133347789",
				"Code"	=> "ML",
			],
			"499371105" => [
				"SenderName" =>  "AFSG",
				"SenderID" => "499371105",
				"Code"	=> "MLG",
			],
			"536109367" => [
				"SenderName" =>  "JUST TOM",
				"SenderID" => "536109367",
				"Code"	=> "MLG",
			],
			"496697575" => [
				"SenderName" =>  "LARRY SPIER INC",
				"SenderID" => "496697575",
				"Code"	=> "MLG",
			],
			"20440541" => [
				"SenderName" =>  "MEMORY LANE MUSIC CORP",
				"SenderID" => "20440541",
				"Code"	=> "MLG",
			],
			"46880066" => [
				"SenderName" =>  "MEMORY LANE MUSIC LTD",
				"SenderID" => "46880066",
				"Code"	=> "MLG",
			],
			"594587882" => [
				"SenderName" =>  "SCION ARCTIC MUSIC",
				"SenderID" => "594587882",
				"Code"	=> "MLG",
			],
			"582114857" => [
				"SenderName" =>  "SCION FIVE MUSIC",
				"SenderID" => "582114857",
				"Code"	=> "MLG",
			],
			"497041046" => [
				"SenderName" =>  "SCION FOUR MUSIC LLC",
				"SenderID" => "497041046",
				"Code"	=> "MLG",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"583616820" => [
				"SenderName" =>  "SCION NORTH MUSIC LLC",
				"SenderID" => "583616820",
				"Code"	=> "MLG",
			],
			"496828394" => [
				"SenderName" =>  "SCION THREE MUSIC LLC",
				"SenderID" => "496828394",
				"Code"	=> "MLG",
			],
			"257809238" => [
				"SenderName" =>  "Missing Link Music Llc",
				"SenderID" => "257809238",
				"Code"	=> "MLM",
			],
			"892608107" => [
				"SenderName" =>  "MLV Group",
				"SenderID" => "892608107",
				"Code"	=> "MLV",
			],
			"697971368" => [
				"SenderName" =>  "Mmb Music Aps",
				"SenderID" => "697971368",
				"Code"	=> "MMB",
			],
			"401695867" => [
				"SenderName" =>  "Myrica Music Inc",
				"SenderID" => "401695867",
				"Code"	=> "MMC",
			],
			"774392114" => [
				"SenderName" =>  "Massive Music Entertainment",
				"SenderID" => "774392114",
				"Code"	=> "MME",
			],
			"842982998" => [
				"SenderName" =>  "Pt Massive Music Entertainment",
				"SenderID" => "842982998",
				"Code"	=> "MME",
			],
			"678883861" => [
				"SenderName" =>  "Mmghq Ltd.",
				"SenderID" => "678883861",
				"Code"	=> "MMG",
			],
			"443700481" => [
				"SenderName" =>  "Modjo Music Ltd",
				"SenderID" => "443700481",
				"Code"	=> "MML",
			],
			"149008284" => [
				"SenderName" =>  "Musique Et Music",
				"SenderID" => "149008284",
				"Code"	=> "MMM",
			],
			"460401791" => [
				"SenderName" =>  "Machiavelli Music Publishing",
				"SenderID" => "460401791",
				"Code"	=> "MMP",
			],
			"861673709" => [
				"SenderName" =>  "May Music Limited",
				"SenderID" => "861673709",
				"Code"	=> "MMU",
			],
			"426626652" => [
				"SenderName" =>  "Melmax",
				"SenderID" => "426626652",
				"Code"	=> "MMX",
			],
			"777756083" => [
				"SenderName" =>  "Mummy Publishing",
				"SenderID" => "777756083",
				"Code"	=> "MMY",
			],
			"575604531" => [
				"SenderName" =>  "MEDIAN MUZIK EDISYON LIMITED SIRKETI",
				"SenderID" => "575604531",
				"Code"	=> "MND",
			],
			"575605038" => [
				"SenderName" =>  "MEDIAN MUSIC INTERNATIONAL",
				"SenderID" => "575605038",
				"Code"	=> "MNF",
			],
			"850592526" => [
				"SenderName" =>  "Connect Eone Publishing B",
				"SenderID" => "850592526",
				"Code"	=> "MNK",
			],
			"549926894" => [
				"SenderName" =>  "Dualtone Songs",
				"SenderID" => "549926894",
				"Code"	=> "MNK",
			],
			"825099031" => [
				"SenderName" =>  "Dualtone Words And Songs",
				"SenderID" => "825099031",
				"Code"	=> "MNK",
			],
			"657512042" => [
				"SenderName" =>  "Ent One Publishing",
				"SenderID" => "657512042",
				"Code"	=> "MNK",
			],
			"1046583455" => [
				"SenderName" =>  "Entertainment One Gp Llc",
				"SenderID" => "1046583455",
				"Code"	=> "MNK",
			],
			"645971804" => [
				"SenderName" =>  "Entertainment One Music",
				"SenderID" => "645971804",
				"Code"	=> "MNK",
			],
			"637122268" => [
				"SenderName" =>  "Entertainment One Songs",
				"SenderID" => "637122268",
				"Code"	=> "MNK",
			],
			"770240267" => [
				"SenderName" =>  "Eone Music Canada",
				"SenderID" => "770240267",
				"Code"	=> "MNK",
			],
			"770240365" => [
				"SenderName" =>  "Eone Music Canada B",
				"SenderID" => "770240365",
				"Code"	=> "MNK",
			],
			"1100275619" => [
				"SenderName" =>  "Eone Music Canada G",
				"SenderID" => "1100275619",
				"Code"	=> "MNK",
			],
			"1100276812" => [
				"SenderName" =>  "Eone Music Canada S",
				"SenderID" => "1100276812",
				"Code"	=> "MNK",
			],
			"1162626075" => [
				"SenderName" =>  "Mnrk Music Publishing Uk",
				"SenderID" => "1162626075",
				"Code"	=> "MNK",
			],
			"421990069" => [
				"SenderName" =>  "Songs Of Koch",
				"SenderID" => "421990069",
				"Code"	=> "MNK",
			],
			"336771349" => [
				"SenderName" =>  "Suge Publishing",
				"SenderID" => "336771349",
				"Code"	=> "MNK",
			],
			"1090859729" => [
				"SenderName" =>  "M&N Media Group B.V.",
				"SenderID" => "1090859729",
				"Code"	=> "MNM",
			],
			"267196827" => [
				"SenderName" =>  "MONCUR STREET MUSIC LTD",
				"SenderID" => "267196827",
				"Code"	=> "MO",
			],
			"656824219" => [
				"SenderName" =>  "Minds On Fire",
				"SenderID" => "656824219",
				"Code"	=> "MOF",
			],
			"862931220" => [
				"SenderName" =>  "Mojo Music & Media Group Limited",
				"SenderID" => "862931220",
				"Code"	=> "MOJ",
			],
			"709648806" => [
				"SenderName" =>  "Music Of The Mothership",
				"SenderID" => "709648806",
				"Code"	=> "MOM",
			],
			"708139642" => [
				"SenderName" =>  "Songs Of The Mothership",
				"SenderID" => "708139642",
				"Code"	=> "MOM",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"708472828" => [
				"SenderName" =>  "The Mothership",
				"SenderID" => "708472828",
				"Code"	=> "MOM",
			],
			"21202261" => [
				"SenderName" =>  "Mondiamusic",
				"SenderID" => "21202261",
				"Code"	=> "MON",
			],
			"833218453" => [
				"SenderName" =>  "Motus Music Limited",
				"SenderID" => "833218453",
				"Code"	=> "MOT",
			],
			"434304490" => [
				"SenderName" =>  "Maximo Aguirre Music Publishing Inc",
				"SenderID" => "434304490",
				"Code"	=> "MPA",
			],
			"47821473" => [
				"SenderName" =>  "Mpl Communications Ltd",
				"SenderID" => "47821473",
				"Code"	=> "MPL",
			],
			"748300839" => [
				"SenderName" =>  "Empire San Francisco",
				"SenderID" => "748300839",
				"Code"	=> "MPR",
			],
			"715020885" => [
				"SenderName" =>  "Empire Sf",
				"SenderID" => "715020885",
				"Code"	=> "MPR",
			],
			"747866487" => [
				"SenderName" =>  "Empire Strikes First",
				"SenderID" => "747866487",
				"Code"	=> "MPR",
			],
			"1178537226" => [
				"SenderName" =>  "Merchant Publishing Trinbago",
				"SenderID" => "1178537226",
				"Code"	=> "MPT",
			],
			"452659536" => [
				"SenderName" =>  "Zavitson Music",
				"SenderID" => "452659536",
				"Code"	=> "MPW",
			],
			"653386036" => [
				"SenderName" =>  "Music Rights Management Limited",
				"SenderID" => "653386036",
				"Code"	=> "MRM",
			],
			"61094890" => [
				"SenderName" =>  "Music Sales Corporation / Embassy",
				"SenderID" => "61094890",
				"Code"	=> "MS",
			],
			"2021" => [
				"SenderName" =>  "Mellow Sounds Blvd MSB 00372350768 13",
				"SenderID" => "2021",
				"Code"	=> "07",
			],
			"823523750" => [
				"SenderName" =>  "Musigamy",
				"SenderID" => "823523750",
				"Code"	=> "MSG",
			],
			"71904874" => [
				"SenderName" =>  "MUSHROOM MUSIC PTY LTD",
				"SenderID" => "71904874",
				"Code"	=> "MSH",
			],
			"610875064" => [
				"SenderName" =>  "Map Catalogs",
				"SenderID" => "610875064",
				"Code"	=> "MSI",
			],
			"128852164" => [
				"SenderName" =>  "Msi Music Administration",
				"SenderID" => "128852164",
				"Code"	=> "MSI",
			],
			"380422382" => [
				"SenderName" =>  "Muserk Rights Management",
				"SenderID" => "380422382",
				"Code"	=> "MSK",
			],
			"198330" => [
				"SenderName" =>  "Adler Musik-Verlag",
				"SenderID" => "198330",
				"Code"	=> "MSL",
			],
			"287553426" => [
				"SenderName" =>  "Air Franz Edition",
				"SenderID" => "287553426",
				"Code"	=> "MSL",
			],
			"353351" => [
				"SenderName" =>  "Akla Musikverlag",
				"SenderID" => "353351",
				"Code"	=> "MSL",
			],
			"890928981" => [
				"SenderName" =>  "Alemannia Musikverlag Thomas Meisel Edition",
				"SenderID" => "890928981",
				"Code"	=> "MSL",
			],
			"694786377" => [
				"SenderName" =>  "Amv Publishing Gmbh",
				"SenderID" => "694786377",
				"Code"	=> "MSL",
			],
			"780386417" => [
				"SenderName" =>  "Artmosphaere Edition",
				"SenderID" => "780386417",
				"Code"	=> "MSL",
			],
			"890924699" => [
				"SenderName" =>  "Bars Richard Buehnenverlag Die Rampe Thomas Meisel Edition",
				"SenderID" => "890924699",
				"Code"	=> "MSL",
			],
			"568142437" => [
				"SenderName" =>  "C.A.R.E. Music Group Gmbh",
				"SenderID" => "568142437",
				"Code"	=> "MSL",
			],
			"895673177" => [
				"SenderName" =>  "Carabeo Edition",
				"SenderID" => "895673177",
				"Code"	=> "MSL",
			],
			"615710960" => [
				"SenderName" =>  "Chamaro Musikverlag Marco Kloss",
				"SenderID" => "615710960",
				"Code"	=> "MSL",
			],
			"652395629" => [
				"SenderName" =>  "Dietzmann Gerhard Edition",
				"SenderID" => "652395629",
				"Code"	=> "MSL",
			],
			"9006911" => [
				"SenderName" =>  "Echo Musikverlag Gmbh",
				"SenderID" => "9006911",
				"Code"	=> "MSL",
			],
			"262168177" => [
				"SenderName" =>  "Edition Intro Meisel Gmbh",
				"SenderID" => "262168177",
				"Code"	=> "MSL",
			],
			"261348867" => [
				"SenderName" =>  "Edition Meisel Gmbh",
				"SenderID" => "261348867",
				"Code"	=> "MSL",
			],
			"367933910" => [
				"SenderName" =>  "Edition Nca Publishing",
				"SenderID" => "367933910",
				"Code"	=> "MSL",
			],
			"405186575" => [
				"SenderName" =>  "Erimusic Edition",
				"SenderID" => "405186575",
				"Code"	=> "MSL",
			],
			"269002770" => [
				"SenderName" =>  "Figaro Verlag Marieluise Kollo Edition",
				"SenderID" => "269002770",
				"Code"	=> "MSL",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"708283635" => [
				"SenderName" =>  "Firstlineaudio Edition",
				"SenderID" => "708283635",
				"Code"	=> "MSL",
			],
			"280838054" => [
				"SenderName" =>  "Gabriel Edition Gmbh",
				"SenderID" => "280838054",
				"Code"	=> "MSL",
			],
			"141308118" => [
				"SenderName" =>  "Hansa Musik Verlag Gmbh",
				"SenderID" => "141308118",
				"Code"	=> "MSL",
			],
			"890924206" => [
				"SenderName" =>  "Harrison Musikverlag Thomas Meisel Edition",
				"SenderID" => "890924206",
				"Code"	=> "MSL",
			],
			"659831797" => [
				"SenderName" =>  "Jay Neero Music Edition",
				"SenderID" => "659831797",
				"Code"	=> "MSL",
			],
			"890783982" => [
				"SenderName" =>  "Keine Faxen Publishing Edition",
				"SenderID" => "890783982",
				"Code"	=> "MSL",
			],
			"568869278" => [
				"SenderName" =>  "Khb Music Edition",
				"SenderID" => "568869278",
				"Code"	=> "MSL",
			],
			"849888649" => [
				"SenderName" =>  "Kim Planert Music Global",
				"SenderID" => "849888649",
				"Code"	=> "MSL",
			],
			"860031277" => [
				"SenderName" =>  "Kim Planert Music Worldwide",
				"SenderID" => "860031277",
				"Code"	=> "MSL",
			],
			"269004568" => [
				"SenderName" =>  "Kollo Verlag Willi Buehne Film Musik Edition",
				"SenderID" => "269004568",
				"Code"	=> "MSL",
			],
			"405186281" => [
				"SenderName" =>  "Laufton Edition",
				"SenderID" => "405186281",
				"Code"	=> "MSL",
			],
			"890925203" => [
				"SenderName" =>  "Lorena Musikverlag Thomas Meisel Edition",
				"SenderID" => "890925203",
				"Code"	=> "MSL",
			],
			"274101595" => [
				"SenderName" =>  "M8 Musik Edition",
				"SenderID" => "274101595",
				"Code"	=> "MSL",
			],
			"653612747" => [
				"SenderName" =>  "Made In Germany Edition",
				"SenderID" => "653612747",
				"Code"	=> "MSL",
			],
			"850889693" => [
				"SenderName" =>  "Majestic Edition",
				"SenderID" => "850889693",
				"Code"	=> "MSL",
			],
			"882387789" => [
				"SenderName" =>  "Marisa Edition",
				"SenderID" => "882387789",
				"Code"	=> "MSL",
			],
			"856229904" => [
				"SenderName" =>  "Marquardt Edition",
				"SenderID" => "856229904",
				"Code"	=> "MSL",
			],
			"225677847" => [
				"SenderName" =>  "Mc Four Edition",
				"SenderID" => "225677847",
				"Code"	=> "MSL",
			],
			"498665091" => [
				"SenderName" =>  "Media29 Publishing Edition",
				"SenderID" => "498665091",
				"Code"	=> "MSL",
			],
			"285155746" => [
				"SenderName" =>  "Mokri Edition",
				"SenderID" => "285155746",
				"Code"	=> "MSL",
			],
			"21237234" => [
				"SenderName" =>  "Monopol Verlag Gmbh",
				"SenderID" => "21237234",
				"Code"	=> "MSL",
			],
			"215707289" => [
				"SenderName" =>  "Musicolor Musikverlag Ipach Siegfried Georg",
				"SenderID" => "215707289",
				"Code"	=> "MSL",
			],
			"528785214" => [
				"SenderName" =>  "Nero Musikverlag Gmbh Co Ohg",
				"SenderID" => "528785214",
				"Code"	=> "MSL",
			],
			"478652017" => [
				"SenderName" =>  "Nfp Musicas Edition",
				"SenderID" => "478652017",
				"Code"	=> "MSL",
			],
			"683500153" => [
				"SenderName" =>  "Oliver Deville Edition",
				"SenderID" => "683500153",
				"Code"	=> "MSL",
			],
			"426662158" => [
				"SenderName" =>  "Plessow Musikverlag Gmbh Edition",
				"SenderID" => "426662158",
				"Code"	=> "MSL",
			],
			"121135041" => [
				"SenderName" =>  "Prima Musikverlag Gmbh",
				"SenderID" => "121135041",
				"Code"	=> "MSL",
			],
			"244712775" => [
				"SenderName" =>  "Primero Musikverlag Edition",
				"SenderID" => "244712775",
				"Code"	=> "MSL",
			],
			"46246192" => [
				"SenderName" =>  "Puma Musikverlag Gmbh",
				"SenderID" => "46246192",
				"Code"	=> "MSL",
			],
			"25217022" => [
				"SenderName" =>  "Radio-Tele-Music Gmbh",
				"SenderID" => "25217022",
				"Code"	=> "MSL",
			],
			"246849431" => [
				"SenderName" =>  "Rmi Edition",
				"SenderID" => "246849431",
				"Code"	=> "MSL",
			],
			"561034384" => [
				"SenderName" =>  "Rockstroh Edition",
				"SenderID" => "561034384",
				"Code"	=> "MSL",
			],
			"895667365" => [
				"SenderName" =>  "Sahilli Edition",
				"SenderID" => "895667365",
				"Code"	=> "MSL",
			],
			"363962925" => [
				"SenderName" =>  "Schuka Edition",
				"SenderID" => "363962925",
				"Code"	=> "MSL",
			],
			"209778045" => [
				"SenderName" =>  "Schulenburg Edition Co",
				"SenderID" => "209778045",
				"Code"	=> "MSL",
			],
			"42372502" => [
				"SenderName" =>  "Sinus Musikverlag Hans Ulrich Weigel Gmbh",
				"SenderID" => "42372502",
				"Code"	=> "MSL",
			],
			"856225426" => [
				"SenderName" =>  "Songcontext Edition",
				"SenderID" => "856225426",
				"Code"	=> "MSL",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"444970927" => [
				"SenderName" =>  "Soundjack Music Edition",
				"SenderID" => "444970927",
				"Code"	=> "MSL",
			],
			"405186771" => [
				"SenderName" =>  "Tonart Edition",
				"SenderID" => "405186771",
				"Code"	=> "MSL",
			],
			"764948782" => [
				"SenderName" =>  "Tsmp Edition",
				"SenderID" => "764948782",
				"Code"	=> "MSL",
			],
			"1018774259" => [
				"SenderName" =>  "Welovemelodies Publishing Inh. Bernhard Wittgruber",
				"SenderID" => "1018774259",
				"Code"	=> "MSL",
			],
			"215196286" => [
				"SenderName" =>  "Weltverbesserer Musikverlag Gmbh Kunze Heinz",
				"SenderID" => "215196286",
				"Code"	=> "MSL",
			],
			"280066774" => [
				"SenderName" =>  "Zeidler Werner Musikverlag Edition",
				"SenderID" => "280066774",
				"Code"	=> "MSL",
			],
			"798254976" => [
				"SenderName" =>  "Zeilenreich Edition",
				"SenderID" => "798254976",
				"Code"	=> "MSL",
			],
			"272320788" => [
				"SenderName" =>  "Zigzett Edition",
				"SenderID" => "272320788",
				"Code"	=> "MSL",
			],
			"133207121" => [
				"SenderName" =>  "Musinfo Les Editions",
				"SenderID" => "133207121",
				"Code"	=> "MSO",
			],
			"471454847" => [
				"SenderName" =>  "Massive Publishing Bv",
				"SenderID" => "471454847",
				"Code"	=> "MSV",
			],
			"186762429" => [
				"SenderName" =>  "Megatrax Music",
				"SenderID" => "186762429",
				"Code"	=> "MT",
			],
			"817344242" => [
				"SenderName" =>  "Materia Collections",
				"SenderID" => "817344242",
				"Code"	=> "MTC",
			],
			"863766984" => [
				"SenderName" =>  "Metropolis Songs Limited",
				"SenderID" => "863766984",
				"Code"	=> "MTP",
			],
			"514289062" => [
				"SenderName" =>  "Motor Entertainment Gmbh",
				"SenderID" => "514289062",
				"Code"	=> "MTR",
			],
			"226707668" => [
				"SenderName" =>  "Musica Aparte S A",
				"SenderID" => "226707668",
				"Code"	=> "MUA",
			],
			"153661966" => [
				"SenderName" =>  "Musicjag",
				"SenderID" => "153661966",
				"Code"	=> "MUJ",
			],
			"833215854" => [
				"SenderName" =>  "Muchas Music",
				"SenderID" => "833215854",
				"Code"	=> "MUM",
			],
			"162172689" => [
				"SenderName" =>  "Mute Song",
				"SenderID" => "162172689",
				"Code"	=> "MUS",
			],
			"802054486" => [
				"SenderName" =>  "Anthems Of Musica Publishing",
				"SenderID" => "802054486",
				"Code"	=> "MUX",
			],
			"696502612" => [
				"SenderName" =>  "Musiqware America",
				"SenderID" => "696502612",
				"Code"	=> "MWL",
			],
			"672809222" => [
				"SenderName" =>  "Musiqware Canada Llp",
				"SenderID" => "672809222",
				"Code"	=> "MWL",
			],
			"1000076242" => [
				"SenderName" =>  "Musiqware Gmbh",
				"SenderID" => "1000076242",
				"Code"	=> "MWL",
			],
			"361540677" => [
				"SenderName" =>  "Musiqware International Ug",
				"SenderID" => "361540677",
				"Code"	=> "MWL",
			],
			"588436204" => [
				"SenderName" =>  "Musiqware Ltd",
				"SenderID" => "588436204",
				"Code"	=> "MWL",
			],
			"704478442" => [
				"SenderName" =>  "Musiqware Ltd",
				"SenderID" => "704478442",
				"Code"	=> "MWL",
			],
			"361540873" => [
				"SenderName" =>  "Musiqware Publishing Gmbh",
				"SenderID" => "361540873",
				"Code"	=> "MWL",
			],
			"711469258" => [
				"SenderName" =>  "Musiqware Usa",
				"SenderID" => "711469258",
				"Code"	=> "MWL",
			],
			"682380235" => [
				"SenderName" =>  "Musiqware Worldwide Ltd",
				"SenderID" => "682380235",
				"Code"	=> "MWL",
			],
			"391619538" => [
				"SenderName" =>  "My Music Library",
				"SenderID" => "391619538",
				"Code"	=> "MYL",
			],
			"610808573" => [
				"SenderName" =>  "Mymusicrights Publishing",
				"SenderID" => "610808573",
				"Code"	=> "MYM",
			],
			"604034498" => [
				"SenderName" =>  "Mystic Rumba",
				"SenderID" => "604034498",
				"Code"	=> "MYR",
			],
			"623497339" => [
				"SenderName" =>  "Muzikal Productions Entertainment Volkan Guecer",
				"SenderID" => "623497339",
				"Code"	=> "MZK",
			],
			"1034031620" => [
				"SenderName" =>  "Mezzo Agency",
				"SenderID" => "1034031620",
				"Code"	=> "MZO",
			],
			"217651966" => [
				"SenderName" =>  "Nanada B V",
				"SenderID" => "217651966",
				"Code"	=> "NAN",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"23707111" => [
				"SenderName" =>  "Nazzenphlat Music",
				"SenderID" => "23707111",
				"Code"	=> "NAZ",
			],
			"22305535" => [
				"SenderName" =>  "Nichion Inc",
				"SenderID" => "22305535",
				"Code"	=> "NCH",
			],
			"195180064" => [
				"SenderName" =>  "Nicky Kay Music",
				"SenderID" => "195180064",
				"Code"	=> "NCK",
			],
			"840798998" => [
				"SenderName" =>  "No Copyright Music",
				"SenderID" => "840798998",
				"Code"	=> "NCM",
			],
			"1124578364" => [
				"SenderName" =>  "ND-VERLAG GMBH",
				"SenderID" => "1124578364",
				"Code"	=> "NDV",
			],
			"338120292" => [
				"SenderName" =>  "NEN MUSIC",
				"SenderID" => "338120292",
				"Code"	=> "NEN",
			],
			"1074272566" => [
				"SenderName" =>  "Neof Music Group",
				"SenderID" => "1074272566",
				"Code"	=> "NEO",
			],
			"270307395" => [
				"SenderName" =>  "NETTWERK MUSIC PUBLISHING (CA)",
				"SenderID" => "270307395",
				"Code"	=> "NET",
			],
			"482305660" => [
				"SenderName" =>  "NETTWERK ONE MUSIC CANADA LTD",
				"SenderID" => "482305660",
				"Code"	=> "NET",
			],
			"442773058" => [
				"SenderName" =>  "NETTWERK SONGS PUBLISHING LTD",
				"SenderID" => "442773058",
				"Code"	=> "NET",
			],
			"1088868100" => [
				"SenderName" =>  "Nextone Inc.",
				"SenderID" => "1088868100",
				"Code"	=> "NEX",
			],
			"52907775" => [
				"SenderName" =>  "NFC",
				"SenderID" => "52907775",
				"Code"	=> "NFC",
			],
			"897081197" => [
				"SenderName" =>  "Nfl Films",
				"SenderID" => "897081197",
				"Code"	=> "NFL",
			],
			"793190710" => [
				"SenderName" =>  "Maisie Anthems",
				"SenderID" => "793190710",
				"Code"	=> "NFX",
			],
			"793234913" => [
				"SenderName" =>  "Maisie Beats",
				"SenderID" => "793234913",
				"Code"	=> "NFX",
			],
			"834017950" => [
				"SenderName" =>  "Maisie Songs",
				"SenderID" => "834017950",
				"Code"	=> "NFX",
			],
			"1087290539" => [
				"SenderName" =>  "Nomeos Global Publishing Sas",
				"SenderID" => "1087290539",
				"Code"	=> "NGP",
			],
			"1083923841" => [
				"SenderName" =>  "Anikdotes Music",
				"SenderID" => "1083923841",
				"Code"	=> "NIK",
			],
			"1026930968" => [
				"SenderName" =>  "National Organization Of Independent Songwriters",
				"SenderID" => "1026930968",
				"Code"	=> "NIS",
			],
			"889318870" => [
				"SenderName" =>  "No Kings Music",
				"SenderID" => "889318870",
				"Code"	=> "NKM",
			],
			"1099157226" => [
				"SenderName" =>  "Noremac Songs Bravo",
				"SenderID" => "1099157226",
				"Code"	=> "NMB",
			],
			"Srl" => [
				"SenderName" =>  "Nuovi Media &",
				"SenderID" => "Srl",
				"Code"	=> "Comunicazione",
			],
			"52254306" => [
				"SenderName" =>  "Nada Music Gmbh",
				"SenderID" => "52254306",
				"Code"	=> "NMG",
			],
			"492231658" => [
				"SenderName" =>  "National Musical Publishers",
				"SenderID" => "492231658",
				"Code"	=> "NMP",
			],
			"889252191" => [
				"SenderName" =>  "North Note Publishing",
				"SenderID" => "889252191",
				"Code"	=> "NNP",
			],
			"24050337" => [
				"SenderName" =>  "Noel Music Publishing Co Ltd",
				"SenderID" => "24050337",
				"Code"	=> "NOE",
			],
			"718415248" => [
				"SenderName" =>  "North Music Group Llc",
				"SenderID" => "718415248",
				"Code"	=> "NOM",
			],
			"267537240" => [
				"SenderName" =>  "Nordton Edition",
				"SenderID" => "267537240",
				"Code"	=> "NOR",
			],
			"686461309" => [
				"SenderName" =>  "No Sheet Music Ltd",
				"SenderID" => "686461309",
				"Code"	=> "NOS",
			],
			"201931901" => [
				"SenderName" =>  "Nota Bene Music",
				"SenderID" => "201931901",
				"Code"	=> "NOT",
			],
			"1050221134" => [
				"SenderName" =>  "Novum Publishing",
				"SenderID" => "1050221134",
				"Code"	=> "NOV",
			],
			"1185874019" => [
				"SenderName" =>  "North Star Production Music",
				"SenderID" => "1185874019",
				"Code"	=> "NSP",
			],
			"161238688" => [
				"SenderName" =>  "Native Tongue Music Publishing",
				"SenderID" => "161238688",
				"Code"	=> "NTM",
			],
			"843555620" => [
				"SenderName" =>  "Ninja Tune Production Music",
				"SenderID" => "843555620",
				"Code"	=> "NTP",
			],
			"42012247" => [
				"SenderName" =>  "Nippon Television Music Corporation",
				"SenderID" => "42012247",
				"Code"	=> "NVM",
			],
			"1142279668" => [
				"SenderName" =>  "Novecore Publishing",
				"SenderID" => "1142279668",
				"Code"	=> "NVP",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"724721356" => [
				"SenderName" =>  "Nw Collections",
				"SenderID" => "724721356",
				"Code"	=> "NWC",
			],
			"1093524557" => [
				"SenderName" =>  "Made After Sunset",
				"SenderID" => "1093524557",
				"Code"	=> "NXT",
			],
			"1092376057" => [
				"SenderName" =>  "Next To Museum Publishing",
				"SenderID" => "1092376057",
				"Code"	=> "NXT",
			],
			"391626935" => [
				"SenderName" =>  "Anthem Entertainment B",
				"SenderID" => "391626935",
				"Code"	=> "OL",
			],
			"708252356" => [
				"SenderName" =>  "Ole (Scandinavia)",
				"SenderID" => "708252356",
				"Code"	=> "OL",
			],
			"709413941" => [
				"SenderName" =>  "Ole (Uk)",
				"SenderID" => "709413941",
				"Code"	=> "OL",
			],
			"468068424" => [
				"SenderName" =>  "OLE MEDIA MANAGEMENT LP",
				"SenderID" => "468068424",
				"Code"	=> "OL",
			],
			"42957762" => [
				"SenderName" =>  "On Associates Music Publisher Inc",
				"SenderID" => "42957762",
				"Code"	=> "ONA",
			],
			"371800279" => [
				"SenderName" =>  "Onerpm Publishing",
				"SenderID" => "371800279",
				"Code"	=> "ONE",
			],
			"589614989" => [
				"SenderName" =>  "120 Publishing Pty Ltd",
				"SenderID" => "589614989",
				"Code"	=> "ONT",
			],
			"1120306919" => [
				"SenderName" =>  "10969 Inc",
				"SenderID" => "1120306919",
				"Code"	=> "OOR",
			],
			"828377012" => [
				"SenderName" =>  "One Publishing Group",
				"SenderID" => "828377012",
				"Code"	=> "OPG",
			],
			"442145094" => [
				"SenderName" =>  "Outgivery",
				"SenderID" => "442145094",
				"Code"	=> "OUT",
			],
			"OXY" => [
				"SenderName" =>  "Oxyd Music",
				"SenderID" => "OXY",
				"Code"	=> "Srl",
			],
			"594085322" => [
				"SenderName" =>  "Waves Of Pacifica Music",
				"SenderID" => "594085322",
				"Code"	=> "PAC",
			],
			"1130202439" => [
				"SenderName" =>  "Palm Bay Music Publishing",
				"SenderID" => "1130202439",
				"Code"	=> "PAL",
			],
			"1067969405" => [
				"SenderName" =>  "Panik Publishing Private Company",
				"SenderID" => "1067969405",
				"Code"	=> "PAM",
			],
			"815260165" => [
				"SenderName" =>  "Panenka Music",
				"SenderID" => "815260165",
				"Code"	=> "PAN",
			],
			"668552898" => [
				"SenderName" =>  "Papi Capi Holland Publishing",
				"SenderID" => "668552898",
				"Code"	=> "PAP",
			],
			"461629743" => [
				"SenderName" =>  "Parigo",
				"SenderID" => "461629743",
				"Code"	=> "PAR",
			],
			"153292579" => [
				"SenderName" =>  "Passport Songs Music",
				"SenderID" => "153292579",
				"Code"	=> "PAS",
			],
			"1033144020" => [
				"SenderName" =>  "Paradise Entertainment & Distribution Gmbh",
				"SenderID" => "1033144020",
				"Code"	=> "PAX",
			],
			"722712075" => [
				"SenderName" =>  "Premiumbeat Uk",
				"SenderID" => "722712075",
				"Code"	=> "PBM",
			],
			"70478081" => [
				"SenderName" =>  "Burning Publishers Co Ltd",
				"SenderID" => "70478081",
				"Code"	=> "PBP",
			],
			"1218057473" => [
				"SenderName" =>  "163 Productions Bv",
				"SenderID" => "1218057473",
				"Code"	=> "PBV",
			],
			"1187920328" => [
				"SenderName" =>  "Paperchase Publishing B.V.",
				"SenderID" => "1187920328",
				"Code"	=> "PCH",
			],
			"583304159" => [
				"SenderName" =>  "Pony Canyon Music Publishing Inc",
				"SenderID" => "583304159",
				"Code"	=> "PCM",
			],
			"489481201" => [
				"SenderName" =>  "Proyectos De Autor S L",
				"SenderID" => "489481201",
				"Code"	=> "PDA",
			],
			"1146066275" => [
				"SenderName" =>  "Precise Digital Limited",
				"SenderID" => "1146066275",
				"Code"	=> "PDL",
			],
			"273537257" => [
				"SenderName" =>  "Pen Music Group Inc",
				"SenderID" => "273537257",
				"Code"	=> "PEN",
			],
			"51478971" => [
				"SenderName" =>  "Perfect Songs Ltd",
				"SenderID" => "51478971",
				"Code"	=> "PER",
			],
			"521555964" => [
				"SenderName" =>  "Pigfactory Continental Ltd",
				"SenderID" => "521555964",
				"Code"	=> "PFC",
			],
			"224572775" => [
				"SenderName" =>  "Pennies From Heaven Bv",
				"SenderID" => "224572775",
				"Code"	=> "PFH",
			],
			"71257292" => [
				"SenderName" =>  "Pink Floyd Music Publishers LTD",
				"SenderID" => "71257292",
				"Code"	=> "PFM",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"1162583163" => [
				"SenderName" =>  "Songs Of Platinum Grammar",
				"SenderID" => "1162583163",
				"Code"	=> "PGL",
			],
			"772268517" => [
				"SenderName" =>  "Paulina Golba Music",
				"SenderID" => "772268517",
				"Code"	=> "PGM",
			],
			"468275909" => [
				"SenderName" =>  "Playground Music Publishing AB",
				"SenderID" => "468275909",
				"Code"	=> "PGP",
			],
			"537976106" => [
				"SenderName" =>  "Phoenix Music International Limited",
				"SenderID" => "537976106",
				"Code"	=> "PHM",
			],
			"487180231" => [
				"SenderName" =>  "MONKEYFACTORY",
				"SenderID" => "487180231",
				"Code"	=> "PIG",
			],
			"521555964" => [
				"SenderName" =>  "PIGFACTORY CONTINENTAL LTD",
				"SenderID" => "521555964",
				"Code"	=> "PIG",
			],
			"488291213" => [
				"SenderName" =>  "PIGFACTORY USA LLC",
				"SenderID" => "488291213",
				"Code"	=> "PIG",
			],
			"512575663" => [
				"SenderName" =>  "PIGS RIOT PUBLISHING",
				"SenderID" => "512575663",
				"Code"	=> "PIG",
			],
			"855478298" => [
				"SenderName" =>  "Princess Lola One Music",
				"SenderID" => "855478298",
				"Code"	=> "PL",
			],
			"494579101" => [
				"SenderName" =>  "Platinum Music Ltd",
				"SenderID" => "494579101",
				"Code"	=> "PLA",
			],
			"452163183" => [
				"SenderName" =>  "Pelikan Muzik Yay Org Danis Dis Tic",
				"SenderID" => "452163183",
				"Code"	=> "PLK",
			],
			"529936019" => [
				"SenderName" =>  "Pelikan Muzik-Mmg Turk Yayimcilik",
				"SenderID" => "529936019",
				"Code"	=> "PLK",
			],
			"682026648" => [
				"SenderName" =>  "Picture Lock Music Library Limited",
				"SenderID" => "682026648",
				"Code"	=> "PLM",
			],
			"646034458" => [
				"SenderName" =>  "Plusquam Publishing Edition",
				"SenderID" => "646034458",
				"Code"	=> "PLQ",
			],
			"23857775" => [
				"SenderName" =>  "Pentagon Lipservices",
				"SenderID" => "23857775",
				"Code"	=> "PLS",
			],
			"1082219182" => [
				"SenderName" =>  "Plus Un Music Publishing",
				"SenderID" => "1082219182",
				"Code"	=> "PLU",
			],
			"120428517" => [
				"SenderName" =>  "Peermusic France",
				"SenderID" => "120428517",
				"Code"	=> "PMF",
			],
			"618888003" => [
				"SenderName" =>  "Push Music Jamaica Publishing Limited",
				"SenderID" => "618888003",
				"Code"	=> "PMJ",
			],
			"774834401" => [
				"SenderName" =>  "Pommelo Distribuicoes E Editoracoes Ltda-Me",
				"SenderID" => "774834401",
				"Code"	=> "PML",
			],
			"857756775" => [
				"SenderName" =>  "Prfkt Music Publishing Ab",
				"SenderID" => "857756775",
				"Code"	=> "PMP",
			],
			"806932235" => [
				"SenderName" =>  "Partitur Musikverlag Ohg",
				"SenderID" => "806932235",
				"Code"	=> "PMV",
			],
			"678382889" => [
				"SenderName" =>  "Popvirus Publishing Group Ug (Haftungsbeschraenkt) & Co. Kg",
				"SenderID" => "678382889",
				"Code"	=> "POP",
			],
			"388504037" => [
				"SenderName" =>  "Portamento Music",
				"SenderID" => "388504037",
				"Code"	=> "POR",
			],
			"346955132" => [
				"SenderName" =>  "Position Music Publishing",
				"SenderID" => "346955132",
				"Code"	=> "POS",
			],
			"739228421" => [
				"SenderName" =>  "These Are Songs Of Pulse",
				"SenderID" => "739228421",
				"Code"	=> "PPA",
			],
			"1157199432" => [
				"SenderName" =>  "Pearlbay Publishing And Records (Pvt) Ltd",
				"SenderID" => "1157199432",
				"Code"	=> "PPR",
			],
			"14892187" => [
				"SenderName" =>  "Peer Edizioni Musicali S R L",
				"SenderID" => "14892187",
				"Code"	=> "PR",
			],
			"133201531" => [
				"SenderName" =>  "Peerinternational",
				"SenderID" => "133201531",
				"Code"	=> "PR",
			],
			"273956526" => [
				"SenderName" =>  "Peermusic (Germany) Gmbh",
				"SenderID" => "273956526",
				"Code"	=> "PR",
			],
			"162536085" => [
				"SenderName" =>  "PEERMUSIC (UK) LTD.",
				"SenderID" => "162536085",
				"Code"	=> "PR",
			],
			"1141554388" => [
				"SenderName" =>  "Be Primal Music",
				"SenderID" => "1141554388",
				"Code"	=> "PRI",
			],
			"512334398" => [
				"SenderName" =>  "Preludio S R L",
				"SenderID" => "512334398",
				"Code"	=> "PRL",
			],
			"162326785" => [
				"SenderName" =>  "Paul Rodriguez Music Ltd",
				"SenderID" => "162326785",
				"Code"	=> "PRM",
			],
			"810431390" => [
				"SenderName" =>  "Nikolaos Oikonomou Protasis Music Publishing",
				"SenderID" => "810431390",
				"Code"	=> "PRO",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"440253495" => [
				"SenderName" =>  "Parsiparla",
				"SenderID" => "440253495",
				"Code"	=> "PSI",
			],
			"471871534" => [
				"SenderName" =>  "Proof Songs Ltd",
				"SenderID" => "471871534",
				"Code"	=> "PSL",
			],
			"886657566" => [
				"SenderName" =>  "Sille Publishing Canada",
				"SenderID" => "886657566",
				"Code"	=> "PSM",
			],
			"400443416" => [
				"SenderName" =>  "Pop Song Publishing",
				"SenderID" => "400443416",
				"Code"	=> "PSP",
			],
			"145586061" => [
				"SenderName" =>  "Prime Time Productions LTD",
				"SenderID" => "145586061",
				"Code"	=> "PT",
			],
			"349775116" => [
				"SenderName" =>  "Premier Ascap Tracks",
				"SenderID" => "349775116",
				"Code"	=> "PTR",
			],
			"349416838" => [
				"SenderName" =>  "Pump audio publishing",
				"SenderID" => "349416838",
				"Code"	=> "PU",
			],
			"1022304137" => [
				"SenderName" =>  "Singles Publishing",
				"SenderID" => "1022304137",
				"Code"	=> "PUB",
			],
			"1215773754" => [
				"SenderName" =>  "Singles Publishing Benelux",
				"SenderID" => "1215773754",
				"Code"	=> "PUB",
			],
			"172228483" => [
				"SenderName" =>  "Media Pulpo",
				"SenderID" => "172228483",
				"Code"	=> "PUL",
			],
			"745232158" => [
				"SenderName" =>  "Pop-Up Music Publishing Limited",
				"SenderID" => "745232158",
				"Code"	=> "PUM",
			],
			"775173025" => [
				"SenderName" =>  "Q Artist Management Bv",
				"SenderID" => "775173025",
				"Code"	=> "QAM",
			],
			"705560655" => [
				"SenderName" =>  "Queen Bee Music Publishing",
				"SenderID" => "705560655",
				"Code"	=> "QBM",
			],
			"1060414504" => [
				"SenderName" =>  "440 Hz",
				"SenderID" => "1060414504",
				"Code"	=> "QHT",
			],
			"QUA" => [
				"SenderName" =>  "Quardin",
				"SenderID" => "QUA",
				"Code"	=> "Music",
			],
			"395828111" => [
				"SenderName" =>  "9057-0581 Quebec Inc.",
				"SenderID" => "395828111",
				"Code"	=> "QUE",
			],
			"1017474672" => [
				"SenderName" =>  "Raac Music",
				"SenderID" => "1017474672",
				"Code"	=> "RAC",
			],
			"25217120" => [
				"SenderName" =>  "Radio-Tele-Music-Belgie-Nederland",
				"SenderID" => "25217120",
				"Code"	=> "RAD",
			],
			"799825459" => [
				"SenderName" =>  "Raleigh Music Publishing Llc",
				"SenderID" => "799825459",
				"Code"	=> "RAL",
			],
			"1014625400" => [
				"SenderName" =>  "Rights Asset Management Ltd",
				"SenderID" => "1014625400",
				"Code"	=> "RAM",
			],
			"238650263" => [
				"SenderName" =>  "Razor And Tie Music Publishing",
				"SenderID" => "238650263",
				"Code"	=> "RAT",
			],
			"382134473" => [
				"SenderName" =>  "Roc-A-Ville Productions",
				"SenderID" => "382134473",
				"Code"	=> "RAV",
			],
			"842163452" => [
				"SenderName" =>  "Rising Bird Music",
				"SenderID" => "842163452",
				"Code"	=> "RBI",
			],
			"Bull" => [
				"SenderName" =>  "Songs Of",
				"SenderID" => "Bull",
				"Code"	=> "Red",
			],
			"641486540" => [
				"SenderName" =>  "2011 Ribbon Music",
				"SenderID" => "641486540",
				"Code"	=> "RBN",
			],
			"645106073" => [
				"SenderName" =>  "21st Century Ribbon Music",
				"SenderID" => "645106073",
				"Code"	=> "RBN",
			],
			"648811521" => [
				"SenderName" =>  "Two Thousand And Eleven Ribbon Music",
				"SenderID" => "648811521",
				"Code"	=> "RBN",
			],
			"791648598" => [
				"SenderName" =>  "Prod Music Of Rb",
				"SenderID" => "791648598",
				"Code"	=> "RBP",
			],
			"763730529" => [
				"SenderName" =>  "Rightbox S R O",
				"SenderID" => "763730529",
				"Code"	=> "RBX",
			],
			"547269717" => [
				"SenderName" =>  "Rebel Music Publishing",
				"SenderID" => "547269717",
				"Code"	=> "REB",
			],
			"677542604" => [
				"SenderName" =>  "Red Brick Music Publishing",
				"SenderID" => "677542604",
				"Code"	=> "RED",
			],
			"47807071" => [
				"SenderName" =>  "Reformation Publishing Co Ltd",
				"SenderID" => "47807071",
				"Code"	=> "REF",
			],
			"530479164" => [
				"SenderName" =>  "Regain D'Avance Edition",
				"SenderID" => "530479164",
				"Code"	=> "REG",
			],
			"269721142" => [
				"SenderName" =>  "Reliable Source Music Limited",
				"SenderID" => "269721142",
				"Code"	=> "REL",
			],
			"720299843" => [
				"SenderName" =>  "Remarqabl Limited",
				"SenderID" => "720299843",
				"Code"	=> "REM",
			],
			"819146430" => [
				"SenderName" =>  "Red Smoke B.V.",
				"SenderID" => "819146430",
				"Code"	=> "RES",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"391592336" => [
				"SenderName" =>  "Rain Frog Srl",
				"SenderID" => "391592336",
				"Code"	=> "RFP",
			],
			"418408169" => [
				"SenderName" =>  "Reach Global (Uk) Limited",
				"SenderID" => "418408169",
				"Code"	=> "RG",
			],
			"828420636" => [
				"SenderName" =>  "Regalness",
				"SenderID" => "828420636",
				"Code"	=> "RGL",
			],
			"886317006" => [
				"SenderName" =>  "Rocking Gorillas Music Limitada",
				"SenderID" => "886317006",
				"Code"	=> "RGM",
			],
			"793391305" => [
				"SenderName" =>  "Round Hill Music Lp",
				"SenderID" => "793391305",
				"Code"	=> "RH",
			],
			"645971216" => [
				"SenderName" =>  "Round Hill Works",
				"SenderID" => "645971216",
				"Code"	=> "RHM",
			],
			"1071161890" => [
				"SenderName" =>  "Round Hill Hits Uk",
				"SenderID" => "1071161890",
				"Code"	=> "RHU",
			],
			"1071161694" => [
				"SenderName" =>  "Round Hill Music Uk",
				"SenderID" => "1071161694",
				"Code"	=> "RHU",
			],
			"1071161792" => [
				"SenderName" =>  "Round Hill Tunes Uk",
				"SenderID" => "1071161792",
				"Code"	=> "RHU",
			],
			"498059502" => [
				"SenderName" =>  "Rhythmic Skeleton Music",
				"SenderID" => "498059502",
				"Code"	=> "RHY",
			],
			"1186269914" => [
				"SenderName" =>  "Murmure",
				"SenderID" => "1186269914",
				"Code"	=> "RHZ",
			],
			"1186270055" => [
				"SenderName" =>  "Rhizomes",
				"SenderID" => "1186270055",
				"Code"	=> "RHZ",
			],
			"377674409" => [
				"SenderName" =>  "Rights Ahead",
				"SenderID" => "377674409",
				"Code"	=> "RIA",
			],
			"822238262" => [
				"SenderName" =>  "Rightsbridge Ltd",
				"SenderID" => "822238262",
				"Code"	=> "RIG",
			],
			"451367657" => [
				"SenderName" =>  "Red Igloo Music",
				"SenderID" => "451367657",
				"Code"	=> "RIM",
			],
			"1123598264" => [
				"SenderName" =>  "Rich In Glory Music Publishing",
				"SenderID" => "1123598264",
				"Code"	=> "RIN",
			],
			"476532238" => [
				"SenderName" =>  "Ram Island Songs",
				"SenderID" => "476532238",
				"Code"	=> "RIS",
			],
			"1024491390" => [
				"SenderName" =>  "Rocket Music Publishing Srl",
				"SenderID" => "1024491390",
				"Code"	=> "RKM",
			],
			"162297367" => [
				"SenderName" =>  "REVERB MUSIC",
				"SenderID" => "162297367",
				"Code"	=> "RM",
			],
			"46246682" => [
				"SenderName" =>  "Roof-Music Schallplatten Und Verlagsgesellsch",
				"SenderID" => "46246682",
				"Code"	=> "RMB",
			],
			"1016297965" => [
				"SenderName" =>  "Regard Music Beta",
				"SenderID" => "1016297965",
				"Code"	=> "RMG",
			],
			"162297367" => [
				"SenderName" =>  "Reverb Music Ltd",
				"SenderID" => "162297367",
				"Code"	=> "RML",
			],
			"585140447" => [
				"SenderName" =>  "Reservoir Media Management Inc",
				"SenderID" => "585140447",
				"Code"	=> "RMM",
			],
			"547043753" => [
				"SenderName" =>  "Reservoir Media Music",
				"SenderID" => "547043753",
				"Code"	=> "RMM",
			],
			"631558646" => [
				"SenderName" =>  "Reach Music Publishing Inc.",
				"SenderID" => "631558646",
				"Code"	=> "RMP",
			],
			"48364957" => [
				"SenderName" =>  "Rms Triad Productions",
				"SenderID" => "48364957",
				"Code"	=> "RMS",
			],
			"1161708862" => [
				"SenderName" =>  "Regard Music Sweden",
				"SenderID" => "1161708862",
				"Code"	=> "RMU",
			],
			"201708118" => [
				"SenderName" =>  "Care Bears Music",
				"SenderID" => "201708118",
				"Code"	=> "RMW",
			],
			"557257230" => [
				"SenderName" =>  "Georgia Tunes",
				"SenderID" => "557257230",
				"Code"	=> "RMW",
			],
			"557026549" => [
				"SenderName" =>  "Reel Muzik Werks Scandinavia",
				"SenderID" => "557026549",
				"Code"	=> "RMW",
			],
			"559359109" => [
				"SenderName" =>  "Reel Muzik Werks Uk",
				"SenderID" => "559359109",
				"Code"	=> "RMW",
			],
			"574615824" => [
				"SenderName" =>  "Rmw Songs",
				"SenderID" => "574615824",
				"Code"	=> "RMW",
			],
			"540064784" => [
				"SenderName" =>  "Spencer Jack Music",
				"SenderID" => "540064784",
				"Code"	=> "RMW",
			],
			"730576446" => [
				"SenderName" =>  "Routenote Limited",
				"SenderID" => "730576446",
				"Code"	=> "RNL",
			],
			"1208147087" => [
				"SenderName" =>  "Rogue Nation Publishing Pty Ltd",
				"SenderID" => "1208147087",
				"Code"	=> "RNP",
			],
			"801779924" => [
				"SenderName" =>  "Roq N Rolla Music",
				"SenderID" => "801779924",
				"Code"	=> "RNR",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"68384445" => [
				"SenderName" =>  "Roba Music Verlag Gmbh",
				"SenderID" => "68384445",
				"Code"	=> "RO",
			],
			"572132960" => [
				"SenderName" =>  "Rossio Music Publishing Lda",
				"SenderID" => "572132960",
				"Code"	=> "ROS",
			],
			"845220258" => [
				"SenderName" =>  "Artifice Inc",
				"SenderID" => "845220258",
				"Code"	=> "ROZ",
			],
			"1010923219" => [
				"SenderName" =>  "Artifice Inc Ii",
				"SenderID" => "1010923219",
				"Code"	=> "ROZ",
			],
			"1157514361" => [
				"SenderName" =>  "Republic Network Colombia Sas",
				"SenderID" => "1157514361",
				"Code"	=> "RPB",
			],
			"1032095991" => [
				"SenderName" =>  "Republic Network Publishing Global",
				"SenderID" => "1032095991",
				"Code"	=> "RPB",
			],
			"847742403" => [
				"SenderName" =>  "Repost Publishing Llc",
				"SenderID" => "847742403",
				"Code"	=> "RPN",
			],
			"847750700" => [
				"SenderName" =>  "Rident Royalties Inc.",
				"SenderID" => "847750700",
				"Code"	=> "RRI",
			],
			"626544639" => [
				"SenderName" =>  "Rootsdown Rights Management",
				"SenderID" => "626544639",
				"Code"	=> "RRM",
			],
			"781390425" => [
				"SenderName" =>  "La Roche And Roll Publishing",
				"SenderID" => "781390425",
				"Code"	=> "RRP",
			],
			"885551987" => [
				"SenderName" =>  "Royalty Solutions Two Music",
				"SenderID" => "885551987",
				"Code"	=> "RSC",
			],
			"223389668" => [
				"SenderName" =>  "Rising Publishers Co Ltd",
				"SenderID" => "223389668",
				"Code"	=> "RSG",
			],
			"469343818" => [
				"SenderName" =>  "Schedler Rudi Musikverlag Gmbh",
				"SenderID" => "469343818",
				"Code"	=> "RSM",
			],
			"491871912" => [
				"SenderName" =>  "SONGS OF RAZOR AND TIE",
				"SenderID" => "491871912",
				"Code"	=> "RT",
			],
			"401593682" => [
				"SenderName" =>  "Reverb 2 Music LTD",
				"SenderID" => "401593682",
				"Code"	=> "RTM",
			],
			"270431494" => [
				"SenderName" =>  "Rubinstein Media Bv",
				"SenderID" => "270431494",
				"Code"	=> "RUB",
			],
			"740626356" => [
				"SenderName" =>  "Ruhrfolk Musikverlag Neil Grant & Anja Feuerstein Gbr",
				"SenderID" => "740626356",
				"Code"	=> "RUF",
			],
			"144118599" => [
				"SenderName" =>  "Rundel Musikverlag Gmbh",
				"SenderID" => "144118599",
				"Code"	=> "RUN",
			],
			"387972592" => [
				"SenderName" =>  "Reverbnation Music",
				"SenderID" => "387972592",
				"Code"	=> "RVB",
			],
			"388088116" => [
				"SenderName" =>  "Reverbnation Tunes",
				"SenderID" => "388088116",
				"Code"	=> "RVB",
			],
			"388013747" => [
				"SenderName" =>  "Songs of Reverbnation",
				"SenderID" => "388013747",
				"Code"	=> "RVB",
			],
			"546351550" => [
				"SenderName" =>  "S2k Music Limited",
				"SenderID" => "546351550",
				"Code"	=> "S2K",
			],
			"574052259" => [
				"SenderName" =>  "Sm Publishing (Italy) Srl",
				"SenderID" => "574052259",
				"Code"	=> "SA",
			],
			"1079147832" => [
				"SenderName" =>  "Sony Music Publishing (Us) Llc",
				"SenderID" => "1079147832",
				"Code"	=> "SA",
			],
			"269021863" => [
				"SenderName" =>  "Sony/ATV Music Publishing LLC",
				"SenderID" => "269021863",
				"Code"	=> "SA",
			],
			"779859057" => [
				"SenderName" =>  "Same Player",
				"SenderID" => "779859057",
				"Code"	=> "SAM",
			],
			"1134046890" => [
				"SenderName" =>  "Safe As Publishing Ltd",
				"SenderID" => "1134046890",
				"Code"	=> "SAP",
			],
			"140474988" => [
				"SenderName" =>  "Sugarmusic Netherlands Bv",
				"SenderID" => "140474988",
				"Code"	=> "SAR",
			],
			"738397890" => [
				"SenderName" =>  "Schwartz And Sons",
				"SenderID" => "738397890",
				"Code"	=> "SAS",
			],
			"551943933" => [
				"SenderName" =>  "Sirens Music Publishing Andrea Vitz",
				"SenderID" => "551943933",
				"Code"	=> "SAV",
			],
			"467521050" => [
				"SenderName" =>  "Shapiro Bernstein & Co Limited",
				"SenderID" => "467521050",
				"Code"	=> "SBI",
			],
			"495559103" => [
				"SenderName" =>  "Shapiro Bernstein And Co Inc",
				"SenderID" => "495559103",
				"Code"	=> "SBI",
			],
			"608871623" => [
				"SenderName" =>  "Shapiro Bernstein Holland",
				"SenderID" => "608871623",
				"Code"	=> "SBI",
			],
			"513170200" => [
				"SenderName" =>  "Shapiro Bernstein Scandinavia",
				"SenderID" => "513170200",
				"Code"	=> "SBI",
			],
			"515295456" => [
				"SenderName" =>  "Shapiro Bernstein Spain",
				"SenderID" => "515295456",
				"Code"	=> "SBI",
			],
			"9516199" => [
				"SenderName" =>  "Scorpio Music",
				"SenderID" => "9516199",
				"Code"	=> "SC1",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"586469000" => [
				"SenderName" =>  "Songs Of Colton Entertainment",
				"SenderID" => "586469000",
				"Code"	=> "SCE",
			],
			"1013594585" => [
				"SenderName" =>  "Schimmer Music Publishing",
				"SenderID" => "1013594585",
				"Code"	=> "SCH",
			],
			"439636231" => [
				"SenderName" =>  "Super Cassettes Industries Ltd",
				"SenderID" => "439636231",
				"Code"	=> "SCI",
			],
			"850537339" => [
				"SenderName" =>  "SCM Verlagsgruppe GmbH",
				"SenderID" => "850537339",
				"Code"	=> "SCM",
			],
			"666413925" => [
				"SenderName" =>  "Secretly Canadian Publishing",
				"SenderID" => "666413925",
				"Code"	=> "SCP",
			],
			"835129929" => [
				"SenderName" =>  "Strictly Confidential Rights",
				"SenderID" => "835129929",
				"Code"	=> "SCR",
			],
			"138375361" => [
				"SenderName" =>  "Scandinavian Songs Ab",
				"SenderID" => "138375361",
				"Code"	=> "SCS",
			],
			"1083635258" => [
				"SenderName" =>  "Sundae Songs Ala Mode",
				"SenderID" => "1083635258",
				"Code"	=> "SDA",
			],
			"1084663246" => [
				"SenderName" =>  "Sundae Songs Banana Split",
				"SenderID" => "1084663246",
				"Code"	=> "SDA",
			],
			"1082973925" => [
				"SenderName" =>  "Sundae Songs Canada",
				"SenderID" => "1082973925",
				"Code"	=> "SDA",
			],
			"614753647" => [
				"SenderName" =>  "Songs From Defend",
				"SenderID" => "614753647",
				"Code"	=> "SDF",
			],
			"270202118" => [
				"SenderName" =>  "Sheer Publishing (Pty) Ltd",
				"SenderID" => "270202118",
				"Code"	=> "SDP",
			],
			"584656308" => [
				"SenderName" =>  "Season Of Mist Publishing France",
				"SenderID" => "584656308",
				"Code"	=> "SEA",
			],
			"239864329" => [
				"SenderName" =>  "Seireenien Music",
				"SenderID" => "239864329",
				"Code"	=> "SEI",
			],
			"391973419" => [
				"SenderName" =>  "Seli Music Worldwide",
				"SenderID" => "391973419",
				"Code"	=> "SEM",
			],
			"509030978" => [
				"SenderName" =>  "Sentric Music Limited",
				"SenderID" => "509030978",
				"Code"	=> "SEN",
			],
			"170982846" => [
				"SenderName" =>  "SEPTIMA LEY CO LTD",
				"SenderID" => "170982846",
				"Code"	=> "SEP",
			],
			"485941510" => [
				"SenderName" =>  "Songs For Beans",
				"SenderID" => "485941510",
				"Code"	=> "SFB",
			],
			"730887032" => [
				"SenderName" =>  "Songs Music Publishing (Uk) Ltd",
				"SenderID" => "730887032",
				"Code"	=> "SFB",
			],
			"540081981" => [
				"SenderName" =>  "Songs Music Publishing Llc",
				"SenderID" => "540081981",
				"Code"	=> "SFB",
			],
			"61102924" => [
				"SenderName" =>  "Silver Fiddle",
				"SenderID" => "61102924",
				"Code"	=> "SFD",
			],
			"574193235" => [
				"SenderName" =>  "Strange Fruit Music Publishing",
				"SenderID" => "574193235",
				"Code"	=> "SFM",
			],
			"499274692" => [
				"SenderName" =>  "Studio Fontana Spol S R O",
				"SenderID" => "499274692",
				"Code"	=> "SFO",
			],
			"1031838678" => [
				"SenderName" =>  "Strange Fruits Music Publishing B.V.",
				"SenderID" => "1031838678",
				"Code"	=> "SFR",
			],
			"1059610364" => [
				"SenderName" =>  "Solomon Gouda",
				"SenderID" => "1059610364",
				"Code"	=> "SG",
			],
			"1121647392" => [
				"SenderName" =>  "Songtradr Global",
				"SenderID" => "1121647392",
				"Code"	=> "SGL",
			],
			"291934146" => [
				"SenderName" =>  "SAREGAMA PLC",
				"SenderID" => "291934146",
				"Code"	=> "SGM",
			],
			"644821933" => [
				"SenderName" =>  "Soundgram",
				"SenderID" => "644821933",
				"Code"	=> "SGR",
			],
			"67933052" => [
				"SenderName" =>  "SCHOTT MUSIC CORPORATION",
				"SenderID" => "67933052",
				"Code"	=> "SH",
			],
			"803851645" => [
				"SenderName" =>  "Here To Everywhere Entertainment Inc",
				"SenderID" => "803851645",
				"Code"	=> "SHA",
			],
			"790262533" => [
				"SenderName" =>  "Smithhouse Music Publishing",
				"SenderID" => "790262533",
				"Code"	=> "SHM",
			],
			"682837700" => [
				"SenderName" =>  "Sharandall Music",
				"SenderID" => "682837700",
				"Code"	=> "SHR",
			],
			"436491642" => [
				"SenderName" =>  "Sidomusic B Liechti Et Cie",
				"SenderID" => "436491642",
				"Code"	=> "SID",
			],
			"72592662" => [
				"SenderName" =>  "Sikorski Hans Musikverlag Gmbh-Co",
				"SenderID" => "72592662",
				"Code"	=> "SIK",
			],
			"162084880" => [
				"SenderName" =>  "Silva Screen Music (Publishers) Ltd",
				"SenderID" => "162084880",
				"Code"	=> "SIL",
			],
			"28615189" => [
				"SenderName" =>  "Sidem Editions",
				"SenderID" => "28615189",
				"Code"	=> "SIM",
			],
			"586318517" => [
				"SenderName" =>  "Sindee Levin Music Slm",
				"SenderID" => "586318517",
				"Code"	=> "SIN",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"1047195459" => [
				"SenderName" =>  "Superlala Switzerland",
				"SenderID" => "1047195459",
				"Code"	=> "SLA",
			],
			"1049342466" => [
				"SenderName" =>  "Superlala Uk",
				"SenderID" => "1049342466",
				"Code"	=> "SLA",
			],
			"772694105" => [
				"SenderName" =>  "Spookland Publishing",
				"SenderID" => "772694105",
				"Code"	=> "SLD",
			],
			"199123447" => [
				"SenderName" =>  "Schacht Music U S Inc",
				"SenderID" => "199123447",
				"Code"	=> "SLM",
			],
			"648549304" => [
				"SenderName" =>  "Sounds Like Publishing Bv",
				"SenderID" => "648549304",
				"Code"	=> "SLP",
			],
			"734687704" => [
				"SenderName" =>  "Sounds Like Publishing Limited",
				"SenderID" => "734687704",
				"Code"	=> "SLP",
			],
			"289941012" => [
				"SenderName" =>  "SANCTUARY MUSIC PUBLISHING LIMITED",
				"SenderID" => "289941012",
				"Code"	=> "SM",
			],
			"1114236111" => [
				"SenderName" =>  "Spirit Two Sma",
				"SenderID" => "1114236111",
				"Code"	=> "SMA",
			],
			"73452971" => [
				"SenderName" =>  "Samurai Music Corporation",
				"SenderID" => "73452971",
				"Code"	=> "SMC",
			],
			"174212689" => [
				"SenderName" =>  "Shogakukan Music-Digital Entertainment Co Ltd",
				"SenderID" => "174212689",
				"Code"	=> "SMD",
			],
			"85005297" => [
				"SenderName" =>  "Strengholt Artmedia S A",
				"SenderID" => "85005297",
				"Code"	=> "SMG",
			],
			"423846750" => [
				"SenderName" =>  "Strengholt Music Publishing Belgium",
				"SenderID" => "423846750",
				"Code"	=> "SMG",
			],
			"289590505" => [
				"SenderName" =>  "Strengholt Music Publishing Bv",
				"SenderID" => "289590505",
				"Code"	=> "SMG",
			],
			"617829422" => [
				"SenderName" =>  "Strengholt Music Publishing Canada",
				"SenderID" => "617829422",
				"Code"	=> "SMG",
			],
			"622056482" => [
				"SenderName" =>  "Strengholt Music Publishing Uk Ltd",
				"SenderID" => "622056482",
				"Code"	=> "SMG",
			],
			"610719963" => [
				"SenderName" =>  "Strengholt Music Publishing Usa",
				"SenderID" => "610719963",
				"Code"	=> "SMG",
			],
			"508362657" => [
				"SenderName" =>  "Strengholt Musikverlag Gmbh",
				"SenderID" => "508362657",
				"Code"	=> "SMG",
			],
			"218148968" => [
				"SenderName" =>  "Smile Publishers Inc",
				"SenderID" => "218148968",
				"Code"	=> "SMI",
			],
			"508744149" => [
				"SenderName" =>  "Slam Production Cc",
				"SenderID" => "508744149",
				"Code"	=> "SML",
			],
			"583279219" => [
				"SenderName" =>  "Sentric Music Net",
				"SenderID" => "583279219",
				"Code"	=> "SMN",
			],
			"549784886" => [
				"SenderName" =>  "Smoothnotes Publishing",
				"SenderID" => "549784886",
				"Code"	=> "SMO",
			],
			"585957483" => [
				"SenderName" =>  "Schubert Andreas Musikverlag",
				"SenderID" => "585957483",
				"Code"	=> "SMP",
			],
			"691781309" => [
				"SenderName" =>  "Schubert Music Europe GmbH",
				"SenderID" => "691781309",
				"Code"	=> "SMP",
			],
			"492408541" => [
				"SenderName" =>  "Schubert Music Publishing",
				"SenderID" => "492408541",
				"Code"	=> "SMP",
			],
			"677646884" => [
				"SenderName" =>  "Schubert Music Publishing",
				"SenderID" => "677646884",
				"Code"	=> "SMP",
			],
			"473519929" => [
				"SenderName" =>  "Schubert Music Publishing Eood",
				"SenderID" => "473519929",
				"Code"	=> "SMP",
			],
			"634780238" => [
				"SenderName" =>  "Schubert Music Publishing Gmbh",
				"SenderID" => "634780238",
				"Code"	=> "SMP",
			],
			"438038065" => [
				"SenderName" =>  "Schubert Music Publishing Kft",
				"SenderID" => "438038065",
				"Code"	=> "SMP",
			],
			"681226448" => [
				"SenderName" =>  "Schubert Music Publishing Limited",
				"SenderID" => "681226448",
				"Code"	=> "SMP",
			],
			"671417838" => [
				"SenderName" =>  "Schubert Music Publishing S L",
				"SenderID" => "671417838",
				"Code"	=> "SMP",
			],
			"468225537" => [
				"SenderName" =>  "Schubert Music Publishing S R O",
				"SenderID" => "468225537",
				"Code"	=> "SMP",
			],
			"433259466" => [
				"SenderName" =>  "Schubert Music Publishing Sp Z O O",
				"SenderID" => "433259466",
				"Code"	=> "SMP",
			],
			"792500242" => [
				"SenderName" =>  "Strengholt Music Rights",
				"SenderID" => "792500242",
				"Code"	=> "SMR",
			],
			"854828794" => [
				"SenderName" =>  "Songs Of Mojo Two LLC",
				"SenderID" => "854828794",
				"Code"	=> "SMT",
			],
			"765256712" => [
				"SenderName" =>  "Schedler Music Publishing Usa",
				"SenderID" => "765256712",
				"Code"	=> "SMU",
			],
			"543495143" => [
				"SenderName" =>  "Smv Schacht Musikverlage Gmbh & Co Kg",
				"SenderID" => "543495143",
				"Code"	=> "SMV",
			],
			"1132343896" => [
				"SenderName" =>  "Sound Credit Publishing",
				"SenderID" => "1132343896",
				"Code"	=> "SND",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"1114812496" => [
				"SenderName" =>  "Songtradr Melodies",
				"SenderID" => "1114812496",
				"Code"	=> "SNG",
			],
			"645611647" => [
				"SenderName" =>  "Seeds N Harvest",
				"SenderID" => "645611647",
				"Code"	=> "SNH",
			],
			"1064553073" => [
				"SenderName" =>  "Snelle Music Publishing",
				"SenderID" => "1064553073",
				"Code"	=> "SNL",
			],
			"36183099" => [
				"SenderName" =>  "Snug Music",
				"SenderID" => "36183099",
				"Code"	=> "SNU",
			],
			"530166878" => [
				"SenderName" =>  "Sneakerz Muzik",
				"SenderID" => "530166878",
				"Code"	=> "SNZ",
			],
			"887782166" => [
				"SenderName" =>  "Soave Publishing",
				"SenderID" => "887782166",
				"Code"	=> "SOA",
			],
			"527186247" => [
				"SenderName" =>  "Sob Audio Imaging Bv",
				"SenderID" => "527186247",
				"Code"	=> "SOB",
			],
			"647055441" => [
				"SenderName" =>  "Long Lunch Music Limited",
				"SenderID" => "647055441",
				"Code"	=> "SOH",
			],
			"657914114" => [
				"SenderName" =>  "Soho Production Music",
				"SenderID" => "657914114",
				"Code"	=> "SOH",
			],
			"179893891" => [
				"SenderName" =>  "Antonio Productions Solo Music",
				"SenderID" => "179893891",
				"Code"	=> "SOL",
			],
			"276314560" => [
				"SenderName" =>  "Sonoton Music Gmbh Co Kg",
				"SenderID" => "276314560",
				"Code"	=> "SOM",
			],
			"476532238" => [
				"SenderName" =>  "Ram Island Songs",
				"SenderID" => "476532238",
				"Code"	=> "SON",
			],
			"512231409" => [
				"SenderName" =>  "Sound Of Pop Publishing",
				"SenderID" => "512231409",
				"Code"	=> "SOP",
			],
			"364615553" => [
				"SenderName" =>  "Sonic Culture Reality Music",
				"SenderID" => "364615553",
				"Code"	=> "SOR",
			],
			"1159039743" => [
				"SenderName" =>  "Somos Music",
				"SenderID" => "1159039743",
				"Code"	=> "SOS",
			],
			"1049352854" => [
				"SenderName" =>  "Soull Music Br Producoes E Entretenimento Ltd",
				"SenderID" => "1049352854",
				"Code"	=> "SOU",
			],
			"810978916" => [
				"SenderName" =>  "Sovereign Citizens",
				"SenderID" => "810978916",
				"Code"	=> "SOV",
			],
			"816335151" => [
				"SenderName" =>  "Sovereign Nation Music",
				"SenderID" => "816335151",
				"Code"	=> "SOV",
			],
			"815372346" => [
				"SenderName" =>  "Sovereign Society",
				"SenderID" => "815372346",
				"Code"	=> "SOV",
			],
			"716120580" => [
				"SenderName" =>  "Seed Point Music Publishing Ltd",
				"SenderID" => "716120580",
				"Code"	=> "SP",
			],
			"862764601" => [
				"SenderName" =>  "Spanra Aps",
				"SenderID" => "862764601",
				"Code"	=> "SPA",
			],
			"147795822" => [
				"SenderName" =>  "Scarlett Productions Editions S",
				"SenderID" => "147795822",
				"Code"	=> "SPE",
			],
			"150060524" => [
				"SenderName" =>  "Songs Of Pen France",
				"SenderID" => "150060524",
				"Code"	=> "SPF",
			],
			"878540885" => [
				"SenderName" =>  "Spaghetti Music Publishing",
				"SenderID" => "878540885",
				"Code"	=> "SPG",
			],
			"490004879" => [
				"SenderName" =>  "Spirit Music Publishing Limited",
				"SenderID" => "490004879",
				"Code"	=> "SPI",
			],
			"186522259" => [
				"SenderName" =>  "Spirit One Music",
				"SenderID" => "186522259",
				"Code"	=> "SPI",
			],
			"175421868" => [
				"SenderName" =>  "Sony Music Publishing (Japan) Inc",
				"SenderID" => "175421868",
				"Code"	=> "SPJ",
			],
			"148961732" => [
				"SenderName" =>  "Spk Records",
				"SenderID" => "148961732",
				"Code"	=> "SPK",
			],
			"1081179659" => [
				"SenderName" =>  "Suntown Publishing Limited",
				"SenderID" => "1081179659",
				"Code"	=> "SPL",
			],
			"152594956" => [
				"SenderName" =>  "Studio Paradiso",
				"SenderID" => "152594956",
				"Code"	=> "SPO",
			],
			"653958208" => [
				"SenderName" =>  "Subterranean Pop Music",
				"SenderID" => "653958208",
				"Code"	=> "SPP",
			],
			"810903175" => [
				"SenderName" =>  "Springstoff Gmbh",
				"SenderID" => "810903175",
				"Code"	=> "SPR",
			],
			"664921718" => [
				"SenderName" =>  "Songs Of Pen Scandinavia",
				"SenderID" => "664921718",
				"Code"	=> "SPS",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"1023155510" => [
				"SenderName" =>  "Simpatico",
				"SenderID" => "1023155510",
				"Code"	=> "SPT",
			],
			"505304497" => [
				"SenderName" =>  "Songs Of Pen Uk",
				"SenderID" => "505304497",
				"Code"	=> "SPU",
			],
			"817919209" => [
				"SenderName" =>  "Secret Road Music Publishing Inc",
				"SenderID" => "817919209",
				"Code"	=> "SR",
			],
			"532637948" => [
				"SenderName" =>  "Strange Cranium Productions Inc",
				"SenderID" => "532637948",
				"Code"	=> "SRA",
			],
			"1053427287" => [
				"SenderName" =>  "Stone Rolla Media Limited",
				"SenderID" => "1053427287",
				"Code"	=> "SRM",
			],
			"820063091" => [
				"SenderName" =>  "Savile Row Publishing Bv",
				"SenderID" => "820063091",
				"Code"	=> "SRP",
			],
			"529240264" => [
				"SenderName" =>  "SMALL STONE MEDIA",
				"SenderID" => "529240264",
				"Code"	=> "SSM",
			],
			"657934302" => [
				"SenderName" =>  "Space Shower Networks Inc",
				"SenderID" => "657934302",
				"Code"	=> "SSN",
			],
			"159980616" => [
				"SenderName" =>  "Supreme Songs Ltd",
				"SenderID" => "159980616",
				"Code"	=> "SSO",
			],
			"1204854865" => [
				"SenderName" =>  "Spainhower Sound Publishing",
				"SenderID" => "1204854865",
				"Code"	=> "SSP",
			],
			"175474055" => [
				"SenderName" =>  "Senha And Sons",
				"SenderID" => "175474055",
				"Code"	=> "SSY",
			],
			"531500698" => [
				"SenderName" =>  "STATE ONE MUSIC PUBLISHING",
				"SenderID" => "531500698",
				"Code"	=> "ST",
			],
			"536305369" => [
				"SenderName" =>  "State One Musikverlag Gmbh",
				"SenderID" => "536305369",
				"Code"	=> "ST",
			],
			"361374271" => [
				"SenderName" =>  "Stageart Europe Gmbh",
				"SenderID" => "361374271",
				"Code"	=> "STA",
			],
			"814940046" => [
				"SenderName" =>  "Streamcut Media",
				"SenderID" => "814940046",
				"Code"	=> "STC",
			],
			"548199900" => [
				"SenderName" =>  "Ja Edition",
				"SenderID" => "548199900",
				"Code"	=> "STE",
			],
			"752643338" => [
				"SenderName" =>  "Steam Music Publishing Andrew Campbell",
				"SenderID" => "752643338",
				"Code"	=> "STE",
			],
			"435870345" => [
				"SenderName" =>  "Stiggy Music And Management Ab",
				"SenderID" => "435870345",
				"Code"	=> "STG",
			],
			"448729808" => [
				"SenderName" =>  "Stip",
				"SenderID" => "448729808",
				"Code"	=> "STI",
			],
			"799271579" => [
				"SenderName" =>  "Shutterstock Music Canada Ulc",
				"SenderID" => "799271579",
				"Code"	=> "STK",
			],
			"1097254144" => [
				"SenderName" =>  "SPIRIT TWO LATINO",
				"SenderID" => "1097254144",
				"Code"	=> "STL",
			],
			"1103237317" => [
				"SenderName" =>  "SPIRIT TWO LATINO DY",
				"SenderID" => "1103237317",
				"Code"	=> "STL",
			],
			"613926842" => [
				"SenderName" =>  "Songtrust Ave",
				"SenderID" => "613926842",
				"Code"	=> "STM",
			],
			"615755145" => [
				"SenderName" =>  "Songtrust Blvd",
				"SenderID" => "615755145",
				"Code"	=> "STM",
			],
			"677336018" => [
				"SenderName" =>  "Songtrust Slalom",
				"SenderID" => "677336018",
				"Code"	=> "STM",
			],
			"673337823" => [
				"SenderName" =>  "St Music Llc",
				"SenderID" => "673337823",
				"Code"	=> "STM",
			],
			"1213717680" => [
				"SenderName" =>  "St Digital Llc",
				"SenderID" => "1213717680",
				"Code"	=> "STN",
			],
			"405127890" => [
				"SenderName" =>  "Stock Music International",
				"SenderID" => "405127890",
				"Code"	=> "STO",
			],
			"765902905" => [
				"SenderName" =>  "Storytone Publishing",
				"SenderID" => "765902905",
				"Code"	=> "STP",
			],
			"286659605" => [
				"SenderName" =>  "Strictly Confidential",
				"SenderID" => "286659605",
				"Code"	=> "STR",
			],
			"287229827" => [
				"SenderName" =>  "Strictly Confidential (Germany) Gmbh",
				"SenderID" => "287229827",
				"Code"	=> "STR",
			],
			"293035666" => [
				"SenderName" =>  "STRICTLY CONFIDENTIAL (UK) LTD",
				"SenderID" => "293035666",
				"Code"	=> "STR",
			],
			"148563746" => [
				"SenderName" =>  "Strictly Confidential France",
				"SenderID" => "148563746",
				"Code"	=> "STR",
			],
			"457849895" => [
				"SenderName" =>  "Strictly Confidential Suisse",
				"SenderID" => "457849895",
				"Code"	=> "STR",
			],
			"135766360" => [
				"SenderName" =>  "S A T V Publishing Ltd",
				"SenderID" => "135766360",
				"Code"	=> "STV",
			],
			"1073764251" => [
				"SenderName" =>  "Sub Management Group Inc",
				"SenderID" => "1073764251",
				"Code"	=> "SUB",
			],
			"46033114" => [
				"SenderName" =>  "Sugar-Melodi Inc",
				"SenderID" => "46033114",
				"Code"	=> "SUG",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"578532904" => [
				"SenderName" =>  "Sugar House Publishing",
				"SenderID" => "578532904",
				"Code"	=> "SUH",
			],
			"52988936" => [
				"SenderName" =>  "Sugarmusic",
				"SenderID" => "52988936",
				"Code"	=> "SUM",
			],
			"250148005" => [
				"SenderName" =>  "SONGS UNITED PUBLISHING JOERG FUKKING MUSIKVE",
				"SenderID" => "250148005",
				"Code"	=> "SUN",
			],
			"429880520" => [
				"SenderName" =>  "Songs United Publishing Joerg Fukking Musikverlag E K",
				"SenderID" => "429880520",
				"Code"	=> "SUN",
			],
			"1377913" => [
				"SenderName" =>  "Aromando Mario Ediz Mus S R L",
				"SenderID" => "1377913",
				"Code"	=> "SUP",
			],
			"4904804" => [
				"SenderName" =>  "C A M Creazioni Artistiche M Li S R L",
				"SenderID" => "4904804",
				"Code"	=> "SUP",
			],
			"5078901" => [
				"SenderName" =>  "Canzoni Moderne Ca Mo Di Sugarpiero",
				"SenderID" => "5078901",
				"Code"	=> "SUP",
			],
			"16940686" => [
				"SenderName" =>  "Cicala La Casa Ed Mus Srl",
				"SenderID" => "16940686",
				"Code"	=> "SUP",
			],
			"38602097" => [
				"SenderName" =>  "Essex Italiana Ed Mus S R L",
				"SenderID" => "38602097",
				"Code"	=> "SUP",
			],
			"431996044" => [
				"SenderName" =>  "Fcp Edizioni Musicali Srl",
				"SenderID" => "431996044",
				"Code"	=> "SUP",
			],
			"88359232" => [
				"SenderName" =>  "Interdemos Music S R L",
				"SenderID" => "88359232",
				"Code"	=> "SUP",
			],
			"14910217" => [
				"SenderName" =>  "Ivana Edizioni Musicali Srl",
				"SenderID" => "14910217",
				"Code"	=> "SUP",
			],
			"88359820" => [
				"SenderName" =>  "Revelation Music Italy S R L",
				"SenderID" => "88359820",
				"Code"	=> "SUP",
			],
			"400052435" => [
				"SenderName" =>  "Sugarmusic Spa",
				"SenderID" => "400052435",
				"Code"	=> "SUP",
			],
			"33225029" => [
				"SenderName" =>  "World Music Edizioni S R L",
				"SenderID" => "33225029",
				"Code"	=> "SUP",
			],
			"1050221428" => [
				"SenderName" =>  "Superlala Sweden",
				"SenderID" => "1050221428",
				"Code"	=> "SUS",
			],
			"28440003" => [
				"SenderName" =>  "Seven-Seas-Music Co Ltd",
				"SenderID" => "28440003",
				"Code"	=> "SVS",
			],
			"854629997" => [
				"SenderName" =>  "Sheerwater Music",
				"SenderID" => "854629997",
				"Code"	=> "SWM",
			],
			"808500065" => [
				"SenderName" =>  "Swollen Brains",
				"SenderID" => "808500065",
				"Code"	=> "SWO",
			],
			"895164693" => [
				"SenderName" =>  "Tambr B.V.",
				"SenderID" => "895164693",
				"Code"	=> "TAM",
			],
			"5650511" => [
				"SenderName" =>  "Tauripin Tunes",
				"SenderID" => "5650511",
				"Code"	=> "TAU",
			],
			"756253722" => [
				"SenderName" =>  "Think Brazil Music Europe",
				"SenderID" => "756253722",
				"Code"	=> "TBM",
			],
			"711806859" => [
				"SenderName" =>  "The Back Office",
				"SenderID" => "711806859",
				"Code"	=> "TBO",
			],
			"626977699" => [
				"SenderName" =>  "Terrorbird Publishing Llc",
				"SenderID" => "626977699",
				"Code"	=> "TBP",
			],
			"827649796" => [
				"SenderName" =>  "The Chief Music Publishing",
				"SenderID" => "827649796",
				"Code"	=> "TCP",
			],
			"394556420" => [
				"SenderName" =>  "The Collective Studio Publishing",
				"SenderID" => "394556420",
				"Code"	=> "TCS",
			],
			"213912792" => [
				"SenderName" =>  "Teddysound S L",
				"SenderID" => "213912792",
				"Code"	=> "TED",
			],
			"466550145" => [
				"SenderName" =>  "THE ENTERTAINMENT GROUP BV",
				"SenderID" => "466550145",
				"Code"	=> "TEG",
			],
			"342234496" => [
				"SenderName" =>  "Tunedge Music",
				"SenderID" => "342234496",
				"Code"	=> "TEM",
			],
			"811299836" => [
				"SenderName" =>  "Tousensemble Publishing",
				"SenderID" => "811299836",
				"Code"	=> "TEP",
			],
			"1060635682" => [
				"SenderName" =>  "The Firm Audio Production S L",
				"SenderID" => "1060635682",
				"Code"	=> "TFA",
			],
			"599505005" => [
				"SenderName" =>  "The Funky Junkies Music Company Ltd",
				"SenderID" => "599505005",
				"Code"	=> "TFJ",
			],
			"174783241" => [
				"SenderName" =>  "Toy S Factory Music",
				"SenderID" => "174783241",
				"Code"	=> "TFM",
			],
			"1190274660" => [
				"SenderName" =>  "Music By The Grey Administration",
				"SenderID" => "1190274660",
				"Code"	=> "TGA",
			],
			"255111400" => [
				"SenderName" =>  "Tg Publishing",
				"SenderID" => "255111400",
				"Code"	=> "TGM",
			],
			"605207681" => [
				"SenderName" =>  "13 Music Limited",
				"SenderID" => "605207681",
				"Code"	=> "THI",
			],
			"49085661" => [
				"SenderName" =>  "Thrill Hill Music",
				"SenderID" => "49085661",
				"Code"	=> "THM",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"362052588" => [
				"SenderName" =>  "Thunderpub",
				"SenderID" => "362052588",
				"Code"	=> "THU",
			],
			"1134546963" => [
				"SenderName" =>  "Thivaios Music Bv",
				"SenderID" => "1134546963",
				"Code"	=> "THV",
			],
			"30635317" => [
				"SenderName" =>  "Tierolff Muziekcentrale",
				"SenderID" => "30635317",
				"Code"	=> "TIE",
			],
			"480224672" => [
				"SenderName" =>  "Bennett Coleman And Co Ltd",
				"SenderID" => "480224672",
				"Code"	=> "TIM",
			],
			"293581731" => [
				"SenderName" =>  "T J Musicservice Gmbh",
				"SenderID" => "293581731",
				"Code"	=> "TJM",
			],
			"788012326" => [
				"SenderName" =>  "Tanitrak Global Management",
				"SenderID" => "788012326",
				"Code"	=> "TKG",
			],
			"1173175560" => [
				"SenderName" =>  "Tanitrak Iberica S L",
				"SenderID" => "1173175560",
				"Code"	=> "TKG",
			],
			"523942063" => [
				"SenderName" =>  "Franklin Road Music",
				"SenderID" => "523942063",
				"Code"	=> "TKT",
			],
			"236906458" => [
				"SenderName" =>  "Tokeco Tunes",
				"SenderID" => "236906458",
				"Code"	=> "TKT",
			],
			"534569531" => [
				"SenderName" =>  "Trouble Inc Les Editions",
				"SenderID" => "534569531",
				"Code"	=> "TLE",
			],
			"179000189" => [
				"SenderName" =>  "Truelove Music",
				"SenderID" => "179000189",
				"Code"	=> "TLM",
			],
			"610948650" => [
				"SenderName" =>  "Truelove Music Scandinavia",
				"SenderID" => "610948650",
				"Code"	=> "TLM",
			],
			"1134300808" => [
				"SenderName" =>  "Audiomode International Publishing",
				"SenderID" => "1134300808",
				"Code"	=> "TLR",
			],
			"1205640395" => [
				"SenderName" =>  "Audiomode Worldwide Publishing",
				"SenderID" => "1205640395",
				"Code"	=> "TLR",
			],
			"490200587" => [
				"SenderName" =>  "Talpa Music Bv",
				"SenderID" => "490200587",
				"Code"	=> "TM",
			],
			"1219332867" => [
				"SenderName" =>  "Tm Participacoes Ltd",
				"SenderID" => "1219332867",
				"Code"	=> "TMB",
			],
			"364151280" => [
				"SenderName" =>  "Triumph Music Limited",
				"SenderID" => "364151280",
				"Code"	=> "TML",
			],
			"401577580" => [
				"SenderName" =>  "Toei Animation Music Publishing Co Ltd",
				"SenderID" => "401577580",
				"Code"	=> "TMP",
			],
			"503270300" => [
				"SenderName" =>  "The Missing Synch",
				"SenderID" => "503270300",
				"Code"	=> "TMS",
			],
			"1176501366" => [
				"SenderName" =>  "Team Nowhere Publishing",
				"SenderID" => "1176501366",
				"Code"	=> "TNP",
			],
			"629903620" => [
				"SenderName" =>  "Tobacco Music Edition",
				"SenderID" => "629903620",
				"Code"	=> "TOB",
			],
			"349784115" => [
				"SenderName" =>  "Two One Five Music",
				"SenderID" => "349784115",
				"Code"	=> "TOF",
			],
			"569968466" => [
				"SenderName" =>  "Topomic Editions",
				"SenderID" => "569968466",
				"Code"	=> "TOP",
			],
			"395360438" => [
				"SenderName" =>  "Editions De La Torpille",
				"SenderID" => "395360438",
				"Code"	=> "TOR",
			],
			"426870934" => [
				"SenderName" =>  "Toy S Factory",
				"SenderID" => "426870934",
				"Code"	=> "TOY",
			],
			"861055741" => [
				"SenderName" =>  "Tyms Project Inc",
				"SenderID" => "861055741",
				"Code"	=> "TPA",
			],
			"882866579" => [
				"SenderName" =>  "Tp Digital Ab",
				"SenderID" => "882866579",
				"Code"	=> "TPD",
			],
			"1092871243" => [
				"SenderName" =>  "Topgunmusic Corp",
				"SenderID" => "1092871243",
				"Code"	=> "TPG",
			],
			"4590782614" => [
				"SenderName" =>  "Toolroom Publishing Limited",
				"SenderID" => "4590782614",
				"Code"	=> "TPL",
			],
			"263286262" => [
				"SenderName" =>  "Tenyor Music",
				"SenderID" => "263286262",
				"Code"	=> "TRN",
			],
			"61482782" => [
				"SenderName" =>  "Tro Essex Music Ltd",
				"SenderID" => "61482782",
				"Code"	=> "TRO",
			],
			"694738979" => [
				"SenderName" =>  "The Right People",
				"SenderID" => "694738979",
				"Code"	=> "TRP",
			],
			"146761264" => [
				"SenderName" =>  "78 Tours",
				"SenderID" => "146761264",
				"Code"	=> "TRS",
			],
			"591229440" => [
				"SenderName" =>  "Face Three Music",
				"SenderID" => "591229440",
				"Code"	=> "TSM",
			],
			"556778200" => [
				"SenderName" =>  "Third Side America",
				"SenderID" => "556778200",
				"Code"	=> "TSM",
			],
			"487842108" => [
				"SenderName" =>  "Third Side Music Inc",
				"SenderID" => "487842108",
				"Code"	=> "TSM",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"556598695" => [
				"SenderName" =>  "Third Side Us Publishing",
				"SenderID" => "556598695",
				"Code"	=> "TSM",
			],
			"639938883" => [
				"SenderName" =>  "22D MUSIC US1",
				"SenderID" => "639938883",
				"Code"	=> "TTD",
			],
			"1177680718" => [
				"SenderName" =>  "235 Music Publishing Ltd",
				"SenderID" => "1177680718",
				"Code"	=> "TTF",
			],
			"1208633960" => [
				"SenderName" =>  "Tom Tukker Publishing",
				"SenderID" => "1208633960",
				"Code"	=> "TTP",
			],
			"1218037677" => [
				"SenderName" =>  "Triple Trick Records",
				"SenderID" => "1218037677",
				"Code"	=> "TTR",
			],
			"690862021" => [
				"SenderName" =>  "Maktub Music Publishing",
				"SenderID" => "690862021",
				"Code"	=> "TUB",
			],
			"642005099" => [
				"SenderName" =>  "Tunecore Digital Music",
				"SenderID" => "642005099",
				"Code"	=> "TUN",
			],
			"37612785" => [
				"SenderName" =>  "Tv Asahi Music Co Ltd",
				"SenderID" => "37612785",
				"Code"	=> "TVA",
			],
			"1209415868" => [
				"SenderName" =>  "Tweny",
				"SenderID" => "1209415868",
				"Code"	=> "TWE",
			],
			"661929516" => [
				"SenderName" =>  "Twisted Jukebox",
				"SenderID" => "661929516",
				"Code"	=> "TWJ",
			],
			"1148252465" => [
				"SenderName" =>  "Thatsxpensive Publishing Worldwide",
				"SenderID" => "1148252465",
				"Code"	=> "TXP",
			],
			"457397119" => [
				"SenderName" =>  "Ubm Records Gmbh",
				"SenderID" => "457397119",
				"Code"	=> "UBM",
			],
			"425536365" => [
				"SenderName" =>  "Ultra Empire Music",
				"SenderID" => "425536365",
				"Code"	=> "ULT",
			],
			"445815053" => [
				"SenderName" =>  "Ultra Media And Entertainment Pvt Ltd",
				"SenderID" => "445815053",
				"Code"	=> "UME",
			],
			"146348565" => [
				"SenderName" =>  "Une Musique",
				"SenderID" => "146348565",
				"Code"	=> "UMK",
			],
			"266214572" => [
				"SenderName" =>  "UNIVERSAL MUSIC PUBLISHING",
				"SenderID" => "266214572",
				"Code"	=> "UMP",
			],
			"571318946" => [
				"SenderName" =>  "International-Universal Muzik Taksim Edisyon A S",
				"SenderID" => "571318946",
				"Code"	=> "UMT",
			],
			"581490534" => [
				"SenderName" =>  "Universal Muzik Taksim Edisyon A S",
				"SenderID" => "581490534",
				"Code"	=> "UMT",
			],
			"31312147" => [
				"SenderName" =>  "Universal Music Publishing",
				"SenderID" => "31312147",
				"Code"	=> "UN",
			],
			"589330613" => [
				"SenderName" =>  "Universal Music Publishing Llc",
				"SenderID" => "589330613",
				"Code"	=> "UN",
			],
			"547691219" => [
				"SenderName" =>  "Universal Music Publishing Ricordi Srl",
				"SenderID" => "547691219",
				"Code"	=> "UN",
			],
			"452457258" => [
				"SenderName" =>  "Upton Park Publishing",
				"SenderID" => "452457258",
				"Code"	=> "UPP",
			],
			"285637331" => [
				"SenderName" =>  "UPRIGHT MUSIC APS",
				"SenderID" => "285637331",
				"Code"	=> "UPR",
			],
			"1112527600" => [
				"SenderName" =>  "Unitesync",
				"SenderID" => "1112527600",
				"Code"	=> "USC",
			],
			"1191703856" => [
				"SenderName" =>  "Unitesync Denmark",
				"SenderID" => "1191703856",
				"Code"	=> "USD",
			],
			"702487159" => [
				"SenderName" =>  "Extrapolate Music",
				"SenderID" => "702487159",
				"Code"	=> "USE",
			],
			"532002022" => [
				"SenderName" =>  "Ultra Tunes",
				"SenderID" => "532002022",
				"Code"	=> "UT",
			],
			"1219936" => [
				"SenderName" =>  "Velvet Apple Music",
				"SenderID" => "1219936",
				"Code"	=> "VAM",
			],
			"79613056" => [
				"SenderName" =>  "Van Mccoy Music Inc",
				"SenderID" => "79613056",
				"Code"	=> "VAN",
			],
			"609729422" => [
				"SenderName" =>  "Vlcm Comercio De Discos Prod Art Ltda",
				"SenderID" => "609729422",
				"Code"	=> "VCD",
			],
			"830347751" => [
				"SenderName" =>  "Velvet Cream",
				"SenderID" => "830347751",
				"Code"	=> "VEL",
			],
			"1071456276" => [
				"SenderName" =>  "Verseone Distribution And Publishing",
				"SenderID" => "1071456276",
				"Code"	=> "VER",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"709032074" => [
				"SenderName" =>  "Velocity Future Collections",
				"SenderID" => "709032074",
				"Code"	=> "VFC",
			],
			"338332860" => [
				"SenderName" =>  "Videohelper Inc",
				"SenderID" => "338332860",
				"Code"	=> "VH",
			],
			"373599317" => [
				"SenderName" =>  "Virtual Planet Production Pvt Ltd",
				"SenderID" => "373599317",
				"Code"	=> "VIP",
			],
			"85730363" => [
				"SenderName" =>  "Vander Music Inc",
				"SenderID" => "85730363",
				"Code"	=> "VM",
			],
			"581174447" => [
				"SenderName" =>  "Victor Music Arts Inc",
				"SenderID" => "581174447",
				"Code"	=> "VMA",
			],
			"1087205658" => [
				"SenderName" =>  "Veam Songs",
				"SenderID" => "1087205658",
				"Code"	=> "VMG",
			],
			"638584016" => [
				"SenderName" =>  "Velvetica Music Publishing",
				"SenderID" => "638584016",
				"Code"	=> "VMP",
			],
			"389243915" => [
				"SenderName" =>  "Vineyard Nordic Worship",
				"SenderID" => "389243915",
				"Code"	=> "VNW",
			],
			"1072760367" => [
				"SenderName" =>  "Vsmg Publishing",
				"SenderID" => "1072760367",
				"Code"	=> "VSM",
			],
			"892165411" => [
				"SenderName" =>  "Vydia Music Publishing",
				"SenderID" => "892165411",
				"Code"	=> "VYD",
			],
			"447636334" => [
				"SenderName" =>  "Wagram Publishing",
				"SenderID" => "447636334",
				"Code"	=> "WAG",
			],
			"757971682" => [
				"SenderName" =>  "Words And Music Uk",
				"SenderID" => "757971682",
				"Code"	=> "WAM",
			],
			"794339005" => [
				"SenderName" =>  "Words And Music Worldwide",
				"SenderID" => "794339005",
				"Code"	=> "WAM",
			],
			"507787326" => [
				"SenderName" =>  "Warp Music Limited",
				"SenderID" => "507787326",
				"Code"	=> "WAR",
			],
			"2002" => [
				"SenderName" =>  "W B MUSIC CORP WB 58855632 22",
				"SenderID" => "2002",
				"Code"	=> "04",
			],
			"2000" => [
				"SenderName" =>  "Warner Bros Music WB 76448253 21",
				"SenderID" => "2000",
				"Code"	=> "07",
			],
			"2010" => [
				"SenderName" =>  "Warner Chappell Music It Na S R L WB 221851397 4",
				"SenderID" => "2010",
				"Code"	=> "01",
			],
			"2013" => [
				"SenderName" =>  "Warner/Chappell Music Publishing Limited WB 285606836 19",
				"SenderID" => "2013",
				"Code"	=> "08",
			],
			"807555036" => [
				"SenderName" =>  "Warner Bros Japan Llc",
				"SenderID" => "807555036",
				"Code"	=> "WBJ",
			],
			"497889753" => [
				"SenderName" =>  "Wardlaw Banks Ltd",
				"SenderID" => "497889753",
				"Code"	=> "WBX",
			],
			"219803468" => [
				"SenderName" =>  "Walt Disney Music (Usa) Co",
				"SenderID" => "219803468",
				"Code"	=> "WD",
			],
			"645971706" => [
				"SenderName" =>  "Sounds Wonderlous",
				"SenderID" => "645971706",
				"Code"	=> "WDL",
			],
			"466499009" => [
				"SenderName" =>  "World Domination Music Limited",
				"SenderID" => "466499009",
				"Code"	=> "WDM",
			],
			"389190027" => [
				"SenderName" =>  "Welcome To The Fam. Publishing B.V.",
				"SenderID" => "389190027",
				"Code"	=> "WEL",
			],
			"1080392276" => [
				"SenderName" =>  "We Did It Global (Pvt) Ltd",
				"SenderID" => "1080392276",
				"Code"	=> "WGP",
			],
			"783118039" => [
				"SenderName" =>  "Write Here Music",
				"SenderID" => "783118039",
				"Code"	=> "WHM",
			],
			"76454163" => [
				"SenderName" =>  "Wintrup Musikverlage Walter Holzbaur",
				"SenderID" => "76454163",
				"Code"	=> "WIN",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"229993322" => [
				"SenderName" =>  "Wixen Music Publishing, Inc.",
				"SenderID" => "229993322",
				"Code"	=> "WIX",
			],
			"1016197578" => [
				"SenderName" =>  "Wkm Music Publishing",
				"SenderID" => "1016197578",
				"Code"	=> "WKM",
			],
			"144443097" => [
				"SenderName" =>  "WESTBURY MUSIC LTD",
				"SenderID" => "144443097",
				"Code"	=> "WML",
			],
			"203129517" => [
				"SenderName" =>  "Watanabe Music Publishing Co Ltd",
				"SenderID" => "203129517",
				"Code"	=> "WMP",
			],
			"646052652" => [
				"SenderName" =>  "Works Of Wonderlous",
				"SenderID" => "646052652",
				"Code"	=> "WND",
			],
			"783144823" => [
				"SenderName" =>  "Wholenewlevel Publishing",
				"SenderID" => "783144823",
				"Code"	=> "WNL",
			],
			"257339447" => [
				"SenderName" =>  "Wipe Out Music Limited",
				"SenderID" => "257339447",
				"Code"	=> "WOL",
			],
			"428434750" => [
				"SenderName" =>  "WEST ONE MUSIC LIMITED",
				"SenderID" => "428434750",
				"Code"	=> "WOM",
			],
			"1208879328" => [
				"SenderName" =>  "Well Overdue Publishing Ltd",
				"SenderID" => "1208879328",
				"Code"	=> "WOP",
			],
			"844063837" => [
				"SenderName" =>  "101 Music Pty Ltd",
				"SenderID" => "844063837",
				"Code"	=> "WOW",
			],
			"353570366" => [
				"SenderName" =>  "Windswept Pacific",
				"SenderID" => "353570366",
				"Code"	=> "WP",
			],
			"1093622166" => [
				"SenderName" =>  "White Stork Music Ltd",
				"SenderID" => "1093622166",
				"Code"	=> "WSM",
			],
			"444713168" => [
				"SenderName" =>  "White Screen Publishing GmbH",
				"SenderID" => "444713168",
				"Code"	=> "WSP",
			],
			"149150675" => [
				"SenderName" =>  "W T P L",
				"SenderID" => "149150675",
				"Code"	=> "WTP",
			],
			"624590643" => [
				"SenderName" =>  "Wixen Music Uk Ltd",
				"SenderID" => "624590643",
				"Code"	=> "WUK",
			],
			"351119395" => [
				"SenderName" =>  "Willowview Publishing",
				"SenderID" => "351119395",
				"Code"	=> "WVP",
			],
			"1116779542" => [
				"SenderName" =>  "Wavory Publishing Gmbh",
				"SenderID" => "1116779542",
				"Code"	=> "WVR",
			],
			"35541597" => [
				"SenderName" =>  "New Thunder Music Co",
				"SenderID" => "35541597",
				"Code"	=> "WWM",
			],
			"763734615" => [
				"SenderName" =>  "Yascore",
				"SenderID" => "763734615",
				"Code"	=> "YAS",
			],
			"1163952936" => [
				"SenderName" =>  "Yourvid Gmbh",
				"SenderID" => "1163952936",
				"Code"	=> "YID",
			],
			"434954342" => [
				"SenderName" =>  "Young Japan Group Inc",
				"SenderID" => "434954342",
				"Code"	=> "YJG",
			],
			"4481201291" => [
				"SenderName" =>  "Yell Music Limited",
				"SenderID" => "4481201291",
				"Code"	=> "YL",
			],
			"841989983" => [
				"SenderName" =>  "Yamaha Music Entertainment Holdings Inc",
				"SenderID" => "841989983",
				"Code"	=> "YMP",
			],
			"438779994" => [
				"SenderName" =>  "Yotanka Productions",
				"SenderID" => "438779994",
				"Code"	=> "YTK",
			],
			"1056447261" => [
				"SenderName" =>  "Zamus Educacao E Tecnologia Simples Ltd",
				"SenderID" => "1056447261",
				"Code"	=> "ZAM",
			],
			"889466949" => [
				"SenderName" =>  "Zanoise Music B.V.",
				"SenderID" => "889466949",
				"Code"	=> "ZAN",
			],
			"850131965" => [
				"SenderName" =>  "Zamora Publishing",
				"SenderID" => "850131965",
				"Code"	=> "ZAP",
			],
			"58336956" => [
				"SenderName" =>  "Zomba Music Publishing",
				"SenderID" => "58336956",
				"Code"	=> "ZB",
			],
			"687192107" => [
				"SenderName" =>  "Zec Music Ltd",
				"SenderID" => "687192107",
				"Code"	=> "ZEC",
			],
			"856517703" => [
				"SenderName" =>  "ZEE MUSIC COMPANY",
				"SenderID" => "856517703",
				"Code"	=> "ZEE",
			],
			"33587477" => [
				"SenderName" =>  "Zen-On Music Company Ltd",
				"SenderID" => "33587477",
				"Code"	=> "ZEN",
			],
			"225650288" => [
				"SenderName" =>  "Zett Records Produktion Und Verlag Gmbh",
				"SenderID" => "225650288",
				"Code"	=> "ZET",
			],
			"841473537" => [
				"SenderName" =>  "040 Publishing",
				"SenderID" => "841473537",
				"Code"	=> "ZFP",
			],
			"368455425" => [
				"SenderName" =>  "Studio Alles",
				"SenderID" => "368455425",
				"Code"	=> "ZIP",
			],
			"599510310" => [
				"SenderName" =>  "Abc Digital Distribution Limited",
				"SenderID" => "599510310",
				"Code"	=> "ABC",
			],
			"368455229" => [
				"SenderName" =>  "VANTILBORGH JORIS",
				"SenderID" => "368455229",
				"Code"	=> "ZIP",
			],
			"528533740" => [
				"SenderName" =>  "Zane Kuchera Music",
				"SenderID" => "528533740",
				"Code"	=> "ZKM",
			],
			"647283033" => [
				"SenderName" =>  "Zmp Nordic",
				"SenderID" => "647283033",
				"Code"	=> "ZMP",
			],
			"638402157" => [
				"SenderName" =>  "Zodiak Music Publishing",
				"SenderID" => "638402157",
				"Code"	=> "ZMP",
			],
			"657877285" => [
				"SenderName" =>  "Zinc East",
				"SenderID" => "657877285",
				"Code"	=> "ZNC",
			],
			"653767903" => [
				"SenderName" =>  "Zinctunes",
				"SenderID" => "653767903",
				"Code"	=> "ZNC",
			],
			"233499652" => [
				"SenderName" =>  "Zdenek Nedved Studio Fontana",
				"SenderID" => "233499652",
				"Code"	=> "ZNF",
			],
			"394635230" => [
				"SenderName" =>  "Zest Inc",
				"SenderID" => "394635230",
				"Code"	=> "ZTA",
			],
			"673827312" => [
				"SenderName" =>  "Zyx Uk Publishing Limited",
				"SenderID" => "673827312",
				"Code"	=> "ZYX",
			],
		]);
	}
}
