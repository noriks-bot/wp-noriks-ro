<?php
/**
 * NORIKS PureTitan — tava od 100 % cistog titana bez premaza: why sekcije po strukturi originala
 * (titanoxufficiale.com/products/padella-100-titanio-puro-titanox-it).
 *
 * STRUKTURA ORIGINALA:
   1. "IN AZIONE": naslov + vodoravni karusel 5 pokoncnih videov kuhanja - pri nas enako (5 videov originala, karusel s puscicami)
   2. "Hanno ritrovato il piacere di cucinare" + ocena + karusel kartic kupcev (fotografija ali video zgoraj, citat, ime, preverjen kupec) - pri nas enako, 6 kartic (videi in fotografije originala; znamka na etiketi in vrecki zamenjana z NORIKS, fotografije z vidno tujo znamko izpuscene); tuja ocena/stevilo mnenj zamenjana z nasim (4,8 / 1.081)
   3. trak logotipov medijev (ticker) - IZPUSCENO: tuje znamke medijev
   4. "7 MOTIVI": naslov + 7 ostevilcenih vrstic slika/video ob besedilu - pri nas 7 vrstic cik-cak z mediji originala (4 videi, 3 slike); "dozivljenjsko jamstvo" zamenjano z izdrzljivostjo, zdravstvene trditve izpuscene
   5. gumb CTA - IZPUSCENO (brez CTA blokov)
   6. "IL PROBLEMA": naslov + 3 kartice s sliko v vrsti (lijepljenje, premaz v hrani, nova tava vsake 2 godine) - pri nas enako, 3 kartice z ikonami in slikami originala
   7. slideshow brez vsebine - IZPUSCENO
   8. "RECENSIONI DEI CLIENTI": karusel tekstnih mnenj z zvezdicami, naslovom in imenom - pri nas mreza 6 kartic mnenj (3 v vrsti) + nasa ocena
   9. promo slika ustanovitelja s tujo znamko in akcijo - IZPUSCENO (tuja znamka, akcija)
  10. ponovljena nakupna skatla - IZPUSCENO (je ze zgoraj)
  11. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
  12. "OFFERTA LIMITATA" z odstevalnikom - IZPUSCENO (promo)
  13. 4 ikone (brezplacna dostava, podpora, 30 dni, varno placilo) - pri nas skupna sekcija NORIKS pogoji na koncu
 * BARVA ORIGINALA: #273b84 (temno modre oznake in gumbi na infografikah originala); svetel ton za --bg #eef1f8, akcent #273b84
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wspt_tema = get_template_directory_uri();
$wspt_img = $wspt_tema . '/img/puretitan/';
$wspt_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
$wspt_vid = function ( $pot ) use ( $wspt_tema ) {
	return '<video src="' . esc_url( $wspt_tema . $pot ) . '" poster="' . esc_url( $wspt_tema . str_replace( '.mp4', '.jpg', $pot ) ) . '" autoplay muted loop playsinline webkit-playsinline preload="metadata"></video>';
};
$wspt_razlogi = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-1.mp4', 'znacka' => 'Fără strat antiaderent', 'naslov' => 'Suprafața pe care <em>nu se lipește nimic</em>',
		'p' => array( 'Titanul pur aderă în mod natural foarte puțin la alimente, iar suprafața forjată a tigăii creează mii de mici proeminențe care reduc contactul alimentelor cu fundul. Tocmai această combinație face ca ouăle, peștele și carnea să se desprindă singure – fără niciun strat antiaderent.',
			'Nu aveți nevoie de trucuri speciale și nici de o preîncălzire lungă, ca la o tigaie obișnuită din inox. Gătiți normal, întoarceți cu spatula și mâncarea alunecă.' ),
		'zak' => 'Oul alunecă din tigaie – chiar și fără strat antiaderent.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-2.webp', 'alt' => 'Tigaie clasică cu strat antiaderent deteriorat și tigaie din titan pur pe un aragaz cu gaz', 'znacka' => 'Fără PFAS', 'naslov' => 'Fără strat antiaderent – <em>fără PFAS, PTFE și PFOA</em>',
		'p' => array( 'La o tigaie clasică, stratul antiaderent se uzează în timp, iar bucățele mici din el ajung în mâncare. NORIKS PureTitan nu are niciun strat care s-ar putea coji – gătiți direct pe suprafața din titan pur.',
			'Fără strat chimic, fără impregnare și fără aditivi ascunși. În tigaie se află doar ce ați pus în ea: mâncarea dumneavoastră.' ),
		'zak' => 'Doar titan și mâncarea dumneavoastră – nimic între ele.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-3.webp', 'alt' => 'Somon cu paste într-o tigaie din titan pur', 'znacka' => 'Uniform', 'naslov' => 'Titan pentru <em>un gust mai bogat</em>',
		'p' => array( 'Tigaia se încălzește repede, iar căldura se distribuie uniform pe tot fundul – fără margini reci și fără mijloc ars. Carnea capătă o crustă frumoasă, legumele se rumenesc, iar sucurile rămân în mâncare.',
			'Gătirea uniformă înseamnă mai puțin amestecat și mai puține presupuneri: mâncarea este gătită la fel de la margine până la mijloc și are un gust mai bogat.' ),
		'zak' => 'Gătit la fel de la margine până la mijloc.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-4-ro.webp?v=2', 'alt' => 'Ou prăjit într-o tigaie clasică cu mult ulei și într-o tigaie din titan cu puțin ulei', 'znacka' => '', 'naslov' => '<em>De 3 ori mai puțin</em> ulei',
		'p' => array( 'Nu mai trebuie să înecați mâncarea în ulei ca să vă iasă. Suprafața forjată cere doar o picătură de grăsime pentru același rezultat – oul, clătita sau friptura nu se lipesc nici cu puțin ulei.',
			'Mai puțin ulei în tigaie înseamnă o mâncare mai ușoară în farfurie și mai puține pete de grăsime pe aragaz.' ),
		'zak' => 'O picătură de ulei este suficientă.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-5.mp4', 'znacka' => 'Toate plitele', 'naslov' => 'Pentru <em>toate tipurile de plite</em>',
		'p' => array( 'Inducție, gaz, plită electrică, vitroceramică sau cuptor – tigaia funcționează pe toate tipurile de plite și se potrivește fără efort în bucătăria dumneavoastră.',
			'Fundul tigăii este făcut pentru inducție, iar în cuptor rezistă până la 260 °C. Rumeniți carnea pe plită și o terminați la cuptor – în aceeași tigaie.' ),
		'zak' => 'O singură tigaie pentru plită și cuptor.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-6.mp4', 'znacka' => 'Mașina de spălat vase', 'naslov' => 'Se curăță <em>în câteva secunde</em>',
		'p' => array( 'Apă caldă, puțin detergent și o singură trecere cu buretele – iar tigaia este ca nouă. Pentru că mâncarea nu se lipește și nu se arde, nu mai e nevoie de frecat sau de lăsat la înmuiat peste noapte.',
			'Tigaia poate fi spălată și la mașina de spălat vase, dar probabil nici nu veți avea nevoie.' ),
		'zak' => 'Burete, apă – și gata.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-7.mp4?v=2', 'znacka' => 'Din metal', 'naslov' => 'Fabricată din metal, <em>făcută să reziste</em>',
		'p' => array( 'Nu este o tigaie de unică folosință, cu un strat care doar arată a titan. Este fabricată din metal, rezistentă și făcută să rămână ani întregi în bucătăria dumneavoastră.',
			'Puteți folosi fără teamă spatule, teluri și clești din metal – nu există niciun strat care s-ar putea zgâria sau coji.' ),
		'zak' => 'Cumpărați o dată – gătiți ani întregi.' ),
);
$wspt_kupci = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-1.mp4?v=2', 'ime' => 'Simona S.', 't' => 'Am filmat prima mea rețetă în această tigaie. Mă săturasem să gătesc într-o tigaie de pe care se cojește stratul antiaderent. Acum gătesc relaxată și nu se lipește nimic. Recomand 100 %!' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-2-ro.webp', 'alt' => 'Pui la tigaie cu cartofi într-o tigaie din titan pur', 'ime' => 'Ecaterina M.', 't' => 'Primul pui în tigaia nouă. Mi-a fost puțin teamă că, fără strat antiaderent, se va lipi, dar deloc. Iar spălatul mi-a luat doar două minute. Sunt mulțumită de achiziție.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-3.mp4', 'ime' => 'Petronela V.', 't' => 'Am luat-o ca să scap de vechea tigaie cu strat antiaderent, dar până la urmă cel mai mult m-a încântat cât de bine gătește. Mâncărurile îmi ies mereu, fără mare efort.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-4.webp?v=2', 'alt' => 'Client cu o tigaie din titan pur la grătarul din grădină', 'ime' => 'Anton D.', 't' => 'Gătesc aproape în fiecare zi și tigaia nu are încă nicio zgârietură. E clar – cea mai bună investiție pe care o puteam face pentru bucătăria mea.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-5.mp4', 'ime' => 'Elena R.', 't' => 'Specialitatea mea sunt chifteluțele. În tigaia veche se lipeau, se desfăceau și trebuia mereu să răzuiesc. Acum alunecă singure și se prăjesc mult mai uniform.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-6.webp', 'alt' => 'Mamă cu copii în bucătărie, ținând o tigaie din titan pur', 'ime' => 'Elisabeta B.', 't' => 'Îmi doream o tigaie fără strat antiaderent, în care să gătesc liniștită pentru toată familia. Copiii își mănâncă felurile preferate, iar eu nu mă mai gândesc la ce se cojește din tigaie.' ),
);
$wspt_recenzije = array(
	array( 'Gătesc mai relaxată', 'Înainte nu mă gândeam la suprafața pe care gătesc… acum sunt atentă la asta. A devenit automat și, sincer, mi-a schimbat complet felul în care privesc gătitul. Mulțumesc!', 'Natalia P.' ),
	array( 'Singura tigaie care se ține de promisiune', 'Am încercat de toate – fontă, inox, ceramică. Nimic nu a ținut mult. Pe aceasta o am de 8 luni: zero zgârieturi, nu se lipește nimic. Somonul se desprinde singur.', 'Marian B.' ),
	array( 'Mai puține griji', 'Gătesc pe fugă când vin de la muncă și mă deranja când mâncarea se lipea sau se ardea. Acum totul e mai curat, mai rapid și mai simplu. Am câștigat timp.', 'Sara T.' ),
	array( 'Simplu, rapid, fără stres', 'Sincer, mi-a redat plăcerea de a găti. Se folosește ușor, aproape nimic nu se lipește și nu trebuie să mă gândesc la fiecare mișcare.', 'Camelia F.' ),
	array( 'Se simte diferența', 'Am încercat destule tigăi, iar aceasta chiar e altfel. Gătește mai uniform, mai curat și am mai mult control. Nu se compară cu tigăile cu strat antiaderent.', 'Eliza G.' ),
	array( 'Fără complicații', 'Nu sunt bucătăreasă, vreau doar să gătesc fără complicații. Tigaia aceasta face exact asta. Și nu mai există un strat care se cojește în mâncare. Asta e tot ce îmi trebuia.', 'Amalia L.' ),
);
?>
<div class="wspt">

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">În acțiune</div>
  <h2 class="wspt__h2 wspt__c">NORIKS PureTitan <em>într-o bucătărie adevărată</em></h2>
  <p class="wspt__p wspt__c">Ouă, fripturi, pește și legume – vedeți cum se prăjește și se desprinde mâncarea de pe suprafața forjată din titan pur, fără strat și fără mult ulei.</p>
  <div class="wspt__kar wspt__kar--vid" data-wspt-kar>
    <?php foreach ( array( '/img/puretitan/noriks-puretitan-na-djelu-1.mp4', '/img/puretitan/noriks-puretitan-na-djelu-2.mp4', '/img/puretitan/noriks-puretitan-na-djelu-3.mp4', '/img/puretitan/noriks-puretitan-na-djelu-4.mp4?v=2', '/img/puretitan/noriks-puretitan-na-djelu-5.mp4' ) as $wspt_v ) : ?>
    <div class="wspt__vk"><?php echo $wspt_vid( $wspt_v ); ?></div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">Gătiți ca de obicei – iar mâncarea se desprinde singură.</p>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Clienții gătesc</div>
  <h2 class="wspt__h2 wspt__c">Se bucură din nou de gătit, <em>fără strat antiaderent</em></h2>
  <div class="wspt__ocena"><span class="wspt__zv">★★★★★</span><strong>Excelent 4,8 / 5</strong><span>pe baza a 1.081 de recenzii</span></div>
  <div class="wspt__kar wspt__kar--kup" data-wspt-kar>
    <?php foreach ( $wspt_kupci as $k ) : ?>
    <div class="wspt__kk">
      <div class="wspt__kkm"><?php echo isset( $k['video'] ) ? $wspt_vid( $k['video'] ) : '<img src="' . esc_url( $wspt_tema . $k['slika'] ) . '" alt="' . esc_attr( $k['alt'] ) . '" loading="eager" decoding="async">'; ?></div>
      <div class="wspt__kkt">
        <span class="wspt__prov"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="9"/><path d="M7.8 12.3l2.8 2.8 5.6-5.8"/></svg>Client verificat</span>
        <p>„<?php echo esc_html( $k['t'] ); ?>“</p>
        <strong><?php echo esc_html( $k['ime'] ); ?></strong>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">De la primul ou până la prânzul de duminică – tigaia pe care o folosesc zi de zi.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">7 motive</div>
  <h2 class="wspt__h2 wspt__c">De ce NORIKS PureTitan va fi <em>ultima tigaie pe care o cumpărați</em></h2>
  <p class="wspt__p wspt__c">Tigaia din titan pur care le înlocuiește pe toate celelalte.</p>
  <div class="wspt__razlogi">
    <?php foreach ( $wspt_razlogi as $n => $r ) : ?>
    <div class="wspt__dva<?php echo $n % 2 ? ' wspt__dva--rev' : ''; ?>">
      <div class="wspt__media"><?php echo isset( $r['video'] ) ? $wspt_vid( $r['video'] ) : '<img src="' . esc_url( $wspt_tema . $r['slika'] ) . '" alt="' . esc_attr( $r['alt'] ) . '" loading="eager" decoding="async">'; ?><?php if ( $r['znacka'] ) : ?><span class="wspt__znacka"><?php echo esc_html( $r['znacka'] ); ?></span><?php endif; ?></div>
      <div>
        <span class="wspt__st"><?php echo (int) $n + 1; ?></span>
        <h3 class="wspt__h3"><?php echo wp_kses( $r['naslov'], array( 'em' => array() ) ); ?></h3>
        <?php foreach ( $r['p'] as $p ) : ?><p class="wspt__p"><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
        <p class="wspt__zak"><?php echo esc_html( $r['zak'] ); ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Problema</div>
  <h2 class="wspt__h2 wspt__c">Tigăile clasice <em>nu se țin de promisiuni</em></h2>
  <p class="wspt__p wspt__c">În spatele promisiunilor frumoase se ascunde o tigaie care se uzează, se cojește și pe care trebuie să o cumpărați din nou la fiecare câțiva ani.</p>
  <div class="wspt__grid">
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-1.webp' ); ?>" alt="Ou lipit de o tigaie deteriorată cu strat antiaderent" loading="eager" decoding="async"><span class="wspt__kst">1</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="8.5"/><path d="M8 15c1-1.2 2.4-1.8 4-1.8s3 .6 4 1.8"/><path d="M9 9.5h.01M15 9.5h.01"/></svg></span><strong>Până la urmă, totul se lipește</strong><p>Stratul antiaderent se uzează la fiecare gătit. Mâncarea se lipește, e nevoie de tot mai multă grăsime și tot nu iese cum trebuie.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-2.webp' ); ?>" alt="Friptură și fasole verde în farfurie, cu un semn de avertizare" loading="eager" decoding="async"><span class="wspt__kst">2</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M12 3l9 16H3z"/><path d="M12 10v4M12 17h.01"/></svg></span><strong>Stratul ajunge în farfurie</strong><p>La fiecare gătit, stratul antiaderent se uzează și se cojește. Bucățele mici din el ajung în mâncarea întregii familii.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-3.webp' ); ?>" alt="Tigăi vechi și deteriorate în coșul de gunoi" loading="eager" decoding="async"><span class="wspt__kst">3</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/><path d="M10 11v6M14 11v6"/></svg></span><strong>O tigaie nouă la fiecare 2 ani</strong><p>Stratul se uzează și tigaia ajunge la gunoi. Ieftine la cumpărare, dar în 10 ani vă costă aproape 750 lei.</p></div></div>
  </div>
  <p class="wspt__zak">De aceea am făcut o tigaie fără strat antiaderent – din titan pur.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Recenziile clienților</div>
  <h2 class="wspt__h2 wspt__c">Ce spun cei care <em>gătesc deja</em> în ea</h2>
  <div class="wspt__grid wspt__grid--rec">
    <?php foreach ( $wspt_recenzije as $r ) : ?>
    <div class="wspt__rk">
      <span class="wspt__zv">★★★★★</span>
      <strong class="wspt__rn"><?php echo esc_html( $r[0] ); ?></strong>
      <p><?php echo esc_html( $r[1] ); ?></p>
      <div class="wspt__ri"><span class="wspt__av"><?php echo esc_html( mb_substr( $r[2], 0, 1 ) ); ?></span><span><strong><?php echo esc_html( $r[2] ); ?></strong> · Recenzie verificată</span></div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak"><span class="wspt__vel">4,8 / 5</span> pe baza a 1.081 de recenzii și a peste 120.000 de clienți.</p>
</div></section>

<section class="wspt__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS PureTitan', 'barva' => '#273b84' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wspt{color:#1c1c1c;font-family:inherit}
.wspt__s{padding:72px 0;background:#fff}.wspt__s.wspt__s--bg{background:#eef1f8}
.wspt__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wspt__c{text-align:center}
.wspt__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#273b84;margin:0 0 8px;font-weight:700}
.wspt__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#273b84;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px}
.wspt__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wspt__h2 em,.wspt__h3 em{font-style:italic;color:#273b84}
.wspt__h3{font-size:clamp(21px,2.4vw,27px);font-weight:800;line-height:1.25;margin:0 0 14px;color:#1c1c1c}
.wspt__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}
.wspt__zak{font-size:16px;font-weight:800;line-height:1.5;margin:22px 0 0}
.wspt__v>.wspt__zak{text-align:center}
.wspt__dva .wspt__zak{border-left:3px solid #273b84;padding-left:14px;margin-top:16px}
/* karusel */
.wspt__karw{position:relative;margin-top:26px}
.wspt__kar{display:grid;grid-auto-flow:column;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:4px 2px 14px}
.wspt__kar::-webkit-scrollbar{display:none}
.wspt__kar>*{scroll-snap-align:start}
.wspt__kar--vid{grid-auto-columns:calc((100% - 80px) / 5)}
.wspt__kar--kup{grid-auto-columns:calc((100% - 40px) / 3)}
.wspt__pus{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;border:0;background:#fff;box-shadow:0 4px 14px rgba(39,59,132,.25);font-size:24px;line-height:44px;cursor:pointer;z-index:2;color:#273b84;padding:0}
.wspt__pus--l{left:-16px}.wspt__pus--d{right:-16px}
.wspt__vk{border-radius:16px;overflow:hidden;aspect-ratio:9/16;background:#1c1c1c;box-shadow:0 10px 26px rgba(39,59,132,.18)}
.wspt__vk video{width:100%;height:100%;object-fit:cover;display:block}
/* kupci */
.wspt__ocena{display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap;font-size:15px;color:#444;margin:-4px 0 0}
.wspt__ocena strong{font-size:17px;color:#1c1c1c}
.wspt__zv{color:#e0a33c;letter-spacing:2px;font-size:17px}
.wspt__kk{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12)}
.wspt__kkm{aspect-ratio:1/1;background:#1c1c1c}.wspt__kkm img,.wspt__kkm video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__kkt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}
.wspt__kkt p{margin:10px 0 14px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__kkt strong{font-size:15px}
.wspt__prov{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:#1f8a4c}
.wspt__prov svg{width:18px;height:18px}
/* 7 razloga */
.wspt__razlogi{display:flex;flex-direction:column;gap:56px;margin-top:34px}
.wspt__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wspt__dva--rev>div:first-child{order:2}
.wspt__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(39,59,132,.20);aspect-ratio:4/5;background:#1c1c1c}
.wspt__media img,.wspt__media video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__razlogi .wspt__media{aspect-ratio:1/1}
.wspt__znacka{position:absolute;left:16px;top:16px;background:#fff;color:#273b84;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wspt__st{display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border-radius:50%;background:#273b84;color:#fff;font-size:20px;font-weight:800;margin:0 0 14px;box-shadow:0 6px 14px rgba(39,59,132,.30)}
/* problem */
.wspt__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:26px;align-items:stretch}
.wspt__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12);transition:transform .2s,box-shadow .2s}
.wspt__k:hover,.wspt__rk:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(39,59,132,.20)}
.wspt__km{position:relative}.wspt__km img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block}
.wspt__kst{position:absolute;left:14px;top:14px;width:36px;height:36px;border-radius:50%;background:#c62828;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center}
.wspt__kt{padding:22px 24px 24px;text-align:center;flex:1}
.wspt__kt strong{display:block;font-size:18px;font-weight:800;margin:0 0 8px}.wspt__kt p{margin:0;font-size:15px;line-height:1.6;color:#444}
.wspt__ik{width:54px;height:54px;border-radius:50%;background:#dfe5f3;color:#273b84;border:1px solid #273b84;display:flex;align-items:center;justify-content:center;margin:-50px auto 12px;position:relative;box-shadow:0 0 0 5px #fff}
/* recenzije */
.wspt__rk{background:#fff;border-radius:16px;padding:26px 24px;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.10);transition:transform .2s,box-shadow .2s}
.wspt__rn{display:block;font-size:17px;font-weight:800;margin:8px 0 8px}
.wspt__rk p{margin:0 0 16px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__ri{display:flex;align-items:center;gap:10px;font-size:14px;color:#555}
.wspt__av{width:38px;height:38px;border-radius:50%;background:#dfe5f3;color:#273b84;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 38px}
.wspt__vel{font-size:22px;color:#273b84}
@media (max-width:860px){
  .wspt__s{padding:48px 0}
  .wspt__v{padding:0 16px}
  .wspt__dva{grid-template-columns:1fr;gap:22px}.wspt__dva--rev>div:first-child{order:0}
  .wspt__razlogi{gap:44px}
  .wspt__kar--vid{grid-auto-columns:46%}
  .wspt__kar--kup{grid-auto-columns:84%}
  .wspt__pus--l{left:4px}.wspt__pus--d{right:4px}
  .wspt__grid{grid-template-columns:1fr;gap:30px}
}
@media (min-width:561px) and (max-width:860px){.wspt__grid--rec{grid-template-columns:1fr 1fr;gap:20px}}
</style>
<script>
(function(){document.querySelectorAll('[data-wspt-kar]').forEach(function(k){
  var w=document.createElement('div');w.className='wspt__karw';k.parentNode.insertBefore(w,k);w.appendChild(k);
  ['l','d'].forEach(function(s){var b=document.createElement('button');b.type='button';b.className='wspt__pus wspt__pus--'+s;b.setAttribute('aria-label',s==='l'?'Prethodno':'Sljedeće');b.innerHTML=s==='l'?'&#8249;':'&#8250;';
    b.addEventListener('click',function(){var x=k.firstElementChild;var d=x?x.getBoundingClientRect().width+20:300;k.scrollBy({left:s==='l'?-d:d,behavior:'smooth'});});w.appendChild(b);});
});})();
</script>
