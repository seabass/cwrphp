<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class InstrumentCode extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([

			"ACC" => [
				"name" => "Accordion",
				"description" => "Keyboard",
			],
			"ALP" => [
				"name" => "Alp Horn",
				"description" => "National/Folk",
			],
			"ACL" => [
				"name" => "Alto Clarinet",
				"description" => "Woodwind",
			],
			"AFL" => [
				"name" => "Alto Flute",
				"description" => "Woodwind",
			],
			"AHN" => [
				"name" => "Alto Horn",
				"description" => "Brass",
			],
			"ARC" => [
				"name" => "Alto Recorder",
				"description" => "Early Music",
			],
			"ASX" => [
				"name" => "Alto Saxophone",
				"description" => "Woodwind",
			],
			"ALT" => [
				"name" => "Alto Voice",
				"description" => "Voice",
			],
			"AMP" => [
				"name" => "Amplifier",
				"description" => "Electronic",
			],
			"BAG" => [
				"name" => "Bagpipes",
				"description" => "National/Folk",
			],
			"BKA" => [
				"name" => "Balalaika",
				"description" => "National/Folk",
			],
			"BBF" => [
				"name" => "Bamboo Flute",
				"description" => "National/Folk",
			],
			"BDN" => [
				"name" => "Bandoneon",
				"description" => "Keyboard",
			],
			"BNJ" => [
				"name" => "Banjo",
				"description" => "String",
			],
			"BAR" => [
				"name" => "Baritone Horn",
				"description" => "Brass",
			],
			"BSX" => [
				"name" => "Baritone Saxophone",
				"description" => "Woodwind",
			],
			"BTN" => [
				"name" => "Baritone Voice",
				"description" => "Voice",
			],
			"BQF" => [
				"name" => "Baroque Flute",
				"description" => "Early Music",
			],
			"BBT" => [
				"name" => "Bass Baritone",
				"description" => "Voice",
			],
			"BCL" => [
				"name" => "Bass Clarinet",
				"description" => "Woodwind",
			],
			"BDR" => [
				"name" => "Bass Drum",
				"description" => "Percussion",
			],
			"BFT" => [
				"name" => "Bass Flute",
				"description" => "Woodwind",
			],
			"BGT" => [
				"name" => "Bass Guitar",
				"description" => "String",
			],
			"BOB" => [
				"name" => "Bass Oboe",
				"description" => "Woodwind",
			],
			"BRC" => [
				"name" => "Bass Recorder",
				"description" => "Early Music",
			],
			"BSP" => [
				"name" => "Bass Saxophone",
				"description" => "Woodwind",
			],
			"BRT" => [
				"name" => "Bass Trombone",
				"description" => "Brass",
			],
			"BSS" => [
				"name" => "Bass Voice",
				"description" => "Voice",
			],
			"BHN" => [
				"name" => "Basset Horn",
				"description" => "Woodwind",
			],
			"BSN" => [
				"name" => "Bassoon",
				"description" => "Woodwind",
			],
			"BEL" => [
				"name" => "Bells",
				"description" => "Percussion",
			],
			"BNG" => [
				"name" => "Bongos",
				"description" => "Percussion",
			],
			"BOY" => [
				"name" => "Boy Soprano",
				"description" => "Voice",
			],
			"BGL" => [
				"name" => "Bugle",
				"description" => "Brass",
			],
			"CAR" => [
				"name" => "Carillon",
				"description" => "Percussion",
			],
			"CST" => [
				"name" => "Castanets",
				"description" => "Percussion",
			],
			"CEL" => [
				"name" => "Celesta",
				"description" => "Keyboard",
			],
			"CHM" => [
				"name" => "Chimes",
				"description" => "Percussion",
			],
			"CIM" => [
				"name" => "Cimbalom",
				"description" => "National/Folk",
			],
			"CLR" => [
				"name" => "Clarinet",
				"description" => "Woodwind",
			],
			"CVD" => [
				"name" => "Clavichord",
				"description" => "Keyboard",
			],
			"COM" => [
				"name" => "Computer",
				"description" => "Electronic",
			],
			"CNB" => [
				"name" => "Concertina",
				"description" => "Misc.",
			],
			"CNG" => [
				"name" => "Congas",
				"description" => "Percussion",
			],
			"CBN" => [
				"name" => "Contra Bassoon",
				"description" => "Woodwind",
			],
			"CBC" => [
				"name" => "Contrabass Clarinet",
				"description" => "Woodwind",
			],
			"CCL" => [
				"name" => "Contralto Clarinet",
				"description" => "Woodwind",
			],
			"CAL" => [
				"name" => "Contralto Voice",
				"description" => "Voice",
			],
			"CNT" => [
				"name" => "Cornet",
				"description" => "Brass",
			],
			"CTN" => [
				"name" => "Countertenor Voice",
				"description" => "Voice",
			],
			"CYM" => [
				"name" => "Cymbals",
				"description" => "Percussion",
			],
			"DIJ" => [
				"name" => "Didjeridu",
				"description" => "National/Folk",
			],
			"DIZ" => [
				"name" => "Dizi/D'Tzu",
				"description" => "National/Folk",
			],
			"DJM" => [
				"name" => "Djembe",
				"description" => "National/Folk",
			],
			"BAS" => [
				"name" => "Double Bass",
				"description" => "String",
			],
			"DRM" => [
				"name" => "Drum",
				"description" => "Percussion",
			],
			"DRK" => [
				"name" => "Drum Kit/Drum Set",
				"description" => "Percussion",
			],
			"DUL" => [
				"name" => "Dulcimer",
				"description" => "National/Folk",
			],
			"EFC" => [
				"name" => "E-Flat Clarinet",
				"description" => "Woodwind",
			],
			"EBG" => [
				"name" => "Electric Bass Guitar",
				"description" => "String",
			],
			"EGT" => [
				"name" => "Electric Guitar",
				"description" => "String",
			],
			"EOG" => [
				"name" => "Electronic Organ",
				"description" => "Keyboard",
			],
			"ELL" => [
				"name" => "Electronics, Live",
				"description" => "Electronic",
			],
			"ELP" => [
				"name" => "Electronics, Pre-recorded",
				"description" => "Electronic",
			],
			"EHN" => [
				"name" => "English Horn",
				"description" => "Woodwind",
			],
			"ERH" => [
				"name" => "Erhu",
				"description" => "National/Folk",
			],
			"EUP" => [
				"name" => "Euphonium",
				"description" => "Brass",
			],
			"FLG" => [
				"name" => "Flugelhorn",
				"description" => "Brass",
			],
			"FLT" => [
				"name" => "Flute",
				"description" => "Woodwind",
			],
			"FRN" => [
				"name" => "French Horn",
				"description" => "Brass",
			],
			"GHM" => [
				"name" => "Glass Harmonica",
				"description" => "Misc.",
			],
			"GHP" => [
				"name" => "Glass Harp",
				"description" => "Misc.",
			],
			"GLS" => [
				"name" => "Glockenspiel",
				"description" => "Percussion",
			],
			"GNG" => [
				"name" => "Gong",
				"description" => "Percussion",
			],
			"GTR" => [
				"name" => "Guitar",
				"description" => "String",
			],
			"HBL" => [
				"name" => "Handbells",
				"description" => "Percussion",
			],
			"HAR" => [
				"name" => "Harmonica",
				"description" => "Misc.",
			],
			"HRM" => [
				"name" => "Harmonium",
				"description" => "Keyboard",
			],
			"HRP" => [
				"name" => "Harp",
				"description" => "String",
			],
			"HPS" => [
				"name" => "Harpsichord",
				"description" => "Early Music",
			],
			"HCK" => [
				"name" => "Heckelphone",
				"description" => "Woodwind",
			],
			"HRN" => [
				"name" => "Horn",
				"description" => "Brass",
			],
			"HUR" => [
				"name" => "Hurdy-Gurdy",
				"description" => "Early Music",
			],
			"KAZ" => [
				"name" => "Kazoo",
				"description" => "National/Folk",
			],
			"KEY" => [
				"name" => "Keyboard",
				"description" => "Keyboard",
			],
			"KLV" => [
				"name" => "Klavier",
				"description" => "Keyboard",
			],
			"KOT" => [
				"name" => "Koto",
				"description" => "National/Folk",
			],
			"LUT" => [
				"name" => "Lute",
				"description" => "Early Music",
			],
			"LYR" => [
				"name" => "Lyre",
				"description" => "Early Music",
			],
			"MAN" => [
				"name" => "Mandolin",
				"description" => "String",
			],
			"MCS" => [
				"name" => "Maracas",
				"description" => "National/Folk",
			],
			"MAR" => [
				"name" => "Marimba",
				"description" => "Percussion",
			],
			"MBR" => [
				"name" => "Mbira",
				"description" => "National/Folk",
			],
			"MEL" => [
				"name" => "Melodica",
				"description" => "Misc.",
			],
			"MEZ" => [
				"name" => "Mezzo Soprano Voice",
				"description" => "Voice",
			],
			"MID" => [
				"name" => "Midi",
				"description" => "Electronic",
			],
			"MSB" => [
				"name" => "Music Box",
				"description" => "Misc.",
			],
			"NAR" => [
				"name" => "Narrator/Speaker",
				"description" => "Voice",
			],
			"NAF" => [
				"name" => "Native American Flute",
				"description" => "National/Folk",
			],
			"NHN" => [
				"name" => "Natural Horn",
				"description" => "Early Music",
			],
			"OBO" => [
				"name" => "Oboe",
				"description" => "Woodwind",
			],
			"OBD" => [
				"name" => "Oboe d'Amore",
				"description" => "Woodwind",
			],
			"OND" => [
				"name" => "Ondes Martinot",
				"description" => "Electronic",
			],
			"ORG" => [
				"name" => "Organ",
				"description" => "Keyboard",
			],
			"PWH" => [
				"name" => "Pennywhistle",
				"description" => "National/Folk",
			],
			"PER" => [
				"name" => "Percussion",
				"description" => "Percussion",
			],
			"PIA" => [
				"name" => "Piano",
				"description" => "Keyboard",
			],
			"PIC" => [
				"name" => "Piccolo",
				"description" => "Woodwind",
			],
			"PPA" => [
				"name" => "Pipa",
				"description" => "National/Folk",
			],
			"PRP" => [
				"name" => "Prepared Piano",
				"description" => "Keyboard",
			],
			"PRO" => [
				"name" => "Processor",
				"description" => "Electronic",
			],
			"REC" => [
				"name" => "Recorder",
				"description" => "Early Music",
			],
			"RUA" => [
				"name" => "Ruan",
				"description" => "National/Folk",
			],
			"SAM" => [
				"name" => "Sampler",
				"description" => "Electronic",
			],
			"SAX" => [
				"name" => "Saxophone",
				"description" => "Woodwind",
			],
			"SEQ" => [
				"name" => "Sequencer",
				"description" => "Electronic",
			],
			"SHK" => [
				"name" => "Shakuhachi",
				"description" => "National/Folk",
			],
			"SHM" => [
				"name" => "Shamisen",
				"description" => "National/Folk",
			],
			"SHW" => [
				"name" => "Shawm",
				"description" => "Early Music",
			],
			"SHO" => [
				"name" => "Sho",
				"description" => "National/Folk",
			],
			"SIT" => [
				"name" => "Sitar",
				"description" => "National/Folk",
			],
			"SDM" => [
				"name" => "Snare drum",
				"description" => "Percussion",
			],
			"SNR" => [
				"name" => "Sopranino Recorder",
				"description" => "Early Music",
			],
			"SNS" => [
				"name" => "Sopranino Saxophone",
				"description" => "Woodwind",
			],
			"SRC" => [
				"name" => "Soprano Recorder",
				"description" => "Early Music",
			],
			"SSX" => [
				"name" => "Soprano Saxophone",
				"description" => "Woodwind",
			],
			"SOP" => [
				"name" => "Soprano Voice",
				"description" => "Voice",
			],
			"SOU" => [
				"name" => "Sousaphone",
				"description" => "Brass",
			],
			"SPO" => [
				"name" => "Spoons",
				"description" => "National/Folk",
			],
			"STD" => [
				"name" => "Steel drums",
				"description" => "Percussion",
			],
			"SYN" => [
				"name" => "Synthesizer",
				"description" => "Electronic",
			],
			"TAB" => [
				"name" => "Tabla",
				"description" => "National/Folk",
			],
			"TAM" => [
				"name" => "Tambour",
				"description" => "Percussion",
			],
			"TMN" => [
				"name" => "Tambourine",
				"description" => "Percussion",
			],
			"TTM" => [
				"name" => "Tamtam",
				"description" => "Percussion",
			],
			"TAP" => [
				"name" => "Tape",
				"description" => "Electronic",
			],
			"THN" => [
				"name" => "Tenor Horn",
				"description" => "Brass",
			],
			"TRC" => [
				"name" => "Tenor Recorder",
				"description" => "Early Music",
			],
			"TSX" => [
				"name" => "Tenor Saxophone",
				"description" => "Woodwind",
			],
			"TEN" => [
				"name" => "Tenor Voice",
				"description" => "Voice",
			],
			"THE" => [
				"name" => "Theremin",
				"description" => "Electronic",
			],
			"TIM" => [
				"name" => "Timpani",
				"description" => "Percussion",
			],
			"TYP" => [
				"name" => "Toy Piano",
				"description" => "Keyboard",
			],
			"TRI" => [
				"name" => "Triangle",
				"description" => "Percussion",
			],
			"TMB" => [
				"name" => "Trombone",
				"description" => "Brass",
			],
			"TRM" => [
				"name" => "Trumpet",
				"description" => "Brass",
			],
			"TBA" => [
				"name" => "Tuba",
				"description" => "Brass",
			],
			"UKE" => [
				"name" => "Ukulele",
				"description" => "String",
			],
			"VIB" => [
				"name" => "Vibraphone",
				"description" => "Percussion",
			],
			"VID" => [
				"name" => "Video",
				"description" => "Electronic",
			],
			"VLA" => [
				"name" => "Viola",
				"description" => "String",
			],
			"VDG" => [
				"name" => "Viola Da Gamba",
				"description" => "Early Music",
			],
			"VLN" => [
				"name" => "Violin",
				"description" => "String",
			],
			"VCL" => [
				"name" => "Violoncello",
				"description" => "String",
			],
			"VOC" => [
				"name" => "Voice",
				"description" => "Voice",
			],
			"WTB" => [
				"name" => "Wagner Tuba",
				"description" => "Brass",
			],
			"WHS" => [
				"name" => "Whistle",
				"description" => "Misc.",
			],
			"WBK" => [
				"name" => "Wood block",
				"description" => "Percussion",
			],
			"XYL" => [
				"name" => "Xylophone",
				"description" => "Percussion",
			],
			"YQN" => [
				"name" => "Yang Qin",
				"description" => "National/Folk",
			],
			"ZHG" => [
				"name" => "Zheng",
				"description" => "National/Folk",
			],
			"ZIT" => [
				"name" => "Zither",
				"description" => "National/Folk",
			],

		]);
	}
}
