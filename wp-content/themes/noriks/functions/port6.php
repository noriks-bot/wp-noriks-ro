<?php
/**
 * 6 izdelkov, prenesenih s HR 3. 12. 2026 (RO): Comfort (tank), UtilityPants, PureTitan, ShapeBody (gordura), Leash, KneeSleeve.
 * Tabele velikosti (zavihek + modal) in cena tave po premeru. Samo barve in velikosti, ki so v dobavi.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'noriks_port6_tip' ) ) {
	function noriks_port6_tip( $product_id = null ) {
		if ( ! function_exists( 'noriks_is_type' ) ) { return ''; }
		foreach ( array( 'tank', 'utilitypants', 'puretitan', 'gordura', 'leash', 'kneesleeve', 'grandpa', 'straw' ) as $t ) {
			if ( noriks_is_type( $t, $product_id ) ) { return $t; }
		}
		return '';
	}

	function noriks_port6_tabela( $product_id = null ) {
		$t = array(
			'tank' => array(
				'uvod' => 'Alegeți mărimea în funcție de <strong>circumferința bustului</strong> – măsurați cu centimetrul peste partea cea mai proeminentă a bustului.',
				'glava' => array( 'Mărime', 'Circumferința bustului' ),
				'vrstice' => array( array( 'S', '84 – 89 cm' ), array( 'M', '89 – 97 cm' ), array( 'L', '97 – 104 cm' ), array( 'XL', '104 – 112 cm' ), array( '2XL', '112 – 119 cm' ), array( '3XL', '119 – 127 cm' ) ),
				'opomba' => 'Între două mărimi? Pentru o croială mai lejeră luați-o pe cea mai mare, pentru o susținere mai fermă pe cea mai mică.',
			),
			'kneesleeve' => array(
				'uvod' => 'Alegeți mărimea în funcție de <strong>circumferința coapsei</strong> – măsurați-o cu centimetrul în partea cea mai lată a coapsei.',
				'glava' => array( 'Mărime', 'Circumferința coapsei' ),
				'vrstice' => array( array( 'S', '35 – 45 cm' ), array( 'M', '46 – 50 cm' ), array( 'L', '51 – 57 cm' ), array( 'XL', '58 – 63 cm' ), array( '2XL', '64 – 69 cm' ), array( '3XL', '70 – 75 cm' ) ),
				'opomba' => 'Între două mărimi? Luați-o pe cea mai mică.',
			),
			'gordura' => array(
				'uvod' => 'Body-ul este disponibil în <strong>șase mărimi</strong>, de la S la 3XL.',
				'glava' => array( 'Mărime', 'Mărime de confecție (EU)' ),
				'vrstice' => array( array( 'S', '36 – 38' ), array( 'M', '38 – 40' ), array( 'L', '40 – 42' ), array( 'XL', '42 – 44' ), array( '2XL', '44 – 46' ), array( '3XL', '46 – 48' ) ),
				'opomba' => 'Alegeți mărimea pe care o purtați de obicei.',
			),
			'puretitan' => array(
				'uvod' => 'Tigaia este disponibilă în trei diametre – alegeți în funcție de <strong>numărul de persoane pentru care gătiți</strong>.',
				'glava' => array( 'Diametru', 'Pentru cine' ),
				'vrstice' => array( array( '26 cm', '3 ouă · 1–2 porții – pentru gătit rapid, zi de zi' ), array( '28 cm', '5 ouă · 2–3 porții – cea mai frecventă alegere pentru fiecare zi' ), array( '30 cm', '8 ouă · 3–4 porții – pentru familie și mese mai mari' ) ),
				'opomba' => '',
			),
			'utilitypants' => array(
				'uvod' => '<strong>Croială: de la normală la îngustă.</strong> Dacă sunteți între două mărimi, <strong>recomandăm mărimea mai mare</strong>. Toate măsurile sunt în cm.',
				'glava' => array( 'Mărime', 'Talie', 'Șolduri', 'Înălțime', 'Lungime', 'Lungimea interioară a cracului' ),
				'vrstice' => array( array( 'S', '78–82', '94–98', '170–175', '102', '76,2' ), array( 'M', '82–86', '98–102', '175–180', '104', '77' ), array( 'L', '86–91', '102–107', '180–185', '106', '77,8' ), array( 'XL', '91–96', '107–112', '185–190', '108', '78,6' ), array( '2XL', '96–102', '112–118', '185–190', '110', '79,4' ), array( '3XL', '102–107', '119–125', '190–195', '111', '80,2' ) ),
				'opomba' => '<strong>Talie:</strong> circumferința la jumătatea distanței dintre vârful osului bazinului și baza coastelor. <strong>Șolduri:</strong> peste partea cea mai lată, la aproximativ 4 cm sub fermoar. <strong>Lungimea interioară a cracului:</strong> de la zona inghinală până la gleznă (măsura pantalonilor, nu a corpului).',
			),
		);
		$k = noriks_port6_tip( $product_id );
		return isset( $t[ $k ] ) ? $t[ $k ] : array();
	}

	/** PureTitan: cena na kos po premeru => array( redna, array( 1 kos, 2 kosa, 3 kosi ) ). Paket = vsota cen na kos izbranih premerov. */
	function noriks_puretitan_cene() {
		return array(
			'26 cm' => array( 629.99, array( 314.99, 251.99, 220.99 ) ),
			'28 cm' => array( 682.99, array( 341.99, 272.99, 241.99 ) ),
			'30 cm' => array( 734.99, array( 367.99, 293.99, 257.99 ) ),
		);
	}
}
