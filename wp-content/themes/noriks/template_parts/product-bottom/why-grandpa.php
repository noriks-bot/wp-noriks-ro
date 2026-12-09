<?php
/**
 * [RO] prevod HR datoteke (port 9. 12. 2026), besedila v jeziku trga.
 * NORIKS Grandpa - skijaska maska s hiperrealisticnim licem, 3 lica (orto-grandpa) - why sekcije po natancni strukturi originala
 * (luxarmy.store/products/ski-mask).
 *
 * STRUKTURA ORIGINALA:
   1. tekuci trak (ticker) s 3 prednostima: "3 Faces To Choose From / One Size Fits All / Real Ski Mask" - pri nas trak prednosti s 3 ikonami v vrsti (brez tekocega traku)
   2. "So detailed people do a double-take": video + besedilo (2 odstavka o HD tisku, dye-sublimacija) - pri nas video levo (/img/grandpa/noriks-grandpa-detalji.mp4, z originala; vzgan angleski napis "POV: You bought the best ski mask ever" izrezan in zamenjan s HR napisom), besedilo desno
   3. "Actually warm, not just funny": video + besedilo (flis, veter, zamagljivanje, vrat, 4-way stretch, ena velikost) - pri nas video desno (/img/grandpa/noriks-grandpa-toplina.mp4, z originala; napis "I regret buying this for my husband..." zamenjan s HR napisom), besedilo levo
   4. "Everything you'd want, plus a face": naslov + 4 kartice z ikonami v vrsti (3 lica, flis, ena velicina, 30 dni) - pri nas mreza 4 kartic z ikonami
   5. "Meet the three faces": naslov + 3 kartice v vrsti (slika lica zgoraj, ime, opis) - pri nas mreza 3 kartic s slikami z originala
   6. "Bought as a joke, kept as a mask": 3 mnenja v vrsti (fotografija kupca, naslov, besedilo, ime) - pri nas 3 kartice z istimi fotografijami, hrvaska imena
   7. "Everything you're wondering": FAQ harmonika s 4 vprasanji - pri nas harmonika s 4 vprasanji (isti odgovori)
   8. NORIKS pogoji (skupni del noriks-pogoji.php)
 * VIDEO: /img/grandpa/noriks-grandpa-detalji.mp4, /img/grandpa/noriks-grandpa-toplina.mp4
 * BARVA ORIGINALA: #3ba9e0 (ledeno modra originala - gumb in ozadje sekcij #e8f4fb na originalu); svetel ton za --bg #e8f4fb
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$gp_u = get_template_directory_uri() . '/img/grandpa/';
$gp_svg = function ( $d, $s = 26 ) {
	return '<svg viewBox="0 0 24 24" width="' . $s . '" height="' . $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
$gp_ik = array(
	'lice'    => '<circle cx="12" cy="12" r="9"/><path d="M8 14.5c1 1.4 2.4 2 4 2s3-.6 4-2"/><path d="M9 9.5h.01M15 9.5h.01"/>',
	'vel'     => '<path d="M4 12h16"/><path d="M7 9l-3 3 3 3"/><path d="M17 9l3 3-3 3"/>',
	'snijeg'  => '<path d="M12 2v20M4.9 6.5l14.2 11M19.1 6.5L4.9 17.5"/><path d="M9.5 3.5L12 6l2.5-2.5M9.5 20.5L12 18l2.5 2.5"/>',
	'plamen'  => '<path d="M12 3c1 3.5 5 5.5 5 10a5 5 0 0 1-10 0c0-2.5 1.4-4 2.5-5 .2 1.8 1 2.8 2 3.2C11 9 11 6 12 3z"/>',
	'stit'    => '<path d="M12 3l7 3v5.5c0 4.4-3 8-7 9.5-4-1.5-7-5.1-7-9.5V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
	'vjetar'  => '<path d="M3 9h11a3 3 0 1 0-3-3"/><path d="M3 14h15a3 3 0 1 1-3 3"/><path d="M3 19h6"/>',
	'kaciga'  => '<path d="M4 15a8 8 0 0 1 16 0v2H4z"/><path d="M4 17h16"/><path d="M12 7v4"/>',
	'pranje'  => '<path d="M4 6h16l-1.5 13a2 2 0 0 1-2 1.8H7.5a2 2 0 0 1-2-1.8z"/><path d="M4 10c2.7 1.3 5.3 1.3 8 0s5.3-1.3 8 0"/>',
);
$gp_lica = array(
	array( 'noriks-grandpa-djed-gordon.webp', 'Bunicul Gordon', 'Bătrânelul care se aruncă pe pârtia neagră. Omul de la teleschi nu va ști ce să creadă.' ),
	array( 'noriks-grandpa-brkati-manny.webp', 'Mustăciosul Manny', 'Mustață în toată splendoarea anilor ’70. Arată de parcă tocmai urmează să vă ofere o mașină second-hand foarte dubioasă.' ),
	array( 'noriks-grandpa-krezubi-gary.webp', 'Știrbul Gary', 'Un zâmbet știrb care îi face pe străini să râdă înainte să înțeleagă de ce. Neînvins pe telescaun.' ),
);
$gp_mnenja = array(
	array( 'noriks-grandpa-mnenje-1.webp', 'Cumpărată în glumă, păstrată pentru schi', 'L-am luat pe Știrbul Gary crezând că o să fie de râs pentru o zi. Nici vorbă – acum e cel mai călduros lucru din geanta mea și o port la fiecare coborâre. Stă neted sub cască, fără să facă cute.', 'Andrei T.', 'Știrbul Gary' ),
	array( 'noriks-grandpa-mnenje-2.webp', 'Acum e cagula mea de bază', 'L-am purtat pe Mustăciosul Manny în telegondolă și trei străini diferiți mi-au cerut o poză împreună înainte să ajungem sus. Ochelarii nu mi s-au aburit toată ziua. Recomand cu căldură.', 'Daniela P.', 'Mustăciosul Manny' ),
	array( 'noriks-grandpa-mnenje-3.webp', 'Chiar bine făcută', 'Am cumpărat trei pentru schi și toată ziua străinii ne-au cerut poze. Se potrivește perfect sub cască și sub ochelari, fără niciun pic de abureală.', 'Cristian R.', 'Bunicul Gordon' ),
);
$gp_faq = array(
	array( 'Încape cu adevărat sub cască și ochelari?', 'Da. Materialul este subțire și elastic, așa că stă neted sub orice cască de schi și sub orice ochelari, fără cute.' ),
	array( 'Chiar ține de cald sau e doar o glumă?', 'Ține foarte bine de cald. Este căptușită cu fleece și nu lasă vântul să treacă, iar în plus acoperă capul, fața și gâtul. Este în primul rând o cagulă de schi adevărată și abia apoi o glumă – mulți o poartă mult timp după ce râsul a trecut.' ),
	array( 'O pot spăla?', 'Da. Fața este imprimată prin sublimare în material, nu aplicată la suprafață, așa că nu crapă și nu se cojește. Spălați-o la mașină, pe un program rece, și rămâne clară sezoane la rând.' ),
	array( 'Mi se vor aburi ochelarii?', 'Nu. Materialul este respirabil și elimină umezeala, așa că respirația iese în afară, în loc să urce în ochelari.' ),
);
?>
<div class="wsgp">
<section class="wsgp__s wsgp__s--bg wsgp__s--traka"><div class="wsgp__v"><ul class="wsgp__traka">
	<li><span class="wsgp__ti"><?php echo $gp_svg( $gp_ik['lice'] ); ?></span><div><strong>3 fețe la alegere</strong><small>Bunicul Gordon, Mustăciosul Manny, Știrbul Gary</small></div></li>
	<li><span class="wsgp__ti"><?php echo $gp_svg( $gp_ik['vel'] ); ?></span><div><strong>O mărime pentru toți</strong><small>Elastică în 4 direcții</small></div></li>
	<li><span class="wsgp__ti"><?php echo $gp_svg( $gp_ik['snijeg'] ); ?></span><div><strong>Cagulă de schi adevărată</strong><small>Fleece, protecție la vânt, gât</small></div></li>
</ul></div></section>

<section class="wsgp__s"><div class="wsgp__v wsgp__dva"><div class="wsgp__media"><video src="<?php echo esc_url( $gp_u . 'noriks-grandpa-detalji.mp4' ); ?>" poster="<?php echo esc_url( $gp_u . 'noriks-grandpa-detalji.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="metadata" aria-label="Un schior își trage sub ochelari cagula NORIKS Grandpa cu fața Știrbul Gary"></video><span class="wsgp__bad">Față HD</span></div><div><div class="wsgp__kicker">Până la cel mai mic detaliu</div><h2 class="wsgp__h2">Atât de detaliată încât lumea <em>întoarce capul de două ori</em></h2><p class="wsgp__p">Fața nu este un autocolant ieftin, lipit cu fierul de călcat pe material. Este imprimată prin sublimare direct în țesătură, la rezoluție HD completă – cu pori, riduri, fire de păr rebele și tot restul. Imprimeul este fără cusături pe toată cagula, așa că nu există nicio linie ciudată care să strice iluzia.</p><p class="wsgp__p">Tocmai acea a doua privire este toată ideea: oamenii văd mai întâi un bătrânel pe pârtie și abia apoi își dau seama că este o mască. Iar pentru că fața face parte din materialul însuși, rezistă la fiecare spălare și la fiecare sezon.</p><ul class="wsgp__kv"><li>Pori, riduri și fire de păr la rezoluție HD completă</li><li>Imprimeu fără cusături pe toată cagula</li><li>Nu crapă și nu se cojește după spălare</li></ul><p class="wsgp__zak">A doua privire este toată ideea – iar fața rămâne clară sezoane la rând.</p></div></div></section>

<section class="wsgp__s wsgp__s--bg"><div class="wsgp__v wsgp__dva wsgp__dva--rev"><div class="wsgp__media"><video src="<?php echo esc_url( $gp_u . 'noriks-grandpa-toplina.mp4' ); ?>" poster="<?php echo esc_url( $gp_u . 'noriks-grandpa-toplina.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="metadata" aria-label="Schiori pe pârtie, cu cagule NORIKS Grandpa cu trei fețe diferite"></video><span class="wsgp__bad">Căptușeală din fleece</span></div><div><div class="wsgp__kicker">Căldura pe primul loc</div><h2 class="wsgp__h2">Cu adevărat călduroasă, <em>nu doar amuzantă</em></h2><p class="wsgp__p">Căptușeala din fleece păstrează căldura, țesătura nu lasă vântul să treacă, iar materialul elimină umezeala, așa că ochelarii nu vi se aburesc. Cagula acoperă și gâtul – niciun gol rece între cagulă și geacă atunci când urcați cu telescaunul.</p><p class="wsgp__p">Materialul subțire, elastic în 4 direcții, stă neted sub cască și sub ochelari, fără cute. Mărimea universală se potrivește cu adevărat adulților, de la S la XL.</p><ul class="wsgp__feat"><li><span class="wsgp__fi"><?php echo $gp_svg( $gp_ik['plamen'], 22 ); ?></span><div><strong>Fleece la interior</strong><p>Moale și cald pe piele.</p></div></li><li><span class="wsgp__fi"><?php echo $gp_svg( $gp_ik['vjetar'], 22 ); ?></span><div><strong>Nu trece vântul</strong><p>Respirabilă, fără aburire.</p></div></li><li><span class="wsgp__fi"><?php echo $gp_svg( $gp_ik['kaciga'], 22 ); ?></span><div><strong>Sub cască</strong><p>Subțire și elastică în 4 direcții.</p></div></li><li><span class="wsgp__fi"><?php echo $gp_svg( $gp_ik['vel'], 22 ); ?></span><div><strong>Mărime universală</strong><p>Pentru adulți, de la S la XL.</p></div></li></ul></div></div></section>

<section class="wsgp__s"><div class="wsgp__v"><div class="wsgp__kicker wsgp__c">Tot ce vă trebuie</div><h2 class="wsgp__h2 wsgp__c">Tot ce v-ați dori de la o cagulă – <em>plus o față</em></h2><p class="wsgp__p wsgp__c">O cagulă de schi adevărată pentru zilele reci de pe pârtie, cu o față datorită căreia nu vă va uita nimeni.</p><div class="wsgp__grid wsgp__g4">
	<div class="wsgp__k wsgp__k--ik"><span class="wsgp__ki"><?php echo $gp_svg( $gp_ik['lice'], 30 ); ?></span><strong>3 fețe hiperrealiste</strong><p>Bunicul Gordon, Mustăciosul Manny și Știrbul Gary.</p></div>
	<div class="wsgp__k wsgp__k--ik"><span class="wsgp__ki"><?php echo $gp_svg( $gp_ik['plamen'], 30 ); ?></span><strong>Căldură de fleece</strong><p>Nu trece vântul, respirabilă, fără aburire.</p></div>
	<div class="wsgp__k wsgp__k--ik"><span class="wsgp__ki"><?php echo $gp_svg( $gp_ik['vel'], 30 ); ?></span><strong>O mărime pentru toți</strong><p>Elastică în 4 direcții – încape sub orice cască și orice ochelari.</p></div>
	<div class="wsgp__k wsgp__k--ik"><span class="wsgp__ki"><?php echo $gp_svg( $gp_ik['stit'], 30 ); ?></span><strong>30 de zile pentru retur</strong><p>Livrare rapidă și retur simplu.</p></div>
</div></div></section>

<section class="wsgp__s wsgp__s--bg"><div class="wsgp__v"><div class="wsgp__kicker wsgp__c">Trei fețe</div><h2 class="wsgp__h2 wsgp__c">Faceți cunoștință cu <em>cele trei fețe</em></h2><p class="wsgp__p wsgp__c">Alegeți-vă favoritul – sau luați-le pe toate trei pentru toată gașca de la schi.</p><div class="wsgp__grid wsgp__g3">
	<?php foreach ( $gp_lica as $l ) : ?><div class="wsgp__k"><div class="wsgp__km"><img src="<?php echo esc_url( $gp_u . $l[0] ); ?>" alt="<?php echo esc_attr( str_replace( '{lice}', $l[1], 'Cagulă de schi NORIKS Grandpa pe pârtie – fața: {lice}' ) ); ?>" loading="eager" decoding="async"></div><div class="wsgp__kt"><h3 class="wsgp__nm"><?php echo esc_html( $l[1] ); ?></h3><p><?php echo esc_html( $l[2] ); ?></p></div></div><?php endforeach; ?>
</div></div></section>

<section class="wsgp__s"><div class="wsgp__v"><div class="wsgp__kicker wsgp__c">Clienții o adoră</div><h2 class="wsgp__h2 wsgp__c">Cumpărată în glumă, <em>păstrată ca o cagulă adevărată</em></h2><p class="wsgp__p wsgp__c">Nota 4,8 din 5 – 120.000 de clienți au încredere în NORIKS.</p><div class="wsgp__grid wsgp__g3 wsgp__kar">
	<?php foreach ( $gp_mnenja as $m ) : ?><div class="wsgp__k"><div class="wsgp__km"><img src="<?php echo esc_url( $gp_u . $m[0] ); ?>" alt="<?php echo esc_attr( str_replace( array( '{lice}', '{ime}' ), array( $m[4], $m[3] ), 'Client cu cagula NORIKS Grandpa, fața: {lice} – {ime}' ) ); ?>" loading="eager" decoding="async"></div><div class="wsgp__kt"><span class="wsgp__zv">★★★★★</span><h3 class="wsgp__nm"><?php echo esc_html( $m[1] ); ?></h3><p><?php echo esc_html( $m[2] ); ?></p><span class="wsgp__ime"><i class="wsgp__av"><?php echo esc_html( mb_substr( $m[3], 0, 1 ) ); ?></i><?php echo esc_html( $m[3] ); ?><small>· client verificat</small></span></div></div><?php endforeach; ?>
</div></div></section>

<section class="wsgp__s wsgp__s--bg"><div class="wsgp__v wsgp__dva wsgp__dva--faq"><div><div class="wsgp__kicker">Întrebări și răspunsuri</div><h2 class="wsgp__h2">Tot ce vă <em>interesează</em></h2><p class="wsgp__p">Cele mai frecvente întrebări despre cagulă – despre cască, căldură, spălare și ochelari. Dacă vă interesează și altceva, echipa noastră de suport vă răspunde cu plăcere.</p><p class="wsgp__zak">Înainte de toate, o cagulă de schi adevărată – gluma este bonus.</p></div><div class="wsgp__faq">
	<?php foreach ( $gp_faq as $i => $q ) : ?><details class="wsgp__q"<?php echo 0 === $i ? ' open' : ''; ?>><summary><?php echo esc_html( $q[0] ); ?><span class="wsgp__qp" aria-hidden="true">+</span></summary><p><?php echo esc_html( $q[1] ); ?></p></details><?php endforeach; ?>
</div></div></section>

<section class="wsgp__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS Grandpa', 'barva' => '#3ba9e0' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wsgp{color:#1c1c1c;font-family:inherit}
.wsgp__s{padding:72px 0;background:#fff}.wsgp__s--bg{background:#e8f4fb}
.wsgp__s--traka{padding:36px 0}
.wsgp__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsgp__c{text-align:center}
.wsgp__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#1b78a8;margin:0 0 10px;font-weight:800}
.wsgp__kicker::before{content:"";width:26px;height:2px;background:#3ba9e0;border-radius:2px}
.wsgp__kicker.wsgp__c{display:flex;justify-content:center}
.wsgp__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wsgp__h2 em{font-style:italic;color:#1b78a8}
.wsgp__p{font-size:16px;line-height:1.65;color:#333;margin:0 0 14px}
.wsgp__zak{font-size:16.5px;font-weight:800;line-height:1.5;margin:20px 0 0;padding-left:14px;border-left:3px solid #3ba9e0}
.wsgp__traka{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.wsgp__traka li{display:flex;align-items:center;gap:16px;background:#fff;border-radius:16px;padding:22px 24px;box-shadow:0 8px 24px rgba(20,90,130,.10);list-style:none;margin:0}
.wsgp__traka strong{display:block;font-size:16.5px;font-weight:800;margin:0 0 3px}.wsgp__traka small{display:block;font-size:14px;color:#5b6670;line-height:1.4}
.wsgp__ti{flex:0 0 52px;width:52px;height:52px;border-radius:50%;background:#3ba9e0;color:#fff;display:flex;align-items:center;justify-content:center}
.wsgp__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}
.wsgp__dva--rev>.wsgp__media{order:2}
.wsgp__dva--faq{grid-template-columns:5fr 7fr;align-items:start}
.wsgp__media{position:relative;border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(20,90,130,.18);aspect-ratio:4/5;background:#dcebf4}
.wsgp__media video,.wsgp__media img{width:100%;height:100%;object-fit:cover;display:block}
.wsgp__bad{position:absolute;left:16px;bottom:16px;background:#fff;color:#1b78a8;font-weight:800;font-size:13px;letter-spacing:.8px;text-transform:uppercase;padding:7px 13px;border-radius:30px;box-shadow:0 4px 14px rgba(0,0,0,.12)}
.wsgp__kv{list-style:none;margin:6px 0 0;padding:0}
.wsgp__kv li{position:relative;padding:0 0 0 32px;margin:0 0 12px;font-size:15.5px;line-height:1.55;color:#333;list-style:none}
.wsgp__kv li::before{content:"✓";position:absolute;left:0;top:0;width:22px;height:22px;border-radius:50%;background:#cfe7f5;color:#1b78a8;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center}
.wsgp__feat{list-style:none;margin:8px 0 0;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:14px}
.wsgp__feat li{display:flex;gap:14px;align-items:flex-start;background:#fff;border-radius:16px;padding:16px;box-shadow:0 6px 20px rgba(20,90,130,.09);list-style:none;margin:0;transition:transform .2s,box-shadow .2s}
.wsgp__feat li:hover{transform:translateY(-2px);box-shadow:0 12px 26px rgba(20,90,130,.14)}
.wsgp__feat strong{display:block;font-size:15.5px;font-weight:800;margin:0 0 3px}.wsgp__feat p{margin:0;font-size:14.5px;line-height:1.5;color:#555}
.wsgp__fi{flex:0 0 44px;width:44px;height:44px;border-radius:50%;background:#cfe7f5;color:#1b78a8;display:flex;align-items:center;justify-content:center}
.wsgp__grid{display:grid;gap:22px;margin-top:26px;align-items:stretch}
.wsgp__g3{grid-template-columns:repeat(3,1fr)}
.wsgp__g4{grid-template-columns:repeat(4,1fr)}
.wsgp__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(20,90,130,.10);transition:transform .2s,box-shadow .2s}
.wsgp__s:not(.wsgp__s--bg) .wsgp__k--ik{background:#f3f9fd}
.wsgp__k:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(20,90,130,.16)}
.wsgp__k--ik{padding:28px 24px;text-align:center;align-items:center}
.wsgp__k--ik strong{display:block;font-size:17px;font-weight:800;margin:0 0 8px}
.wsgp__k--ik p{margin:0;font-size:15px;line-height:1.55;color:#555}
.wsgp__ki{width:64px;height:64px;border-radius:50%;background:#cfe7f5;color:#1b78a8;display:flex;align-items:center;justify-content:center;margin:0 0 16px;box-shadow:inset 0 0 0 1.5px #3ba9e0}
.wsgp__km img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block}
.wsgp__kt{padding:20px 22px 24px;flex:1;display:flex;flex-direction:column}
.wsgp__nm{font-size:18px;font-weight:800;margin:0 0 8px;color:#1c1c1c}
.wsgp__kt p{margin:0 0 14px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wsgp__zv{color:#e0a33c;letter-spacing:2px;display:block;margin-bottom:8px}
.wsgp__ime{display:flex;align-items:center;flex-wrap:wrap;font-weight:800;font-size:14.5px}.wsgp__ime small{font-weight:600;color:#777;margin-left:6px;font-size:13px}
.wsgp__av{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background:#cfe7f5;color:#1b78a8;font-style:normal;font-weight:800;font-size:13px;margin-right:9px}
.wsgp__faq{display:flex;flex-direction:column;gap:12px}
.wsgp__q{background:#fff;border-radius:14px;box-shadow:0 6px 20px rgba(20,90,130,.09);padding:0 22px}
.wsgp__q summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:16px;padding:18px 0;font-size:16.5px;font-weight:800;color:#1c1c1c}
.wsgp__q summary::-webkit-details-marker{display:none}
.wsgp__qp{flex:0 0 30px;width:30px;height:30px;border-radius:50%;background:#cfe7f5;color:#1b78a8;display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:700;transition:transform .2s}
.wsgp__q[open] .wsgp__qp{transform:rotate(45deg)}
.wsgp__q p{margin:0 0 18px;font-size:15.5px;line-height:1.6;color:#444}
@media (max-width:1024px){.wsgp__g4{grid-template-columns:repeat(2,1fr)}}
@media (max-width:860px){
.wsgp__s{padding:48px 0}.wsgp__s--traka{padding:28px 0}
.wsgp__traka{grid-template-columns:1fr;gap:12px}
.wsgp__dva,.wsgp__dva--faq{grid-template-columns:1fr;gap:26px}
.wsgp__dva--rev>.wsgp__media{order:0}
.wsgp__kar{grid-template-columns:none;grid-auto-flow:column;grid-auto-columns:84%;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding-bottom:6px}
.wsgp__kar::-webkit-scrollbar{display:none}.wsgp__kar>*{scroll-snap-align:start}
.wsgp__g3:not(.wsgp__kar){grid-template-columns:1fr}
}
@media (max-width:767px){.wsgp__v{padding:0 16px}}
@media (max-width:560px){.wsgp__feat{grid-template-columns:1fr}.wsgp__h2{font-size:25px}.wsgp__g4{grid-template-columns:1fr}}
</style>
