<?php
/**
 * NORIKS KneeSleeve — kompresijske navlake za koljena i noge: why sekcije po strukturi originala (reabtec.com/products/knitec-compression-supports-for-knees-and-legs).
 *
 * STRUKTURA ORIGINALA:
   1. trak logotipov medijev (Runner's World, Men's Health) - pri nas trak 4 prednosti z ikonami (tujih medijev in znamk ne kazemo)
   2. Our Athletes Trust: karusel fotografij sportnikov z imeni in opisi - pri nas mreza 3 fotografij sportnikov (3 v vrsti) z opisom sporta; imena tujih sportnikov, klubov in znamk izpuscena, logotipi na oblacilih odstranjeni
   3. video levo, besedilo desno: Regain control of your performance and mobility - pri nas video z originala (kader brez tuje znamke) + besedilo
   4. besedilo levo, animacija desno: Relieve pain and protect your knees - pri nas animacija z originala (mp4) + besedilo o oporu in stabilnosti (brez zdravstvenih trditev)
   5. promo trak BUY 2 GET 1 FREE - IZPUSCENO (tekoci promo trak, ponudbe ne nudimo)
   6. slika levo, besedilo desno: Reducing inflammation and swelling - pri nas slika z originala + besedilo o udobju kompresije (brez zdravstvenih trditev)
   7. besedilo levo, slika desno: One Solution. Multiple Conditions (seznam stanj) - pri nas slika z lokaliziranim seznamom aktivnosti (diagnoze zamenjane z aktivnostmi) + besedilo, nosenje v paru
   8. mnenja Trustpilot (kartice z mnenji) - pri nas 3 kartice mnenj z zvezdicami; Trustpilot in tuja ocena izpuscena, zdravstvene trditve izpuscene
   9. mreza 3 slik + besedilo: KniTec V2 is here - Lighter. Cooler. Stronger. - pri nas naslov + besedilo, pod tem mreza 3 slik (lokalizirane infografike)
   10. slika (tablica velikosti) + besedilo: New sizing - pri nas slika tablice (HR, samo EU cm) + tabela velikosti
   11. Beware of imitations + Over 46,000 athletes (samo besedilo) - IZPUSCENO: tuja znamka in tuje stevilo kupcev (nase stevilo v NORIKS pogojih)
   12. Customer Reviews s fotografijami - pri nas 3 kartice mnenj s fotografijami kupcev
   13. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
   14. Featured collections, blog, Need help - IZPUSCENO (drugi izdelki tuje trgovine)
   15. Instagram galerija: Real people. Real results. - pri nas karusel 5 fotografij (napisi na majicah lokalizirani v NORIKS)
 * BARVA ORIGINALA: #d8dc1e (neonsko rumena barva znamke na slikah in vodnih zigih originala, crni izdelki); svetel ton za --bg #f6f7dc, akcent #5c5e0c
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wsk_img = get_template_directory_uri() . '/img/kneesleeve/';
$wsk_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
?>
<div class="wsknee">

<section class="wsknee__s wsknee__s--bg wsknee__traka"><div class="wsknee__v wsknee__tmreza">
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><path d="M12 3c3 3.5 5 6.3 5 9a5 5 0 0 1-10 0c0-2.7 2-5.5 5-9z"/></svg></span><div class="wsknee__tt"><strong>Ușoare și respirabile</strong><span>Tricot care respiră și la antrenamentele lungi</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><rect x="4" y="5" width="16" height="5" rx="2.5"/><path d="M7 7.5h.01M10 7.5h.01M13 7.5h.01M16 7.5h.01"/><path d="M8 10v9M16 10v9"/></svg></span><div class="wsknee__tt"><strong>Silicon antialunecare</strong><span>Rămân la locul lor și pe distanțe lungi</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/></svg></span><div class="wsknee__tt"><strong>Compresie țintită</strong><span>Cuprind genunchiul, gamba și coapsa</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><div class="wsknee__tt"><strong>Pentru orice sport</strong><span>Alergare, sală, fotbal, Hyrox</span></div></div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Le poartă cei care se antrenează</div>
  <h2 class="wsknee__h2 wsknee__c">Sportivii au încredere în ele – <em>pe pistă, pe teren și la sală</em></h2>
  <p class="wsknee__p wsknee__c">Antrenorii, alergătorii și competitorii le poartă acolo unde genunchii și picioarele lucrează cel mai mult: pe pista de atletism, la sală și în competiții. Compresia urmează fiecare mișcare, iar genunchierele rămân la locul lor de la prima până la ultima repetare.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-1.webp' ); ?>" alt="Sportiv pe pista de atletism cu genunchiere de compresie" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Atletism</span><strong>Antrenor de performanță sportivă</strong><p>Pe pistă în fiecare zi: viteză, forță și mișcare corectă – cu o compresie care nu incomodează.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportasica-2.webp' ); ?>" alt="Sportivă care se odihnește pe pista de atletism, cu genunchiere de compresie" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Alergare</span><strong>Alergătoare pe distanțe lungi</strong><p>Kilometri pe pistă și pe șosea – genunchierele nu alunecă și nu rod nici la antrenamentele lungi.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-3.webp' ); ?>" alt="Competitor Hyrox cu un sac pe umeri și genunchieră de compresie pe genunchi" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Hyrox</span><strong>Competitor și antrenor</strong><p>Fandări, genuflexiuni și cărat greutăți – senzație de stabilitate în genunchi pe tot parcursul cursei.</p></div></div>
  </div>
  <p class="wsknee__zak">De la primul antrenament până la competiție – genunchiere care lucrează cu dumneavoastră.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video><span class="wsknee__znacka">Noua generație</span></div>
  <div>
    <div class="wsknee__kicker">Mobilitate și performanță</div>
    <h2 class="wsknee__h2">Recăpătați controlul asupra <em>mișcărilor dumneavoastră</em></h2>
    <p class="wsknee__p">Mai mult <em>confort</em>, mai multă <em>susținere</em> și o <em>senzație mai bună în mișcare</em> – aceasta este promisiunea noului model. Când genunchii vă supără după o zi lungă sau un antrenament greu, fiecare pas poate fi o provocare.</p>
    <p class="wsknee__p">De aceea, genunchierele NORIKS KneeSleeve sunt făcute cu ranforsare țintită în jurul genunchiului și de-a lungul întregului picior – ca să vă mișcați mai liber, să vă antrenați mai sigur și să trăiți fără limitări. Tricotul de compresie cuprinde genunchiul, gamba și coapsa și urmează fiecare mișcare.</p>
    <ul class="wsknee__kv">
      <li><em>Compresie țintită</em> – susținere în jurul genunchiului și de-a lungul piciorului</li>
      <li><em>Tricot care urmează mișcarea</em> – fără să vă limiteze</li>
      <li><em>Margine din silicon</em> – genunchiera rămâne la locul ei</li>
    </ul>
    <p class="wsknee__zak">Mișcați-vă mai liber – pas cu pas.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video></div>
  <div>
    <div class="wsknee__kicker">Susținere pentru genunchi</div>
    <h2 class="wsknee__h2">Stabilitate și protecție <em>pentru genunchii dumneavoastră</em></h2>
    <p class="wsknee__p">Genunchierele învelesc genunchii ca o a doua piele și oferă un sprijin precis și uniform în jurul articulației. Nu strâng într-un singur loc, ci distribuie presiunea pe toată suprafața – așa că abia le simțiți.</p>
    <p class="wsknee__p">Vă însoțesc în timpul efortului lung sau intens și oferă <em>mai multă stabilitate</em> și <em>confort de durată</em> – de la încălzire până la ultimul kilometru. Mulți le poartă și la plimbări lungi sau când stau toată ziua în picioare.</p>
    <ul class="wsknee__kv">
      <li><em>A doua piele</em> – tricot subțire, de numai 2 mm</li>
      <li><em>Sprijin uniform</em> – fără puncte de presiune</li>
      <li><em>Pentru efort îndelungat</em> – comode și după mai multe ore</li>
    </ul>
    <p class="wsknee__zak">Mai multă siguranță la fiecare pas.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kompresija.webp' ); ?>" alt="Genunchierele de compresie cuprind genunchiul și gamba" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">În timpul antrenamentului și după</div>
    <h2 class="wsknee__h2">Compresie plăcută <em>și picioare mai ușoare</em></h2>
    <p class="wsknee__p">Genunchierele sunt făcute pentru a fi purtate în timpul antrenamentului și după acesta. Compresia uniformă cuprinde mușchii coapsei și ai gambei, astfel încât mușchii „vibrează” mai puțin în mișcare, iar oboseala se suportă mai ușor.</p>
    <p class="wsknee__p">De aceea, mulți le păstrează pe picioare și după activitatea sportivă – pentru o senzație mai plăcută în timp ce se odihnesc, se întorc acasă sau fac stretching. Tricotul respiră, așa că nici după o purtare mai lungă nu devine fierbinte și lipicios.</p>
    <ul class="wsknee__kv">
      <li><em>În timpul antrenamentului</em> – senzație de stabilitate și control</li>
      <li><em>După antrenament</em> – compresie plăcută în timp ce vă odihniți</li>
      <li><em>Tricot respirabil</em> – uscat și plăcut</li>
    </ul>
    <p class="wsknee__zak">De la încălzire până la stretching – cu aceeași pereche.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media wsknee__media--kv"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-za-sve-aktivnosti-ro.webp' ); ?>" alt="Genunchiere de compresie pentru alergare, sală, fotbal, drumeții și stat mult în picioare" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Un produs, multe situații</div>
    <h2 class="wsknee__h2">O singură soluție <em>pentru tot ce faceți</em></h2>
    <p class="wsknee__p">De la alergare și sală până la fotbal, drumeții sau un loc de muncă unde stați toată ziua în picioare – genunchierele de compresie se adaptează nevoilor dumneavoastră și oferă confort, stabilitate și protecție de încredere la fiecare pas.</p>
    <p class="wsknee__p">Pentru un sprijin uniform, recomandăm purtarea în <em>pereche</em> – pentru că atunci când un genunchi se chinuie, celălalt preia sarcina. De aceea, genunchierele vin ca pereche, pentru piciorul stâng și cel drept.</p>
    <div class="wsknee__red3">
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><strong>Alergare</strong><span>șosele și poteci</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M4 9v6M7 7v10M17 7v10M20 9v6M7 12h10"/></svg></span><strong>Sală</strong><span>genuflexiuni, fandări</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M3 20l6-10 4 6 3-4 5 8z"/></svg></span><strong>Munte</strong><span>urcare și coborâre</span></div>
    </div>
    <p class="wsknee__zak">Purtați-le în pereche – pentru echilibrul ambelor picioare.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Experiențele clienților</div>
  <h2 class="wsknee__h2 wsknee__c">Ce spun cei care <em>se antrenează cu ele</em></h2>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Mă antrenez din nou fără teamă</strong><p>Ani de zile m-am chinuit cu genunchii, iar genunchierele acestea au făcut o diferență reală. Mă pot antrena din nou fără teama constantă la fiecare mișcare.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">D</i>Darius C.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>O mare diferență la antrenament</strong><p>De cum am început să le port la antrenamente, am observat o mare diferență – mai multă stabilitate și mult mai multă încredere în mișcare.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">G</i>George P.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Fără frecare și fără rosături</strong><p>Le-am cumpărat înainte de un ultramaraton și au ajuns cu o zi înainte. Am făcut peste 100.000 de pași fără nicio frecare și fără rosături. Le recomand oricui aleargă pe distanțe lungi.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">N</i>Nicolae A.</span></div></div>
  </div>
  <p class="wsknee__zak">Stabilitate, confort și încredere – la fiecare antrenament.</p>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Noua generație</div>
  <h2 class="wsknee__h2 wsknee__c">Mai ușoare. Mai respirabile. <em>Mai puternice.</em></h2>
  <div class="wsknee__dvastolpca">
    <p class="wsknee__p">Noua generație de genunchiere de compresie este făcută să ofere o susținere optimă și să vă însoțească performanța pe termen lung. Datorită elasticității și <em>compresiei țintite</em>, se adaptează mișcărilor dumneavoastră – pentru o mobilitate fluidă și confort maxim.</p>
    <p class="wsknee__p">Designul lor <em>ușor și rezistent</em> răspunde cerințelor sportivilor și sportivelor, păstrând în același timp <em>libertatea de mișcare</em> în timpul exercițiilor. Față de modelul mai vechi, tricotul este mai subțire, mai neted și fără cusături groase.</p>
  </div>
  <div class="wsknee__grid wsknee__g3 wsknee__galerija3">
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-trcanje-park.webp' ); ?>" alt="Alergător cu genunchiere de compresie pe un pod" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-v2-detalji-ro.webp' ); ?>" alt="Detaliile genunchierelor: silicon antialunecare, susținere pentru articulație, compresie pentru gambă" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-usporedba-ro.webp' ); ?>" alt="Comparație între versiunea nouă și cea veche a genunchierelor" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Tricot mai subțire, aceeași susținere – și libertate totală de mișcare.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media wsknee__media--cela"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-tablica-velicina-ro.webp' ); ?>" alt="Tabel de mărimi în funcție de circumferința coapsei" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Mărimi</div>
    <h2 class="wsknee__h2">Mărimi noi pentru <em>o potrivire și mai bună</em></h2>
    <p class="wsknee__p">Tabelul de mărimi este adaptat unei game mai largi de siluete – pentru ca genunchierele să stea ferm, dar să nu strângă. Pentru mărimea corectă, măsurați circumferința coapsei în partea cea mai lată și consultați tabelul.</p>
    <div class="wsknee__tw"><table class="wsknee__tab"><thead><tr><th>Mărime</th><th>Circumferința coapsei</th></tr></thead><tbody>
      <tr><td>S - 35 – 45 cm</td><td>35 – 45 cm</td></tr>
      <tr><td>M - 46 – 50 cm</td><td>46 – 50 cm</td></tr>
      <tr><td>L - 51 – 57 cm</td><td>51 – 57 cm</td></tr>
      <tr><td>XL - 58 – 63 cm</td><td>58 – 63 cm</td></tr>
      <tr><td>2XL - 64 – 69 cm</td><td>64 – 69 cm</td></tr>
      <tr><td>3XL - 70 – 75 cm</td><td>70 – 75 cm</td></tr>
    </tbody></table></div>
    <p class="wsknee__zak">Între două mărimi? Luați-o pe cea mai mică.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Recenziile clienților</div>
  <h2 class="wsknee__h2 wsknee__c">Fotografii de la clienți – <em>la antrenamente reale</em></h2>
  <p class="wsknee__p wsknee__c">Clienții le poartă pe iarbă, pe salteaua de exerciții și pe șosea – iată cum arată pe ei.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-1.webp' ); ?>" alt="Client cu o genunchieră de compresie neagră, pe iarbă" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Deocamdată, excelente – sunt foarte comode și le pot purta toată ziua.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">S</i>Silvia D.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-2.webp' ); ?>" alt="Client cu genunchiere de compresie pe salteaua de exerciții" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Îmi place foarte mult susținerea pe care o oferă – alerg cu mai multă încredere. Se trag mai ușor decât colanții de compresie.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">S</i>Sanda D.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-3.webp' ); ?>" alt="Client cu genunchiere de compresie și pantofi sport, pe șosea" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Calitate excelentă! Le-am purtat la alergări lungi și la sală – susținere excelentă pentru genunchi. Le recomand cu căldură.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">M</i>Mihai L.</span></div></div>
  </div>
  <p class="wsknee__zak">Se potrivesc, rămân la locul lor și arată bine.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Oameni reali, antrenamente reale</div>
  <h2 class="wsknee__h2 wsknee__c">Vedeți-le <em>în mișcare</em></h2>
  <p class="wsknee__p wsknee__c">Alergare, stretching, sărituri și plimbări lungi – genunchiere care schimbă felul în care vă mișcați, pas cu pas.</p>
  <div class="wsknee__kar">
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-1.webp' ); ?>" alt="Alergător cu genunchiere de compresie pe un pod" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-2.webp' ); ?>" alt="Sportiv care își trage genunchiera de compresie" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-3.webp' ); ?>" alt="Alergare în parc cu genunchiere de compresie" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-4.webp' ); ?>" alt="Săritură pe pistă cu genunchiere de compresie" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-5.webp' ); ?>" alt="Sportiv cu genunchiere de compresie la apus" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Încercați-le și simțiți diferența în mișcare.</p>
</div></section>

<section class="wsknee__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS KneeSleeve', 'barva' => '#d8dc1e' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wsknee{color:#1c1c1c;font-family:inherit}
.wsknee__s{padding:72px 0;background:#fff}.wsknee__s.wsknee__s--bg{background:#f6f7dc}
.wsknee__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsknee__c{text-align:center}
.wsknee__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#5c5e0c;margin:0 0 8px;font-weight:700}
.wsknee__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#d8dc1e;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px;box-shadow:0 0 0 1px rgba(92,94,12,.25)}
.wsknee__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wsknee__h2 em{font-style:italic;color:#5c5e0c}
.wsknee__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}.wsknee__p em{font-style:normal;font-weight:700;color:#1c1c1c}
.wsknee__zak{font-size:16px;font-weight:800;line-height:1.5;margin:18px 0 0}
.wsknee__v>.wsknee__zak{text-align:center}
.wsknee__dva .wsknee__zak{border-left:3px solid #d8dc1e;padding-left:14px}
/* trak */
.wsknee__s.wsknee__traka{padding:40px 0}
.wsknee__tmreza{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.wsknee__tk{display:flex;align-items:center;gap:14px;background:#fff;border-radius:16px;padding:22px 18px;box-shadow:0 8px 24px rgba(92,94,12,.12)}
.wsknee__ti{flex:0 0 52px;width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#1c1c1c,#3a3a3a);color:#d8dc1e;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 14px rgba(0,0,0,.22)}
.wsknee__tt strong{display:block;font-size:16.5px;font-weight:800;line-height:1.25}.wsknee__tt span{display:block;font-size:13.5px;line-height:1.4;color:#5a5f6b;margin-top:3px}
/* slika + besedilo */
.wsknee__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsknee__dva--rev>div:first-child{order:2}
.wsknee__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(0,0,0,.14);aspect-ratio:4/5;background:#e9e9e9}
.wsknee__media img,.wsknee__media video{width:100%;height:100%;object-fit:cover;display:block}
.wsknee__media--kv{aspect-ratio:1/1;background:#fff}.wsknee__media--kv img{object-fit:contain}
.wsknee__media--cela{aspect-ratio:auto;background:#fff}.wsknee__media--cela img{height:auto;object-fit:contain}
.wsknee__znacka{position:absolute;left:16px;top:16px;background:#d8dc1e;color:#1c1c1c;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wsknee__kv{list-style:none;margin:4px 0 6px;padding:0}.wsknee__kv li{position:relative;padding-left:32px;margin:0 0 12px;font-size:15.5px;line-height:1.55;list-style:none}
.wsknee__kv li::before{content:"\2713";position:absolute;left:0;top:1px;width:21px;height:21px;border-radius:50%;background:#1c1c1c;color:#d8dc1e;font-size:12px;display:flex;align-items:center;justify-content:center}
.wsknee__kv em{font-style:normal;font-weight:800}
.wsknee__red3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:8px 0 6px}
.wsknee__red3>div{background:#fff;border-radius:14px;padding:16px 10px;text-align:center;box-shadow:0 6px 18px rgba(0,0,0,.06)}
.wsknee__red3 strong{display:block;font-size:15px}.wsknee__red3>div>span:not(.wsknee__pi){font-size:13px;color:#555}
.wsknee__pi{width:44px;height:44px;border-radius:50%;background:#eef0b4;color:#5c5e0c;display:flex;align-items:center;justify-content:center;margin:0 auto 8px}.wsknee__pi svg{width:22px;height:22px}
/* kartice */
.wsknee__grid{display:grid;gap:22px;margin-top:24px;align-items:stretch}.wsknee__g3{grid-template-columns:repeat(3,1fr)}
.wsknee__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 22px rgba(0,0,0,.08);transition:transform .2s,box-shadow .2s}
.wsknee__k:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(92,94,12,.18)}
.wsknee__km img{width:100%;aspect-ratio:4/5;object-fit:cover;display:block}
.wsknee__kt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}.wsknee__kt strong{display:block;font-size:17px;margin:0 0 6px}.wsknee__kt p{margin:0 0 12px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wsknee__k--tekst .wsknee__kt{padding:28px 26px}
.wsknee__oz{display:inline-block;align-self:flex-start;background:#d8dc1e;color:#1c1c1c;font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:5px 10px;border-radius:20px;margin-bottom:10px}
.wsknee__zv{color:#e0a33c;letter-spacing:2px;display:block;margin-bottom:8px}
.wsknee__ime{display:flex;align-items:center;gap:10px;font-weight:700;font-size:14px}
.wsknee__av{flex:0 0 34px;width:34px;height:34px;border-radius:50%;background:#eef0b4;color:#5c5e0c;font-style:normal;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center}
/* nova generacija */
.wsknee__dvastolpca{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-top:6px}
.wsknee__gm{border-radius:16px;overflow:hidden;box-shadow:0 10px 28px rgba(0,0,0,.10)}.wsknee__gm img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block}
/* tabela */
.wsknee__tw{overflow-x:auto;margin:6px 0 4px}.wsknee__tab{width:100%;border-collapse:collapse;background:#fff;border-radius:14px;overflow:hidden;font-size:15px}
.wsknee__tab th,.wsknee__tab td{padding:11px 14px;border-bottom:1px solid #eee;text-align:left}.wsknee__tab th{background:#111!important;color:#fff!important;font-weight:700}
.wsknee__tab tr:nth-child(even) td{background:#fafaf0}
/* karusel */
.wsknee__kar{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 66px)/4);gap:22px;margin-top:24px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:thin;padding-bottom:8px}
.wsknee__kar>*{scroll-snap-align:start}
.wsknee__km2{border-radius:16px;overflow:hidden;box-shadow:0 10px 26px rgba(0,0,0,.12)}.wsknee__km2 img{width:100%;aspect-ratio:3/4;object-fit:cover;display:block}
@media (max-width:860px){.wsknee__s{padding:46px 0}.wsknee__s.wsknee__traka{padding:30px 0}
.wsknee__dva{grid-template-columns:1fr;gap:24px}.wsknee__dva--rev>div:first-child{order:0}
.wsknee__tmreza{grid-template-columns:1fr 1fr;gap:12px}.wsknee__tk{flex-direction:column;text-align:center;padding:18px 12px;gap:10px}.wsknee__tt strong{font-size:15px}
.wsknee__g3{grid-auto-flow:column;grid-auto-columns:82%;grid-template-columns:none;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px}.wsknee__g3>*{scroll-snap-align:start}
.wsknee__dvastolpca{grid-template-columns:1fr;gap:0}.wsknee__kar{grid-auto-columns:72%}}
@media (max-width:767px){.wsknee__v{padding:0 16px}}
@media (max-width:420px){.wsknee__red3{grid-template-columns:1fr 1fr 1fr;gap:8px}.wsknee__red3>div{padding:12px 4px}.wsknee__red3 strong{font-size:13.5px}}
</style>
