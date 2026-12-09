<?php
/**
 * [RO] prevod HR datoteke (port 9. 12. 2026), besedila v jeziku trga.
 * NORIKS AquaStraw — filtar-slamka za vodu za hitne slucajeve: why sekcije po strukturi originala
 * (shoppureflow.net/products/pureflow-emergency-water-filter-straw-system).
 *
 * (opis pod gumbom, od vrha navzdol)
 * STRUKTURA ORIGINALA:
   1. "Trusted By Families" - naslov + karusel 5 UGC videov - pri nas naslov + 5 videov v vrsti/karusel (napisi prevedeni v HR, overlay)
   2. "Built To Work When It Matters Most" - 4 kartice faz filtracije + video razstavljanja + trak 4 stevilk (99,99 % / 0,01 µ / 1.800 gal / bez roka) - pri nas video levo (brez angleskih oznak), 4 kartice faz desno, trak stevilk spodaj (galoni v litre)
   3. ponovljen naslov + CTA gumb - pri nas izpusceno (brez CTA blokov)
   4. "Every Straw Inspected" - uvod + 4 kartice z ikonami (materiali, 99,99 % laboratorij, pod tlakom, nikad ne istjece) + slika - pri nas uvod, 4 kartice z ikonami in slika (NORIKS na slamkah)
   5. "Real Survival Gear VS Drawer Filler" - primerjalna tabela 9 vrstic (naš / drugi) - pri nas <table> z istimi vrsticami
   6. "See Why Families Are Switching" + CTA - pri nas izpusceno (brez CTA blokov)
   7. "What Our Customers Say" (widget z mnenji) - pri nas ocena + 3 kartice mnenj (prevedena z originala)
   8. "Our 30-Day Guarantee" - ikona + besedilo - pri nas ikona + besedilo o 30 dneh za povrat
   9. "Real Families. Real Peace of Mind." + CTA - pri nas izpusceno (brez CTA blokov)
  10. FAQ - pri nas v FAQ spodaj (auto_reviews/FAQ_HR_straw.php)
  11. 3 mnenja s fotografijo (Robert T, Lori N, Karen A) - pri nas 3 kartice s fotografijo, hrvaska imena
  12. "One Less Thing to Worry About" + CTA - pri nas zakljucni stavek v pogojih
  13. pogoji trgovine - pri nas skupna sekcija NORIKS pogoji
 * BARVA ORIGINALA: #bf4101 (oranzna slamke in gumbov originala); svetel ton za --bg #fbf1ea
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wst_t   = get_template_directory_uri() . '/img/straw/';
$wst_i   = function ( $f ) use ( $wst_t ) { return esc_url( $wst_t . $f . '?v=p0912ro' ); };
$wst_vid = function ( $pot, $alt ) {
	$u = get_template_directory_uri();
	return '<video src="' . esc_url( $u . $pot . '?v=p0912ro' ) . '" poster="' . esc_url( $u . preg_replace( '/\.mp4$/', '.jpg', $pot ) . '?v=p0912ro' ) . '" autoplay muted loop playsinline webkit-playsinline preload="metadata" aria-label="' . esc_attr( $alt ) . '"></video>';
};
$wst_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
$wst_da  = '<span class="wst__da" aria-label="da"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 12 9.5 17.5 20 7"/></svg></span>';
$wst_ne  = '<span class="wst__ne" aria-label="nu"><svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6.5 6.5l11 11M17.5 6.5l-11 11"/></svg></span>';
$wst_tab = array(
	array( 'Ce este în pachet', 'Pai + kit de filtrare', 'pungă, furtun și seringă de clătire', 'Doar paiul', 'cele mai multe nu au nimic pentru umplerea unei oale' ),
	array( 'Precizia filtrării', '0,01 microni', 'blochează 99,99% din bacterii și protozoare', '0,2 microni', 'pori de 20× mai mari' ),
	array( 'Capacitatea filtrului', 'până la 6.800 de litri', 'apă de băut zilnic, timp de cinci ani', 'circa 3.800 de litri', 'aproximativ jumătate din durata de viață' ),
	array( 'Termen de valabilitate', 'fără termen de valabilitate', 'îl păstrați uscat și uitați de el', '3 până la 5 ani', 'cele mai multe expiră în sertar' ),
	array( 'Siguranța materialelor', 'materiale pentru contact cu alimentele, fără BPA', '', 'materialele sunt adesea nespecificate', 'nu se știe ce este în plastic' ),
	array( 'Cum funcționează', 'complet mecanic', 'fără baterii, substanțe chimice și piese mobile', 'adesea chimic sau cu cărbune', 'se consumă în timp' ),
	array( 'Când încetinește', 'seringă de clătire în pachet', 'împingeți murdăria afară și continuați', 'adesea nu poate fi curățat', 'debitul doar scade' ),
	array( 'Controlul calității', 'testat într-un laborator independent', 'și sub presiune: membrană, garnituri și etanșeitate', 'testarea depinde de producător', 'nu toți își publică procedura' ),
	array( 'Conceput pentru', 'situații de urgență', 'pregătirea familiei, dezastre reale', 'excursii de weekend', 'pentru potecă, nu pentru furtună' ),
);
?>
<div class="wst">

<section class="wst__s wst__s--bg"><div class="wst__v">
  <div class="wst__kicker wst__c">Experiențele clienților</div>
  <h2 class="wst__h2 wst__c">Familiile au încredere în el – <em>convingeți-vă singuri</em></h2>
  <p class="wst__p wst__c">O baltă tulbure, un pârâu, o cană cu apă din curte – clienții l-au încercat cu apă pe care în mod normal nu ați bea-o niciodată. Iată ce s-a întâmplat.</p>
  <div class="wst__ugc">
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-potok.mp4', 'Un client bea apă dintr-un pârâu prin NORIKS AquaStraw' ); ?></div>
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-blato.mp4', 'O clientă bea dintr-o cană cu apă noroioasă prin NORIKS AquaStraw' ); ?></div>
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-rijeka.mp4', 'O clientă bea din râu prin NORIKS AquaStraw' ); ?></div>
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-salica.mp4', 'Un bărbat bea apă murdară din curte prin NORIKS AquaStraw' ); ?></div>
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-lokva.mp4', 'Un client bea dintr-o baltă prin NORIKS AquaStraw' ); ?></div>
  </div>
</div></section>

<section class="wst__s"><div class="wst__v">
  <div class="wst__dva">
    <div class="wst__media wst__media--kv"><?php echo $wst_vid( '/img/straw/noriks-straw-video-filtar.mp4', 'Interiorul filtrului NORIKS AquaStraw – patru faze de filtrare' ); ?><span class="wst__znacka">4 faze</span></div>
    <div>
      <div class="wst__kicker">Cum funcționează</div>
      <h2 class="wst__h2">Făcut să funcționeze <em>când contează cel mai mult</em></h2>
      <p class="wst__p"><strong>Patru faze de filtrare mecanică</strong>, până la 6.800 de litri de apă și un kit de filtrare în fiecare cutie.</p>
      <div class="wst__faze">
        <div class="wst__fk"><span class="wst__fn">1</span><div><strong>Sită grosieră</strong><p>Reține nisipul, noroiul și murdăria înainte să ajungă la membrană.</p></div></div>
        <div class="wst__fk"><span class="wst__fn">2</span><div><strong>Strat de stabilizare a debitului</strong><p>Uniformizează presiunea pe membrană, astfel încât beți ușor și constant.</p></div></div>
        <div class="wst__fk"><span class="wst__fn">3</span><div><strong>Bumbac PP medical</strong><p>Aici se opresc sedimentele fine și microparticulele.</p></div></div>
        <div class="wst__fk"><span class="wst__fn">4</span><div><strong>Fibre tubulare de 0,01 microni</strong><p>Mii de fibre minuscule blochează fizic bacteriile, protozoarele și microplasticele.</p></div></div>
      </div>
    </div>
  </div>
  <div class="wst__brojke">
    <div><strong>99,99 %</strong><span>bacterii eliminate</span></div>
    <div><strong>0,01 µ</strong><span>precizia membranei</span></div>
    <div><strong>6.800 l</strong><span>cu un singur pai</span></div>
    <div><strong>∞</strong><span>fără termen de valabilitate</span></div>
  </div>
</div></section>

<section class="wst__s wst__s--bg"><div class="wst__v">
  <div class="wst__dva wst__dva--rev">
    <div class="wst__media"><img src="<?php echo $wst_i( 'noriks-straw-provjereno-u-laboratoriju.webp' ); ?>" alt="Două paie filtrante NORIKS AquaStraw" loading="eager" decoding="async"><span class="wst__znacka">Verificat</span></div>
    <div>
      <div class="wst__kicker">Nu este o copie ieftină</div>
      <h2 class="wst__h2">Fiecare pai, inspectat. <em>Fiecare afirmație, verificată.</em></h2>
      <p class="wst__p">Majoritatea „paielor de supraviețuire” sunt piese de fabrică netestate, care ajung din depozit direct la dumneavoastră. Ale noastre trec printr-o <strong>verificare în patru pași</strong> înainte să ajungă la apa familiei dumneavoastră.</p>
      <div class="wst__kar">
        <div class="wst__kk"><span class="wst__ik"><?php echo $wst_svg; ?><path d="M8 3h8l-1 4v3l3 9a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2l3-9V7z"/><path d="M7.5 14h9"/></svg></span><strong>Materiale prin care puteți bea</strong><p>Polipropilenă fără BPA, potrivită pentru contactul cu alimentele – același standard ca la filtrele IV și la accesoriile pentru hrănirea bebelușilor. Fără plastic necunoscut.</p></div>
        <div class="wst__kk"><span class="wst__ik"><?php echo $wst_svg; ?><path d="M9 3v6L4 19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2l-5-10V3"/><path d="M8 3h8"/><path d="M7 15h10"/></svg></span><strong>99,99% – verificat independent</strong><p>Laboratoare independente confirmă că fiecare lot elimină 99,99% din bacterii, protozoare și microplastice.</p></div>
        <div class="wst__kk"><span class="wst__ik"><?php echo $wst_svg; ?><circle cx="12" cy="13" r="7"/><path d="M12 13l3-3"/><path d="M9 3h6"/></svg></span><strong>Testat sub presiune</strong><p>Testare independentă a integrității membranei, a rezistenței garniturilor și a etanșeității.</p></div>
        <div class="wst__kk"><span class="wst__ik"><?php echo $wst_svg; ?><path d="M18.2 8.5a5 5 0 1 1 0 7c-2.3-2.3-4-7-6.2-7s-3.9 4.7-6.2 7a5 5 0 1 1 0-7"/></svg></span><strong>Nu expiră niciodată</strong><p>Multe filtre expiră în 3 până la 5 ani. Al nostru nu are termen de valabilitate dacă este păstrat uscat și ferit de îngheț.</p></div>
      </div>
    </div>
  </div>
</div></section>

<section class="wst__s"><div class="wst__v">
  <div class="wst__kicker wst__c">Comparație</div>
  <h2 class="wst__h2 wst__c">Echipament adevărat pentru situații de urgență <em>sau doar încă un lucru în sertar</em></h2>
  <p class="wst__p wst__c">Majoritatea paielor de supraviețuire sunt echipament de drumeție, făcut pentru o după-amiază de sâmbătă pe potecă – nu pentru ziua în care apa nu mai curge la robinet.</p>
  <div class="wst__tw">
    <table class="wst__tab">
      <thead><tr><th></th><th class="wst__mi">NORIKS AquaStraw</th><th>Alte paie</th></tr></thead>
      <tbody>
      <?php foreach ( $wst_tab as $r ) : ?>
        <tr><td><?php echo esc_html( $r[0] ); ?></td>
          <td class="wst__mi"><div class="wst__cel"><?php echo $wst_da; ?><span><strong><?php echo esc_html( $r[1] ); ?></strong><?php echo $r[2] ? '<small>' . esc_html( $r[2] ) . '</small>' : ''; ?></span></div></td>
          <td><div class="wst__cel"><?php echo $wst_ne; ?><span><strong><?php echo esc_html( $r[3] ); ?></strong><small><?php echo esc_html( $r[4] ); ?></small></span></div></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></section>

<section class="wst__s wst__s--bg"><div class="wst__v">
  <div class="wst__kicker wst__c">Din recenzii</div>
  <h2 class="wst__h2 wst__c">Ce spun <em>clienții noștri</em></h2>
  <p class="wst__c"><span class="wst__ocj"><strong>4,8</strong> <span class="wst__zv">★★★★★</span> 1.081 de recenzii de la familii care nu așteaptă următoarea criză</span></p>
  <div class="wst__mn">
    <div class="wst__mk"><span class="wst__nav">“</span><p>Este a doua mea comandă, acum am zece. Suficiente cât să împart cu familia și prietenii, dacă va fi vreodată nevoie.</p><div class="wst__mh"><span class="wst__av">T</span><div><strong>Marius P.</strong><span>client verificat</span></div><span class="wst__zv">★★★★★</span></div></div>
    <div class="wst__mk"><span class="wst__nav">“</span><p>Am încercat primul lot și funcționează excelent. Am comandat încă unul, pentru orice eventualitate.</p><div class="wst__mh"><span class="wst__av">G</span><div><strong>George B.</strong><span>client verificat</span></div><span class="wst__zv">★★★★★</span></div></div>
    <div class="wst__mk"><span class="wst__nav">“</span><p>A ajuns repede, iar produsul pare făcut cu grijă. Încă nu a trebuit să-l folosesc – și sper să nu fie nevoie.</p><div class="wst__mh"><span class="wst__av">J</span><div><strong>Sorin R.</strong><span>client verificat</span></div><span class="wst__zv">★★★★★</span></div></div>
  </div>
</div></section>

<section class="wst__s"><div class="wst__v">
  <div class="wst__jam">
    <div class="wst__jz"><span>30</span><small>ZILE</small></div>
    <div>
      <div class="wst__kicker">Garanția noastră</div>
      <h2 class="wst__h2">30 de zile <em>fără risc</em></h2>
      <p class="wst__p">Dacă NORIKS AquaStraw ajunge deteriorat, nu filtrează așa cum spunem sau primiți un produs greșit – îl reparăm, îl înlocuim sau vă returnăm banii în termen de 30 de zile de la livrare.</p>
      <ul class="wst__kv"><li>30 de zile pentru returnarea banilor</li><li>Plata ramburs – plătiți când sosește coletul</li><li>Livrare gratuită peste 350 lei</li></ul>
    </div>
  </div>
</div></section>

<section class="wst__s wst__s--bg"><div class="wst__v">
  <div class="wst__kicker wst__c">Familii reale</div>
  <h2 class="wst__h2 wst__c">Liniște adevărată <em>pentru toată familia</em></h2>
  <div class="wst__fm">
    <div class="wst__fk2"><div class="wst__ff"><img src="<?php echo $wst_i( 'noriks-straw-kupac-robert-v2.webp' ); ?>" alt="Clientul Robert ține în mână NORIKS AquaStraw" loading="eager" decoding="async"></div><div class="wst__ft"><span class="wst__zv">★★★★★</span><strong>Funcționează perfect</strong><p>Paiele sunt exact așa cum sunt descrise. Foarte simplu de folosit. Acum mă simt pregătit pentru situații de urgență, pentru că știu că pot bea apă curată.</p><span class="wst__ime">Robert T., Oradea</span></div></div>
    <div class="wst__fk2"><div class="wst__ff"><img src="<?php echo $wst_i( 'noriks-straw-kupac-lorena-v2.webp' ); ?>" alt="O clientă bea apă din râu prin NORIKS AquaStraw" loading="eager" decoding="async"></div><div class="wst__ft"><span class="wst__zv">★★★★★</span><strong>Am cumpărat pentru toată familia</strong><p>Au ajuns în stare bună, bine ambalate. Câteva i le-am dat surorii mele, câteva fiicei, pentru ea și pentru tatăl de care are grijă, și am și pentru fiul meu, când vine în vizită.</p><span class="wst__ime">Loredana N., Constanța</span></div></div>
    <div class="wst__fk2"><div class="wst__ff"><img src="<?php echo $wst_i( 'noriks-straw-kupac-karmen.webp' ); ?>" alt="Un bărbat bea dintr-un pârâu prin NORIKS AquaStraw" loading="eager" decoding="async"></div><div class="wst__ft"><span class="wst__zv">★★★★★</span><strong>L-a încercat fiul meu</strong><p>Tocmai plouase, așa că fiul meu s-a dus la o baltă, a luat apă și a băut – zice că funcționează excelent! Am 75 de ani, așa că îl cred pe cuvânt.</p><span class="wst__ime">Carmen A., Sibiu</span></div></div>
  </div>
</div></section>

<section class="wst__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS AquaStraw', 'barva' => '#bf4101' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wst{color:#231a14;font-family:inherit}
.wst__s{padding:72px 0;background:#fff}.wst__s.wst__s--bg{background:#fbf1ea}
.wst__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wst__c{text-align:center}
.wst__kicker{font-size:13px;letter-spacing:1.8px;text-transform:uppercase;color:#a63a03;margin:0 0 8px;font-weight:700}
.wst__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#bf4101;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px}
.wst__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#231a14}.wst__h2 em{font-style:italic;color:#bf4101}
.wst__p{font-size:15.5px;line-height:1.65;color:#4a3d34;margin:0 0 14px}
.wst__ik{width:50px;height:50px;border-radius:50%;background:#f8dfcf;color:#a63a03;display:flex;align-items:center;justify-content:center;flex:0 0 50px}
.wst__ugc{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-top:24px}
.wst__uk{border-radius:16px;overflow:hidden;aspect-ratio:9/16;background:#2a201a;box-shadow:0 10px 26px rgba(90,40,10,.16)}
.wst__uk video,.wst__media video{width:100%;height:100%;object-fit:cover;display:block}
.wst__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wst__dva--rev>div:first-child{order:2}
.wst__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(60,30,10,.16);aspect-ratio:4/5;background:#f3e6dc}
.wst__media--kv{aspect-ratio:1/1;background:#fff}
.wst__media img{width:100%;height:100%;object-fit:cover;display:block}
.wst__znacka{position:absolute;left:16px;top:16px;background:#bf4101;color:#fff;font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wst__faze{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:6px}
.wst__fk{display:flex;gap:12px;background:#fbf1ea;border-radius:14px;padding:16px}
.wst__fk strong{display:block;font-size:15px;margin-bottom:4px}.wst__fk p{margin:0;font-size:14px;line-height:1.5;color:#55473d}
.wst__fn{width:32px;height:32px;border-radius:50%;background:#bf4101;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 32px}
.wst__brojke{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:40px}
.wst__brojke>div{background:#fff;border-radius:16px;padding:22px 12px;text-align:center;box-shadow:0 8px 22px rgba(90,40,10,.10)}
.wst__brojke strong{display:block;font-size:34px;font-weight:800;color:#bf4101;line-height:1.1}.wst__brojke span{font-size:14px;color:#55473d}
.wst__kar{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:8px}
.wst__kk{background:#fff;border-radius:16px;padding:20px;box-shadow:0 8px 22px rgba(90,40,10,.09);transition:transform .2s,box-shadow .2s}
.wst__kk:hover,.wst__mk:hover,.wst__fk2:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(90,40,10,.15)}
.wst__kk strong{display:block;font-size:15.5px;margin:12px 0 6px}.wst__kk p{margin:0;font-size:14px;line-height:1.55;color:#55473d}
.wst__tw{overflow-x:auto;-webkit-overflow-scrolling:touch;margin-top:20px;border-radius:16px;box-shadow:0 8px 24px rgba(90,40,10,.10)}
.wst__tab{width:100%;border-collapse:collapse;background:#fff;min-width:620px}
.wst__tab th,.wst__tab td{padding:14px 16px;text-align:left;font-size:14.5px;border-bottom:1px solid #f1e3d8;vertical-align:middle}
.wst__tab th{font-weight:800;background:#fdf7f2}.wst__tab th.wst__mi{background:#bf4101;color:#fff}
.wst__tab td:first-child{font-weight:800;width:22%}
.wst__tab td.wst__mi{background:#fdf0e7}
.wst__tab tr:last-child td{border-bottom:0}
.wst__cel{display:flex;gap:10px;align-items:flex-start}.wst__cel strong{display:block;font-size:14.5px}.wst__cel small{display:block;font-size:13px;color:#6b5d53;margin-top:2px}
.wst__da,.wst__ne{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;flex:0 0 24px}
.wst__da{background:#bf4101;color:#fff}.wst__ne{background:#ece4de;color:#8a7b70}
.wst__ocj{display:inline-flex;align-items:center;gap:8px;background:#fff;border-radius:30px;padding:8px 18px;font-size:14.5px;box-shadow:0 4px 14px rgba(90,40,10,.08)}
.wst__ocj strong{font-size:22px}.wst__zv{color:#e0a33c;letter-spacing:2px;font-size:15px}
.wst__mn,.wst__fm{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:26px;align-items:stretch}
.wst__mk{background:#fff;border-radius:16px;padding:30px 26px 22px;box-shadow:0 8px 24px rgba(90,40,10,.10);display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
.wst__nav{font-size:56px;line-height:.6;color:#e8c3aa;font-weight:800;font-family:Georgia,serif}
.wst__mk p{margin:10px 0 18px;font-size:16px;line-height:1.6;color:#2f251e;flex:1}
.wst__mh{display:flex;align-items:center;gap:12px}
.wst__av{width:44px;height:44px;border-radius:50%;background:#bf4101;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 44px}
.wst__mh strong{display:block;font-size:15px}.wst__mh span{font-size:13px;color:#6b5d53}.wst__mh .wst__av{color:#fff;font-size:17px}.wst__mh .wst__zv{margin-left:auto;font-size:13px;color:#e0a33c}
.wst__jam{display:grid;grid-template-columns:320px 1fr;gap:56px;align-items:center}
.wst__jz{width:280px;height:280px;border-radius:50%;background:radial-gradient(circle at 35% 30%,#e0651f,#a63a03);color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;box-shadow:0 18px 40px rgba(166,58,3,.30),inset 0 0 0 10px rgba(255,255,255,.18);margin:0 auto}
.wst__jz span{font-size:110px;font-weight:800;line-height:1}.wst__jz small{font-size:24px;font-weight:800;letter-spacing:6px}
.wst__kv{list-style:none;margin:4px 0 0;padding:0}.wst__kv li{position:relative;padding-left:30px;margin:0 0 10px;font-size:15px;line-height:1.5;list-style:none}
.wst__kv li::before{content:"\2713";position:absolute;left:0;top:1px;width:20px;height:20px;border-radius:50%;background:#bf4101;color:#fff;font-size:12px;display:flex;align-items:center;justify-content:center}
.wst__fk2{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(90,40,10,.10);display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
.wst__ff{aspect-ratio:4/3;overflow:hidden}.wst__ff img{width:100%;height:100%;object-fit:cover;display:block}
.wst__ft{padding:20px 22px 22px;display:flex;flex-direction:column;flex:1}
.wst__ft strong{font-size:17px;margin:6px 0 6px}.wst__ft p{margin:0 0 14px;font-size:15px;line-height:1.55;color:#3d3129;flex:1}
.wst__ime{font-size:13.5px;font-weight:700;color:#7a685b}
@media (max-width:1024px){.wst__ugc{grid-template-columns:repeat(3,1fr)}}
@media (max-width:767px){
  .wst__s{padding:48px 0}.wst__v{padding:0 16px}
  .wst__ugc{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:12px;padding-bottom:8px;-webkit-overflow-scrolling:touch}
  .wst__uk{flex:0 0 62%;scroll-snap-align:start}
  .wst__dva,.wst__jam{grid-template-columns:1fr;gap:26px}.wst__dva--rev>div:first-child{order:0}
  .wst__faze,.wst__kar{grid-template-columns:1fr}
  .wst__brojke{grid-template-columns:repeat(2,1fr);gap:10px;margin-top:28px}.wst__brojke strong{font-size:28px}
  .wst__mn,.wst__fm{grid-template-columns:1fr;gap:14px}
  .wst__jz{width:200px;height:200px}.wst__jz span{font-size:78px}.wst__jz small{font-size:18px}
}
</style>
