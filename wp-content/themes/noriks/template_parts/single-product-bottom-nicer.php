
<?php
/* Bunion / ortopas / fisiorest: dedicate why-secțiuni (fără return — apoi
   rulează sistemul comun de recenzii). Restul produselor rămân neatinse. */
if ( function_exists( 'noriks_is_type' ) ) {
    if ( noriks_is_type( 'bunion' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bunion' );
    } elseif ( noriks_is_type( 'ortopas' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopas' );
    } elseif ( noriks_is_type( 'fisiorest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-fisiorest' );
    } elseif ( noriks_is_type( 'norikshers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-norikshers' );
    } elseif ( noriks_is_type( 'kompresijske-nogavice' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompresijske' );
    } elseif ( noriks_is_type( 'leakboxers' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leakboxers' );
    } elseif ( noriks_is_type( 'kompresijske-majice' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompresijske-majice' );
    } elseif ( noriks_is_type( 'kneefix' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneefix' );
    } elseif ( noriks_is_type( 'controlpro' ) ) {
        get_template_part( 'template_parts/product-bottom/why-controlpro' );
    } elseif ( noriks_is_type( 'kidsnest' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kidsnest' );
    } elseif ( noriks_is_type( 'ortopedski-jastuk' ) ) {
        get_template_part( 'template_parts/product-bottom/why-ortopedski-jastuk' );
    } elseif ( noriks_is_type( 'cloath' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloath' );
    } elseif ( noriks_is_type( 'cloud' ) ) {
        get_template_part( 'template_parts/product-bottom/why-cloud' );
    } elseif ( noriks_is_type( 'hyd' ) ) {
        get_template_part( 'template_parts/product-bottom/why-hyd' );
    } elseif ( noriks_is_type( 'snug' ) ) {
        get_template_part( 'template_parts/product-bottom/why-snug' );
    } elseif ( noriks_is_type( 'kompwom' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kompwom' );
    } elseif ( noriks_is_type( 'bowl' ) ) {
        get_template_part( 'template_parts/product-bottom/why-bowl' );
    } elseif ( noriks_is_type( 'mamabelt' ) ) {
        get_template_part( 'template_parts/product-bottom/why-mamabelt' );
    } elseif ( noriks_is_type( 'winecooler' ) ) {
        get_template_part( 'template_parts/product-bottom/why-winecooler' );
    } elseif ( noriks_is_type( 'pal' ) ) {
        get_template_part( 'template_parts/product-bottom/why-pal' );
    } elseif ( noriks_is_type( 'red' ) ) {
        get_template_part( 'template_parts/product-bottom/why-red' );
    } elseif ( noriks_is_type( 'kneeheat' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneeheat' );
    } elseif ( noriks_is_type( 'slabproof' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slabproof' );
    } elseif ( noriks_is_type( 'tradesman' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tradesman' );
    } elseif ( noriks_is_type( 'shiftclog' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shiftclog' );
    } elseif ( noriks_is_type( 'shapeshorts' ) ) {
        get_template_part( 'template_parts/product-bottom/why-shapeshorts' );
    } elseif ( noriks_is_type( 'tank' ) ) {
        get_template_part( 'template_parts/product-bottom/why-tank' );
    } elseif ( noriks_is_type( 'utilitypants' ) ) {
        get_template_part( 'template_parts/product-bottom/why-utilitypants' );
    } elseif ( noriks_is_type( 'puretitan' ) ) {
        get_template_part( 'template_parts/product-bottom/why-puretitan' );
    } elseif ( noriks_is_type( 'gordura' ) ) {
        get_template_part( 'template_parts/product-bottom/why-gordura' );
    } elseif ( noriks_is_type( 'leash' ) ) {
        get_template_part( 'template_parts/product-bottom/why-leash' );
    } elseif ( noriks_is_type( 'kneesleeve' ) ) {
        get_template_part( 'template_parts/product-bottom/why-kneesleeve' );
    } elseif ( noriks_is_type( 'grandpa' ) ) {
        get_template_part( 'template_parts/product-bottom/why-grandpa' );
    } elseif ( noriks_is_type( 'straw' ) ) {
        get_template_part( 'template_parts/product-bottom/why-straw' );
    } elseif ( noriks_is_type( 'slim' ) ) {
        get_template_part( 'template_parts/product-bottom/why-slim' );
    }
}
?>
<?php
if (  has_term( array( 'pachete-starter','orto-starter' ), 'product_cat', get_the_id() )  )   :
?>



<section  class="why-section">
  <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
          <img style="" src="https://noriks.com/ro/wp-content/uploads/2026/04/ro.jpg">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
DE CE ALEG OAMENII PACHETUL STARTER?
      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p  style="    font-style: italic;
    line-height: 1.2;"  ><strong>„L-am luat pentru că nu eram sigur dacă mi se va potrivi.”



</strong><span style="font-weight:normal;">Marko - Zagreb</span></p>
        <p class="description">Mulți clienți încep cu pachetul de început pentru că vor să vadă mai întâi cum se potrivește NORIKS și cum se poartă. Un tricou și o pereche de boxeri sunt suficiente pentru a lua o decizie fără o investiție mare.



</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p  style="    font-style: italic;
    line-height: 1.2;" ><strong>„După prima purtare, am comandat imediat mai multe.”



</strong><span style="font-weight:normal;">Pavle - Split</span></p>
        <p class="description">Peste 95% dintre clienți comandă din nou după ce au terminat pachetul de început. Nu pentru că ar fi plănuit, ci pentru că simt diferența de potrivire, confort și calitate chiar în prima zi.

</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p  style="    font-style: italic;
    line-height: 1.2;"  ><strong>„Materialul și croiala m-au convins.”



</strong><span style="font-weight:normal;">Ante - Pula</span></p>
        <p class="description">Tricourile și boxerii sunt moi, ușori și delicate cu pielea. Pachetul de început este cel mai frecvent motiv pentru care NORIKS devine rapid parte din garderoba ta de zi cu zi.



</p>
      </div>
    </div>

  </div>
</section>



<section style="background: white;" class="why-section">
   <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
           <img style="" src="https://noriks.com/ro/wp-content/uploads/2026/04/ro1.jpg">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
O COMBINAȚIE CARE POATE FI PURTATĂ ÎN FIECARE ZI

      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Conceput pentru confort pe tot parcursul zilei


</strong></p>
        <p class="description">Tricoul și pantalonii scurți boxer sunt concepuți pentru a fi purtați de dimineața până seara, fără ajustări sau disconfort. Totul rămâne la locul lui, nu este constrângător și permite mișcarea liberă pe tot parcursul zilei.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>O croială care se potrivește corpului


</strong></p>
        <p class="description">Croiala tricoului pune în valoare partea superioară a corpului, în timp ce boxerii oferă suficient spațiu și stabilitate fără a ridica greutăți. Rezultatul este o senzație de siguranță, relaxare și un aspect îngrijit în orice situație.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Calitate pe care o simți imediat


</strong></p>
        <p class="description">Materialele sunt moi, respirabile și confortabile pe piele, fără a-și pierde forma după spălare. Este clar de la prima purtare de ce această combinație devine rapid parte din garderoba ta de zi cu zi.


</p>
      </div>
    </div>

  </div>
</section>






<section class="why-section">
   <div style="max-width: 1440px;" class="container why-container">

    <!-- Left Video -->
    <div class="why-col">
      <div class="video-wrapper">
          <img style="" src="https://noriks.com/ro/wp-content/uploads/2026/04/ro3.jpg">
      </div>
    </div>

    <!-- Right Content -->
    <div class="why-col why-content">
      <h2 style="color: #222; text-align:left; margin-left: 20px; font-family: 'Barlow', sans-serif; color:#222223;">
CEL MAI UȘOR ȘI MAI SIGUR ÎNCEPUT
      </h2>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Najmanji mogući rizik


</strong></p>
        <p class="description">Pentru că îți permite să cunoști calitatea fără o investiție mare.

În loc să cumperi multe în avans, iei un tricou și o pereche de boxeri — suficient cât să vezi cum se potrivesc, cum se poartă și cum se simte materialul.

</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>Conceput pentru primul pas

</strong></p>
        <p class="description">Pachetul de început este conceput ca o primă experiență, nu ca stoc.
Este disponibil o singură dată per client și la un preț special, astfel încât decizia să fie simplă și fără gândire.


</p>
      </div>

      <div style="margin-left: 20px;" class="why-point">
        <p><strong>O experiență recurentă

</strong></p>
        <p class="description">Majoritatea bărbaților continuă apoi cu NORIKS pentru că înțeleg diferența de potrivire, confort și calitate.

Dar primul pas este acesta - cel mai mic risc, cea mai curată impresie.

</p>
      </div>
    </div>

  </div>
</section>



<?php endif; ?>







<?php 
if (  has_term( array( 'majice', 'orto-majice', 'orto-majica-darila' ), 'product_cat', get_the_id() )  ||  has_term( 'black-friday', 'product_cat', get_the_id() )) : 
?>
    <?php // Nove sekcije (2026-10-28); pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-majice.php'; ?>
<?php endif; ?>







<!-- here we include new file BOXERIRICE-->

<?php if ( has_term( array( 'boxeri', 'bokserice-sastavi-paket',  'orto-bokserice' ), 'product_cat', get_the_ID() )  && !has_term( 'black-friday', 'product_cat', get_the_ID() ) ): ?>
    <?php // Nove sekcije (2026-10-28); pogoj ostaja nespremenjen.
    include get_template_directory() . '/template_parts/product-bottom/why-bokserice.php'; ?>
<?php endif; ?>

<!-- end BOXERICE -->






<style>
    .most-popular {
    
        padding-top: 20px;
    
    }
</style>










<!--  BOXERICE stylee -->



















  
  
  <style>
      
      .comparison-section-gray  {
         border-radius: 5px;
        }
              
      .comparison-intro-gray  {
           margin-bottom: 0;
        }
      
  </style>
  <div  style="background: #f9f9f9; padding-top: 30px;" >
<section style="background: #f9f9f9; max-width: 1440px;" class="comparison-section comparison-section-gray">
    <div style="background: #f9f9f9;padding: 0;padding-left: 10px;
    padding-right: 10px;" class="comparison-intro comparison-intro-gray ">
      <!--<h4 style="" class="highlight"><?php echo get_field("singlepp_content_standard_reviews_t1","options"); ?></h4>-->
      <h1 style="color:black;     margin-bottom: 4px;">

          <?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Nu sunteți singura care s-a săturat de bretele care intră în umeri.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Nu sunteți singurul care are nevoie de pantaloni de lucru care rezistă toată ziua.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Nu doar dumneavoastră v-ați săturat să frecați mâncarea arsă și să cumpărați o tigaie nouă la fiecare doi ani.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Nu sunteți singura care caută un body care nu se vede sub haine.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Nu sunteți singurii cărora le este frig pe pârtie – și cărora le place o glumă bună.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Nu sunteți singurii care nu știu ce ar bea dacă la robinet n-ar mai curge apă curată.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Nu doar dumneavoastră v-a căzut telefonul, l-ați uitat pe masă sau v-a dispărut în aglomerație.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Nu doar dumneavoastră vă doriți mai multă stabilitate în genunchi la antrenament.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Nu doar ție îți stau prost cămașa și tricoul din cauza burții.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Nu sunteți singurii cărora le ard tălpile după o tură lungă.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Nu sunteți singura care caută o linie netedă sub haine.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Nu sunteți singurul ale cărui picioare abia așteaptă odihna după o tură întreagă în bocanci.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Nu sunteți singurii cărora le ard tălpile după o tură întreagă în picioare.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>

          

          Nu ești singurul care caută șosete compresive perfecte.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bokserice') ): ?>

          

          Nu ești singurul care caută boxeri perfecți.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>

          Nu ești singur în lupta cu tensiunea din gât.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>

          Nu ești singur în lupta cu durerile cauzate de halux.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>

          Nu ești singur în lupta cu durerile de spate.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>

          Nu ești singură în căutarea unei pieli vizibil mai netede și mai ferme.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>

          Nu ești singur în căutarea unei protecții de încredere împotriva scurgerilor de urină.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>

          Nu ești singur în căutarea unei siluete mai definite și a unei posturi mai bune.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Nu sunteți singurul căruia exercițiile Kegel nu i-au adus rezultate.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>

           Nu sunteți singurul care caută un genunchi mai stabil.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ): ?>Mii de bărbați folosesc deja NORIKS ControlPro — rezistență reală în locul strângerii în gol.
          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix') ): ?>Mii de clienți poartă deja orteza NORIKS KneeFix pentru un genunchi mai stabil – pe scări, la plimbare și în timpul statului prelungit în picioare.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>

          Nu sunteți singurii în căutarea unui somn liniștit pentru copilul dumneavoastră.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>

          Nu ești singur în căutarea unui stat pe scaun fără durere.

          <?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>

          Nu sunteți singurul căruia vinul din pahar i se încălzește prea repede.

          <?php elseif ( !has_term( array( 'bokserice', 'bokserice-sastavi-paket' ), 'product_cat', get_the_ID() ) ): ?>

          <?php echo get_field("singlepp_content_standard_reviews_t2","options"); ?>

          <?php else: ?>

          Nisi sam u potrazi za savršenim boksericama.

          <?php endif; ?>


          </h1>
    <p class="note" style="color: black; margin-top: 0px; margin-bottom: 5px;"><?php if ( function_exists('noriks_is_type') && noriks_is_type('tank') ): ?>Mii de femei poartă deja maioul NORIKS Comfort – sutien încorporat fără sârmă, bretele late și moi și fără linii de sutien.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ): ?>Mii de meseriași poartă deja NORIKS UtilityPants – elastici în 4 direcții, impermeabili și cu 10 buzunare pentru toată ziua de lucru.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ): ?>Mii de clienți gătesc deja în tigaia NORIKS PureTitan – titan 100 % pur, fără strat antiaderent, cu o suprafață forjată pe care mâncarea nu se lipește.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ): ?>Mii de cliente poartă deja NORIKS ShapeBody sub hainele de zi cu zi.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ): ?>Mii de schiori poartă deja cagula NORIKS Grandpa – fleece la interior, ochelari neaburiți și o față după care toată lumea întoarce capul de două ori.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ): ?>Mii de familii au deja paiul filtrant NORIKS în sertar, în mașină și în rucsac – filtrează până la 0,01 microni, fără curent și fără termen de valabilitate.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ): ?>Mii de clienți poartă deja NORIKS Leash – telefonul rămâne prins de dumneavoastră, în oraș, la concert și pe apă.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ): ?>Mii de sportivi se antrenează deja cu genunchierele NORIKS KneeSleeve – compresie țintită, silicon antialunecare și tricot respirabil.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ): ?>Mii de bărbați poartă deja NORIKS ShapeShorts – boxeri de compresie cu talie înaltă pentru o burtă mai plată sub haine.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ): ?>Mii de clienți poartă deja saboții NORIKS ShiftClog – ușori, cu talpă moale și partea din față lată.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ): ?>Mii de femei poartă deja NORIKS Slim – lenjerie modelatoare care netezește silueta și rămâne la locul ei.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ): ?>Mii de muncitori lucrează deja în șosetele NORIKS Tradesman – pernuță moale, călcâi întărit și bandă pentru arcadă.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ): ?>Mii de meseriași lucrează deja în șosetele NORIKS SlabProof – amortizare pe zone acolo unde pasul lovește cel mai tare, călcâi și degete întărite și picioare uscate toată tura.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ): ?>Mii de bărbați poartă deja șosetele compresive NORIKS pentru picioare mai ușoare și mai puțin obosite – la muncă, în călătorii și la antrenament.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bokserice') ): ?>Mii de bărbați poartă deja boxerii NORIKS – confort care ține toată ziua.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') ): ?>Mii de oameni folosesc deja NORIKS NeckRelax pentru mai puțină durere și tensiune în gât – tracțiune, vibrație și căldură într-un singur dispozitiv.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('bunion') ): ?>Mii de oameni folosesc deja corectorul de halux NORIKS pentru mai puțină durere și o poziție mai corectă a degetului mare – acasă, la TV sau în timpul somnului.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopas') ): ?>Mii de oameni poartă deja centura ortopedică NORIKS pentru mai puțină durere și un spate mai stabil – la muncă, la ridicat greutăți și la statul îndelungat pe scaun.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('norikshers') ): ?>Mii de femei folosesc deja benzile din silicon cu colagen NORIKS Hers pentru vizibil mai puține riduri și linii fine – simplu, în timp ce dorm.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') ): ?>Mii de bărbați poartă deja boxerii absorbanți NORIKS pentru uscăciune și încredere în sine – fără absorbante și fără scutece.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') ): ?>Mii de bărbați poartă deja tricoul compresiv NORIKS pentru un abdomen netezit, o postură mai bună și mai multă încredere.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') ): ?>Mii de părinți au înlocuit deja perna obișnuită cu NORIKS KidsNest – nopți mai liniștite, respirație pe nas și un somn cu adevărat odihnitor.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') ): ?>Mii de clienți folosesc deja perna ortopedică NORIKS ErgoSit pentru un stat pe scaun fără dureri de coccis, de spate și de șolduri – în mașină, la birou și acasă.<?php elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ): ?>Mii de oameni își răcesc deja vinul cu NORIKS WineCooler – o tijă din oțel inoxidabil cu turnător, fără frapieră cu gheață și fără vin diluat.<?php else: ?><?php echo get_field("singlepp_content_standard_reviews_t3","options"); ?><?php endif; ?></p>
    </div>
  </section>
  </div>
  
  
  <style>
      @media (max-width: 768px) {
          
          .basic-reviews-section  {
               padding-left: 0px;
               padding-right: 0px;
            }
            .review .content {
                font-size: 13px;
            }
            .review .info {
                font-size: 13px;
                line-height: 1.3;
            }
            .review {
  
                padding-bottom: 15px;
                margin-bottom: 16px;

            }
      }
  </style>
  
  
  <style>
.loader {
  border: 4px solid #f3f3f3;
  border-top: 4px solid #f5a623;
  border-radius: 50%;
  width: 30px;
  height: 30px;
  animation: spin 0.8s linear infinite;
  margin: 0 auto;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.extra-review-group {
  opacity: 0;
  transition: opacity 0.5s ease;
}

.extra-review-group.show {
  opacity: 1;
}
</style>







<?php 
  // ===== CONFIG: LANGUAGE & DATA =====
  $reviews_language = get_field("webshop_language", "options");
  if (!$reviews_language) { $reviews_language = "EN"; }

  // Detect if current product belongs to bokserice group
  $current_product_id = (function_exists('is_product') && is_product()) ? get_queried_object_id() : get_the_id();
  $is_bokserice_page = ( function_exists('noriks_is_type') && noriks_is_type('bokserice') );
  $is_ortopas_page    = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $current_product_id) );
  $is_bunion_page     = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $current_product_id) );
  $is_fisiorest_page  = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $current_product_id) );
  $is_norikshers_review_page = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $current_product_id) );
  $is_leakboxers_page = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $current_product_id) );
  $is_kompmajice_page = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $current_product_id) );
  $is_kidsnest_page   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $current_product_id) );
  $is_kneefix_page    = ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $current_product_id) );
  $is_jastuk_page     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $current_product_id) );

  // Fallback product name shown in review cards.
  $rv_fallback_title = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ) ? 'Șosete compresive NORIKS'
                     : ( $is_ortopas_page ? 'Centură ortopedică NORIKS'
                     : ( $is_bunion_page ? 'Corector monturi NORIKS'
                     : ( $is_fisiorest_page ? 'NORIKS NeckRelax'
                     : ( $is_kneefix_page ? 'Orteză pentru genunchi NORIKS KneeFix'
                     : ( $is_kidsnest_page ? 'Perna NORIKS KidsNest'
                     : ( $is_jastuk_page ? 'Perna ortopedică NORIKS ErgoSit'
                     : ( $is_leakboxers_page ? 'Boxeri absorbanți NORIKS'
                     : ( $is_kompmajice_page ? 'Tricou compresiv NORIKS FIT'
                     : ( $is_norikshers_review_page ? 'NORIKS HERS' : 'Un tricou gri' ) ) ) ) ) ) ) ) );
  if ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) { $rv_fallback_title = 'NORIKS ControlPro antrenor planșeu pelvin'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) { $rv_fallback_title = 'NORIKS HYD'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) { $rv_fallback_title = 'NORIKS Cloud'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) { $rv_fallback_title = 'NORIKS DuoDry'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) { $rv_fallback_title = 'NORIKS Snug pernă pentru tot corpul'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) { $rv_fallback_title = 'NORIKS FIT Woman tricou modelator'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('pal') ) { $rv_fallback_title = 'NORIKS Pal baston de mers'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) { $rv_fallback_title = 'NORIKS Bowl bol ortopedic pentru câini'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) { $rv_fallback_title = 'NORIKS MamaBelt | Centură de siguranță pentru gravide'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) { $rv_fallback_title = 'NORIKS WineCooler răcitor de vin'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('red') ) { $rv_fallback_title = 'NORIKS RedRelief terapie cu lumină roșie'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) { $rv_fallback_title = 'NORIKS KneeHeat dispozitiv de încălzire și masaj pentru genunchi'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) { $rv_fallback_title = 'NORIKS SlabProof™ Șosete de Lucru'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) { $rv_fallback_title = 'Șosete de lucru NORIKS Tradesman'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) { $rv_fallback_title = 'NORIKS ShiftClog | Saboți de lucru cu talpă moale'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) { $rv_fallback_title = 'NORIKS ShapeShorts | Boxeri de compresie cu talie înaltă pentru bărbați'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('tank') ) { $rv_fallback_title = 'NORIKS Comfort | Maiou cu sutien încorporat'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) { $rv_fallback_title = 'NORIKS UtilityPants | Pantaloni de lucru elastici și impermeabili cu 10 buzunare'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) { $rv_fallback_title = 'NORIKS PureTitan | Tigaie din titan 100 % pur'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) { $rv_fallback_title = 'NORIKS ShapeBody | Body modelator'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('leash') ) { $rv_fallback_title = 'NORIKS Leash | Șnur de siguranță retractabil pentru telefon, cu cablu din oțel'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) { $rv_fallback_title = 'NORIKS KneeSleeve | Genunchiere de compresie pentru genunchi și picioare (pereche)'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) { $rv_fallback_title = 'NORIKS Grandpa | cagulă de schi cu față realistă'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('straw') ) { $rv_fallback_title = 'NORIKS AquaStraw | Pai filtrant de apă pentru situații de urgență, cu kit de filtrare'; }
  if ( function_exists('noriks_is_type') && noriks_is_type('slim') ) { $rv_fallback_title = 'NORIKS Slim chiloți modelatori'; }

  // Include review pools (own pool per product group)
if ( function_exists('noriks_is_type') && noriks_is_type('snug') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_snug.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('kompwom') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_kompwom.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('bowl') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_bowl.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_mamabelt.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('winecooler') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_winecooler.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('pal') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_pal.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('red') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_red.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_kneeheat.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('slabproof') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_slabproof.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tradesman') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_tradesman.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_shiftclog.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_shapeshorts.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('tank') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_tank.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_utilitypants.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('puretitan') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_puretitan.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('gordura') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_gordura.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('leash') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_leash.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_kneesleeve.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('grandpa') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_grandpa.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('straw') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_straw.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('slim') ) {
  include get_stylesheet_directory() . '/auto_reviews/RO_slim.php';
} else
if ( function_exists('noriks_is_type') && noriks_is_type('hyd') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_hyd.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('cloud') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_cloud.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('cloath') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_cloath.php';
} elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro') ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_controlpro.php';
  } elseif ( $is_kneefix_page ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_kneefix.php';
  } elseif ( $is_kidsnest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_kidsnest.php';
  } elseif ( $is_jastuk_page ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_ortopedski_jastuk.php';
  } elseif ( $is_leakboxers_page ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_leakboxers.php';
  } elseif ( $is_kompmajice_page ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_kompresijske-majice.php';
  } elseif ( $is_norikshers_review_page ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_norikshers.php';
  } elseif ( $is_fisiorest_page ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_fisiorest.php';
  } elseif ( $is_bunion_page ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_bunion.php';
  } elseif ( $is_ortopas_page ) {
    include get_stylesheet_directory() . '/auto_reviews/RO_ortopas.php';
  } elseif ( ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice') ) ) {
      include get_stylesheet_directory() . '/auto_reviews/RO_nogavice.php';
  } elseif ( ! $is_bokserice_page )  {
    include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'.php';
  } else {
    include get_stylesheet_directory() . '/auto_reviews/' . $reviews_language . '_bokserice.php';
  }

  include get_stylesheet_directory() . '/auto_reviews/'.$reviews_language.'-2.php';

  // Ensure arrays exist
  $auto_reviews_en   = is_array($auto_reviews_en)   ? $auto_reviews_en   : [];
  $auto_reviews_ship = isset($auto_reviews_ship) && is_array($auto_reviews_ship) ? $auto_reviews_ship : [];

  // ===== HELPERS: STABLE DAILY RANDOMIZATION =====

  /**
   * Get WP/Woo timezone (fallback Europe/Ljubljana).
   */
  function reviews_wp_tz(): DateTimeZone {
    $tz_string = function_exists('wp_timezone_string') ? wp_timezone_string() : (get_option('timezone_string') ?: 'Europe/Ljubljana');
    return new DateTimeZone($tz_string ?: 'Europe/Ljubljana');
  }

  /**
   * Deterministic "random" integer in [0, $mod-1] from a seed string.
   */
  function stable_mod_index(string $seed, int $mod): int {
    if ($mod <= 0) return 0;
    $h = substr(sha1($seed), 0, 8); // 32-bit slice
    $n = hexdec($h);
    return (int) ($n % $mod);
  }

  /**
   * Deterministic shuffle based on a seed string. (Stable for a given seed.)
   */
  function shuffle_with_seed(array $arr, string $seed): array {
    if (empty($arr)) return $arr;
    $keys = array_keys($arr);
    usort($keys, function($a, $b) use ($seed) {
      $ha = sha1($seed . ':' . $a);
      $hb = sha1($seed . ':' . $b);
      return strcmp($ha, $hb);
    });
    $out = [];
    foreach ($keys as $k) { $out[] = $arr[$k]; }
    return $out;
  }

  /**
   * Build/caches a pool of products: [['title'=>..., 'url'=>...], ...]
   */
  function get_wc_product_pool(
      $transient_key = 'reviews_product_pool_cache_v4',
      $ttl = 12 * HOUR_IN_SECONDS
  ) {
      if ( ! function_exists( 'wc_get_products' ) ) {
          return [];
      }

      $product_id = 0;
      if ( function_exists( 'is_product' ) && is_product() ) {
          $product_id = get_queried_object_id();
      }

      $is_bokserice = false;
      $is_ortopas   = false;
      $is_bunion    = false;
      $is_fisiorest = false;
      $is_norikshers = false;
      $is_kidsnest  = false;
      $is_jastuk    = false;
      $is_nogavice = false;
      if ( $product_id ) {
          $is_bokserice = ( function_exists('noriks_is_type') && noriks_is_type('bokserice', $product_id) );
          $is_ortopas   = ( function_exists('noriks_is_type') && noriks_is_type('ortopas', $product_id) );
          $is_bunion    = ( function_exists('noriks_is_type') && noriks_is_type('bunion', $product_id) );
          $is_fisiorest = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest', $product_id) );
          $is_norikshers = ( function_exists('noriks_is_type') && noriks_is_type('norikshers', $product_id) );
          $is_kidsnest  = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest', $product_id) );
          $is_jastuk    = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk', $product_id) );
          $is_nogavice = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-nogavice', $product_id) );
      }

      /* Kljuc se izpelje iz tipa izdelka — rocni seznam zastavic je zaostajal
         za vejami in je npr. KneeFixu stregel predpomnjeni bazen majic. */
      $noriks_key_type = 'all';
      if ( function_exists( 'noriks_is_type' ) ) {
          foreach ( array( 'kneefix', 'kidsnest', 'ortopedski-jastuk', 'leakboxers', 'kompresijske-majice', 'norikshers', 'fisiorest', 'bunion', 'ortopas', 'kompresijske-nogavice', 'nosilka', 'controlpro', 'dental', 'hairmagic', 'norikshersbrush', 'noriks-cards', 'cloath', 'bra', 'hyd', 'snore', 'cloud', 'bokserice' ) as $t ) {
              if ( noriks_is_type( $t, $product_id ) ) { $noriks_key_type = $t; break; }
          }
      }
      $cache_key = $transient_key . '_' . $noriks_key_type;

      if ( function_exists( 'get_transient' ) ) {
          $cached = get_transient( $cache_key );
          if ( ! empty( $cached ) && is_array( $cached ) ) {
              return $cached;
          }
      }

      $args = [
          'status'  => 'publish',
          'limit'   => -1,
          'return'  => 'ids',
          'orderby' => 'date',
          'order'   => 'DESC',
      ];

      if ( $is_kidsnest ) {
          $args['category'] = [ 'orto-kidsnest' ];
      } elseif ( $is_jastuk ) {
          $args['category'] = [ 'orto-ortopedski-jastuk' ];
      } elseif ( $is_norikshers ) {
          $args['category'] = [ 'orto-norikshers', 'orto-noriks-hers' ];
      } elseif ( $is_fisiorest ) {
          $args['category'] = [ 'orto-fisiorest' ];
      } elseif ( $is_bunion ) {
          $args['category'] = [ 'orto-bunion' ];
      } elseif ( $is_ortopas ) {
          $args['category'] = [ 'orto-ortopas' ];
      } elseif ( $is_bokserice ) {
          $args['category'] = [ 'bokserice' ];
      } elseif ( $is_nogavice ) {
        $args['category'] = [ 'orto-kompresijske-carape' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('kneefix', $product_id) ) {
        $args['category'] = [ 'orto-kneefix' ];
      } elseif ( function_exists('noriks_is_type') && noriks_is_type('controlpro', $product_id) ) {
        $args['category'] = [ 'orto-controlpro' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('leakboxers', $product_id) ) {
        $args['category'] = [ 'orto-leak-boxers', 'leak-boxers' ];
    } elseif ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice', $product_id) ) {
        $args['category'] = [ 'orto-kompresijske-majice', 'kompresijske-majice' ];
    } else {
          // Stranice majica: bazen SAMO iz kategorije majica (s podkategorijama).
          // Prije je uzimao sve osim bokserica, pa su recenzije o majicama
          // zavrsavale pod orto proizvodima (Cloth XXL, Cool Curl…).
          $args['category'] = [ 'tricouri' ];
      }

      $ids = wc_get_products( $args );

      $pool = [];
      if ( ! empty( $ids ) ) {
          foreach ( $ids as $pid ) {
              $title = get_the_title( $pid );
              $url   = get_permalink( $pid );
              if ( $title && $url ) {
                  $pool[] = [
                      'title' => $title,
                      'url'   => $url,
                  ];
              }
          }
      }

      if ( function_exists( 'set_transient' ) ) {
          set_transient( $cache_key, $pool, $ttl );
      }

      return $pool;
  }

  /**
   * Load avatar images from theme folder and return URLs.
   * Expected folders:
   *  - /auto_reviews/bokserice-slike/
   *  - /auto_reviews/majice-slike/
   */
  function get_review_avatar_pool(string $type = 'majice'): array {
    $type = ($type === 'boxeri' || $type === 'bokserice') ? 'bokserice' : 'majice';

    $dir_path = trailingslashit(get_stylesheet_directory()) . 'auto_reviews/' . $type . '-slike/';
    $dir_url  = trailingslashit(get_stylesheet_directory_uri()) . 'auto_reviews/' . $type . '-slike/';

    if ( ! is_dir($dir_path) ) return [];

    $files = glob($dir_path . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);
    if (empty($files)) return [];

    $urls = [];
    foreach ($files as $f) {
      $base = basename($f);
      if ($base && $base[0] !== '.') {
        $urls[] = $dir_url . rawurlencode($base);
      }
    }
    return $urls;
  }

  /**
   * Assign avatars (some real, some placeholder) deterministically per day + review index.
   * If real image is chosen, sets $r['avatar_url'].
   */
  function assign_avatars_stable(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $real_probability_percent = 60): array {
    $count = count($avatar_pool);
    foreach ($reviews as $i => &$r) {
      $r['avatar_url'] = '';

      if ($count <= 0) continue;

      $roll = stable_mod_index($daily_seed . ':avatar-roll:' . $context_seed . ':' . $i, 100);
      if ($roll < max(0, min(100, $real_probability_percent))) {
        $pick_i = stable_mod_index($daily_seed . ':avatar-pick:' . $context_seed . ':' . $i, $count);
        $r['avatar_url'] = $avatar_pool[$pick_i] ?? '';
      }
    }
    return $reviews;
  }
  
  
  
  /**
 * Avatar images rules:
 * - First $first_n reviews ALWAYS get an image (if available)
 * - Remaining images (unique) are placed randomly within reviews [$range_start .. $range_end]
 * - Each image can appear ONLY once
 * - Deterministic per day (stable daily seed)
 */
function assign_unique_avatars_first3_then_random_until30(
  array $reviews,
  array $avatar_pool,
  string $daily_seed,
  string $context_seed = 'product',
  int $first_n = 3,
  int $range_start = 3,   // 0-based index: review #4
  int $range_end = 30     // 1-based count: up to review #30 -> last index 29
): array {
  $total = count($reviews);
  if ($total <= 0) return $reviews;

  // Ensure key exists and default is placeholder
  foreach ($reviews as &$r) { $r['avatar_url'] = ''; }
  unset($r);

  if (empty($avatar_pool)) return $reviews;

  // Deterministic shuffle of images (stable per day)
  $pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);
  $pool_count = count($pool);

  // 1) First N reviews always get images (as many as available)
  $first_n = max(0, min($first_n, $total, $pool_count));
  for ($i = 0; $i < $first_n; $i++) {
    $reviews[$i]['avatar_url'] = $pool[$i] ?? '';
  }

  // If no more images left, finish
  if ($pool_count <= $first_n) return $reviews;

  // 2) Randomly place remaining images from review #4 to #30 (indexes 3..29)
  $last_index = min($total - 1, $range_end - 1);
  if ($last_index < $range_start) return $reviews;

  $eligible = range($range_start, $last_index);

  // Deterministic shuffle of eligible positions (stable per day)
  $eligible = shuffle_with_seed($eligible, 'avatar-positions:' . $daily_seed . ':' . $context_seed);

  $remaining_images = array_slice($pool, $first_n);
  $take = min(count($remaining_images), count($eligible));

  for ($j = 0; $j < $take; $j++) {
    $pos = $eligible[$j];
    $reviews[$pos]['avatar_url'] = $remaining_images[$j] ?? '';
  }

  return $reviews;
}
  
  
  
  /**
 * Assign avatars for first N reviews:
 * - Use each real image at most once (no repeats).
 * - Only apply to first $use_first_n reviews.
 * - After that (or if pool runs out), use placeholder (avatar_url = '').
 * Deterministic per day.
 */
function assign_unique_avatars_first_n(array $reviews, array $avatar_pool, string $daily_seed, string $context_seed = 'product', int $use_first_n = 10): array {
  $total = count($reviews);
  if ($total <= 0) return $reviews;

  // Ensure every review has the key
  foreach ($reviews as &$r) { $r['avatar_url'] = ''; }
  unset($r);

  if (empty($avatar_pool)) return $reviews;

  // Deterministic shuffled image order for the day + context
  $shuffled_pool = shuffle_with_seed($avatar_pool, 'avatar-pool:' . $daily_seed . ':' . $context_seed);

  // We can only place as many images as we have, and only in first N reviews
  $limit = min($use_first_n, $total, count($shuffled_pool));

  for ($i = 0; $i < $limit; $i++) {
    $reviews[$i]['avatar_url'] = $shuffled_pool[$i] ?? '';
  }

  return $reviews;
}

  /**
   * Assign a deterministic product (title+url) to each review for the day.
   * Stable per day AND per review index.
   */
  function assign_products_stable(array $reviews, array $product_pool, string $daily_seed): array {
    $count = count($product_pool);
    foreach ($reviews as $i => &$r) {
      if ($count > 0) {
        $pick = $product_pool[ stable_mod_index($daily_seed . ':prod:' . $i, $count) ];
        $r['product_title'] = $pick['title'];
        $r['product_url']   = $pick['url'];
      } else {
        $r['product_title'] = $r['product_title'] ?? '';
        $r['product_url']   = $r['product_url']   ?? '';
      }
    }
    return $reviews;
  }

  /**
   * Distribute review dates backward from today to a cutoff date (inclusive),
   * with a deterministic per-day count using the daily seed.
   */
  function assign_dates_stable(array $reviews, string $cutoff_date_string = '20.6.2025', int $min_per_day = 2, int $max_per_day = 9, string $display_format = 'j.n.Y'): array {
    if (empty($reviews)) return $reviews;

    $tz      = reviews_wp_tz();
    $today   = new DateTime('today', $tz);
     $today->modify('-7 days'); // newest review date = today - 7 days
    $cutoff  = DateTime::createFromFormat('j.n.Y', $cutoff_date_string, $tz) ?: new DateTime('20.6.2025', $tz);
    if ($cutoff > $today) $cutoff = clone $today;

    $daily_seed = $today->format('Y-m-d');
    $reviews    = shuffle_with_seed($reviews, 'reviews-order:' . $daily_seed);

    $total    = count($reviews);
    $assigned = 0;
    $day_off  = 0;

    while ($assigned < $total) {
      $date = (clone $today)->modify("-{$day_off} days");
      if ($date < $cutoff) $date = clone $cutoff;

      $span   = max(0, $max_per_day - $min_per_day);
      $add    = ($span > 0) ? (stable_mod_index('perday:'.$daily_seed.':'.$day_off, $span + 1)) : 0;
      $perday = $min_per_day + $add;

      $take = min($perday, $total - $assigned);
      for ($i = 0; $i < $take; $i++) {
        $reviews[$assigned]['assigned_date'] = $date->format($display_format);
        $assigned++;
      }

      $day_off++;
      if ($date == $cutoff && $assigned >= $total) break;
    }

    foreach ($reviews as &$r) {
      if (empty($r['assigned_date'])) $r['assigned_date'] = $cutoff->format($display_format);
    }
    return $reviews;
  }

  // ===== BUILD FOR TODAY =====
  $tz         = reviews_wp_tz();
  $today_obj  = new DateTime('today', $tz);
  $daily_seed = $today_obj->format('Y-m-d');

  // Avatar pools based on page category
  $avatar_type = $is_bokserice_page ? 'bokserice' : 'majice';
  // Belt + bunion + fisiorest + norikshers + leak boxers + kompresijske majice + kidsnest + ortopedski jastuk: text-only reviews (no avatar images).
  $noriks_no_photos = function_exists('noriks_is_type') && (
        noriks_is_type('kompresijske-nogavice') ||
        noriks_is_type('ortopas') ||
        noriks_is_type('bunion') ||
        noriks_is_type('fisiorest') ||
        noriks_is_type('kneefix') ||
        noriks_is_type('kidsnest') ||
        noriks_is_type('ortopedski-jastuk') ||
        noriks_is_type('leakboxers') ||
        noriks_is_type('kompresijske-majice') ||
        noriks_is_type('norikshers') ||
        noriks_is_type('nosilka') ||
        noriks_is_type('controlpro') ||
        noriks_is_type('dental') ||
        noriks_is_type('hairmagic') ||
        noriks_is_type('norikshersbrush') ||
        noriks_is_type('noriks-cards') ||
        noriks_is_type('cloath') ||
        noriks_is_type('bra') ||
        noriks_is_type('hyd') ||
        noriks_is_type('snore') ||
        noriks_is_type('cloud') ||
        noriks_is_type('snug') ||
        noriks_is_type('kompwom') ||
        ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) ||
        noriks_is_type('pal') ||
        noriks_is_type('red') ||
        noriks_is_type('kneeheat') ||
        noriks_is_type('slabproof') ||
        noriks_is_type('tradesman') ||
        noriks_is_type('shiftclog') ||
        noriks_is_type('shapeshorts') ||
        noriks_is_type('tank') ||
        noriks_is_type('utilitypants') ||
        noriks_is_type('puretitan') ||
        noriks_is_type('gordura') ||
        noriks_is_type('leash') ||
        noriks_is_type('grandpa') ||
        noriks_is_type('straw') ||
        noriks_is_type('kneesleeve') ||
        noriks_is_type('slim')
  );
  // fotografije osoba: samo na odjeci (majice, bokserice, kompleti), ne na ortopedskim pomagalima
  // MAJICE i BOKSERICE: recenzije BEZ fotografija - isti uvjet kao nove why sekcije.
  $noriks_no_photos = $noriks_no_photos
    || has_term( array( 'majice', 'orto-majice', 'orto-majica-darila' ), 'product_cat', get_the_ID() )
    || has_term( 'black-friday', 'product_cat', get_the_ID() )
    || has_term( array( 'boxeri', 'bokserice-sastavi-paket', 'orto-bokserice' ), 'product_cat', get_the_ID() );
  $avatar_pool = $noriks_no_photos ? array() : get_review_avatar_pool($avatar_type);

  // On single-product landing pages (leak boxers / kompresijske majice) the cards should
  // reference THIS product (via $rv_fallback_title), not random pool products.
    // Izdelki z lastnim imenom v karticah mnenj ne smejo dobiti nakljucnega izdelka iz kataloga.
  $rv_own_name = ( function_exists('noriks_is_type') && (
      noriks_is_type('cloud') || noriks_is_type('cloath') || noriks_is_type('hyd') || noriks_is_type('snug')
   || noriks_is_type('kompwom') || ( noriks_is_type('bowl') || noriks_is_type('winecooler') || noriks_is_type('mamabelt') ) || noriks_is_type('pal') || noriks_is_type('red') || noriks_is_type('kneeheat') || noriks_is_type('slabproof') || noriks_is_type('tradesman') || noriks_is_type('shiftclog') || noriks_is_type('shapeshorts') || noriks_is_type('tank') || noriks_is_type('utilitypants') || noriks_is_type('puretitan') || noriks_is_type('gordura') || noriks_is_type('leash') || noriks_is_type('kneesleeve') || noriks_is_type('grandpa') || noriks_is_type('straw') || noriks_is_type('slim')
   || noriks_is_type('controlpro') || noriks_is_type('kidsnest') || noriks_is_type('ortopedski-jastuk')
   || noriks_is_type('bunion') || noriks_is_type('fisiorest') || noriks_is_type('ortopas')
   || noriks_is_type('norikshers') || noriks_is_type('kompresijske-nogavice') ) );
  $product_pool = ( $is_leakboxers_page || $is_kompmajice_page || $is_kneefix_page || $rv_own_name ) ? array() : get_wc_product_pool();

  // 1) Stable daily shuffle of review pools
  $auto_reviews_en   = shuffle_with_seed($auto_reviews_en,   'pool-en:'   . $daily_seed);
  $auto_reviews_ship = shuffle_with_seed($auto_reviews_ship, 'pool-ship:' . $daily_seed);

  // 2) Stable product assignment for the day
  $auto_reviews_en   = assign_products_stable($auto_reviews_en,   $product_pool, $daily_seed);
  $auto_reviews_ship = assign_products_stable($auto_reviews_ship, $product_pool, $daily_seed);

  // 3) Deterministic date distribution back to cutoff 20.06.2025
  $auto_reviews_en   = assign_dates_stable($auto_reviews_en,   '20.6.2025', 2, 9, 'j.n.Y');
  $auto_reviews_ship = assign_dates_stable($auto_reviews_ship, '20.6.2025', 2, 9, 'j.n.Y');


  // 4) Deterministic avatars (some real, some placeholder)
$auto_reviews_en   = assign_unique_avatars_first3_then_random_until30($auto_reviews_en,   $avatar_pool, $daily_seed, 'product', 3, 3, 30);

$auto_reviews_ship = assign_unique_avatars_first_n($auto_reviews_ship, $avatar_pool, $daily_seed, 'shipping', 0);

  
  

  // ===== PAGINATION CHUNKS =====
  $initial_count = 18;   // show on load
  $load_count    = 9;    // per "load more"

  $initial_product   = array_slice($auto_reviews_en, 0, $initial_count);
  $remaining_product = array_slice($auto_reviews_en, $initial_count);
  $chunks_product    = array_chunk($remaining_product, $load_count);

  $initial_ship   = array_slice($auto_reviews_ship, 0, $initial_count);
  $remaining_ship = array_slice($auto_reviews_ship, $initial_count);
  $chunks_ship    = array_chunk($remaining_ship, $load_count);

  // Dynamic counts
  $prod_count = count($auto_reviews_en);
  $ship_count = count($auto_reviews_ship);
?>

<?php if ( $is_ortopas_page || $is_bunion_page || $is_fisiorest_page || $is_norikshers_review_page || $is_leakboxers_page || $is_kompmajice_page || $is_kidsnest_page || $is_jastuk_page || $is_kneefix_page ) : ?>
<style>/* belt + bunion + fisiorest + norikshers + leakboxers + kompmajice + kidsnest + jastuk: text-only reviews, no avatar */ #reviews-section .avatar { display: none !important; }</style>
<?php endif; ?>

<section id="reviews-section" class="basic-reviews-section" style="margin-bottom:40px!important;padding-bottom:40px!important;">
  <div class="container basic-reviews-section-container" style="width:100%;max-width:1440px;padding-top:20px!important;margin:0 auto;padding-left: 10px; padding-right: 10px;">

    <!-- Tabs -->
    <div class="reviews-tabs" style="display:flex;gap:18px;border-bottom:1px solid #cbc8c8;margin-bottom:18px;">
      <button type="button" class="reviews-tab is-active" data-tab="product"
        style="appearance:none;background:#00000008;border:1px solid #cbc8c8;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
        <?php echo esc_html__('Recenzii de produse', 'your-textdomain'); ?> (692)
      </button>
      <button type="button" class="reviews-tab" data-tab="shipping"
        style="appearance:none;background:transparent;border:1px solid transparent;border-bottom:0;padding:8px 14px;border-radius:0;font-weight:700;">
        <?php echo esc_html__('Recenzii  livrarea', 'your-textdomain'); ?> (389)
      </button>
    </div>

    <!-- PRODUCT GRID (default visible) -->
    <div class="reviews-grid" id="reviews-grid-product">
      <?php if (!empty($initial_product)) : foreach ($initial_product as $review) :
        $name  = $review['name'] ?? 'Anonymní';
        $text  = $review['text'] ?? '';
        $title = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
        $url   = !empty($review['product_url'])   ? $review['product_url']   : '#';
        $stars = '★★★★★';
        $date_display = $review['assigned_date'] ?? '';
        $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
      ?>
        <article class="review-card">
          <div class="card-top">
            <h3 class="product-title"><a href="<?php echo esc_url($url); ?>">
              <?php echo esc_html($title); ?>
            </a></h3>
            <div class="date">
              <?php echo esc_html($date_display); ?>
            </div>
          </div>
          <div class="stars"><?php echo $stars; ?></div>
          <div class="identity">
            <?php if ($avatar_url) : ?>
              <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
            <?php else : ?>
              <div class="avatar">👤</div>
            <?php endif; ?>
            <div class="name"><?php echo esc_html($name); ?></div>
            <span class="verified"><?php _e('Confirmat','your-textdomain'); ?></span>
          </div>
          <div class="content"><?php echo esc_html($text); ?></div>
        </article>
      <?php endforeach; endif; ?>
    </div>

    <!-- SHIPPING GRID (hidden initially) -->
    <div class="reviews-grid" id="reviews-grid-shipping" style="display:none;">
      <?php if (!empty($initial_ship)) : foreach ($initial_ship as $review) :
        $name  = $review['name'] ?? 'Anonymní';
        $text  = $review['text'] ?? '';
        $title = !empty($review['product_title']) ? $review['product_title'] : $rv_fallback_title;
        $url   = !empty($review['product_url'])   ? $review['product_url']   : '#';
        $stars = '★★★★★';
        $date_display = $review['assigned_date'] ?? '';
        $avatar_url   = !empty($review['avatar_url']) ? $review['avatar_url'] : '';
      ?>
        <article class="review-card">
          <div class="card-top">
            <h3 class="product-title">
              <a href="<?php echo esc_url($url); ?>">
                <?php echo esc_html($title); ?>
              </a>
            </h3>
            <div class="date">
              <?php echo esc_html($date_display); ?>
            </div>
          </div>
          <div class="stars"><?php echo $stars; ?></div>
          <div class="identity">
            <?php if ($avatar_url) : ?>
              <div class="avatar"><img src="<?php echo esc_url($avatar_url); ?>" alt="" loading="lazy" /></div>
            <?php else : ?>
              <div class="avatar">👤</div>
            <?php endif; ?>
            <div class="name"><?php echo esc_html($name); ?></div>
            <span class="verified"><?php _e('Confirmat','your-textdomain'); ?></span>
          </div>
          <?php if (!empty($review['headline'])) : ?>
            <div class="headline"><?php echo esc_html($review['headline']); ?></div>
          <?php endif; ?>
          <div class="content"><?php echo esc_html($text); ?></div>
        </article>
      <?php endforeach; endif; ?>
    </div>

  </div>

  <!-- Controls: one CTA row, reused per tab -->
  <div class="container basic-reviews-section-container" style="width:100%;max-width:1100px;margin-top:30px!important;margin:0 auto;">
    <div class="cta-button" style="background:transparent;padding:0;justify-content:left;">
      <a class="cta-button2 button button--xl"
         style="margin:0 auto;text-align:left;background:black;font-family:'Roboto',sans-serif;color:#fff;text-transform:none;font-size:15px;padding:10px 25px;"
         href="#"><?php echo get_field("singlepp_content_standard_reviews_seemore_button","options"); ?></a>
    </div>
    <div id="reviews-loading" style="display:none;text-align:center;padding:15px;">
      <div class="loader"></div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    // Data from PHP (already include product_title/product_url/assigned_date/avatar_url)
    const chunksProduct = <?php echo json_encode($chunks_product); ?>;
    const chunksShip    = <?php echo json_encode($chunks_ship); ?>;

    let nextProduct = 0;
    let nextShip    = 0;

    const tabs    = document.querySelectorAll('.reviews-tab');
    const gridP   = document.getElementById('reviews-grid-product');
    const gridS   = document.getElementById('reviews-grid-shipping');
    const seeMore = document.querySelector('.cta-button2');
    const loader  = document.getElementById('reviews-loading');

    let activeTab = 'product';

    function setTab(tab){
      activeTab = tab;
      tabs.forEach(t=>{
        if(t.dataset.tab === tab){ t.classList.add('is-active'); t.style.background='#00000008'; t.style.borderColor='#e6e6e6'; }
        else{ t.classList.remove('is-active'); t.style.background='transparent'; t.style.borderColor='transparent'; }
      });
      if(tab === 'product'){ gridP.style.display='grid'; gridS.style.display='none'; }
      else{ gridP.style.display='none'; gridS.style.display='grid'; }

      const moreAvail = tab === 'product'
        ? (nextProduct < (chunksProduct?.length || 0))
        : (nextShip < (chunksShip?.length || 0));
      if (seeMore) seeMore.style.display = moreAvail ? 'inline-block' : 'none';
    }

    setTab('product');
    tabs.forEach(btn => btn.addEventListener('click', ()=> setTab(btn.dataset.tab)));

    // Escape helper
    const esc = (str) => String(str ?? '').replace(/[&<>"']/g, s => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[s]));

    function avatarHtml(avatarUrl){
      if(avatarUrl){
        return `<div class="avatar"><img src="${esc(avatarUrl)}" alt="" loading="lazy" /></div>`;
      }
      return `<div class="avatar">👤</div>`;
    }

    // Append a chunk of cards into a grid
    function appendChunk(grid, chunk){
      chunk.forEach(function(review){
        const article = document.createElement('article');
        article.className = 'review-card is-new';

        const url       = review.product_url   || '#';
        const title     = review.product_title || '<?php echo esc_js($rv_fallback_title); ?>';
        const name      = review.name          || 'Anonymní';
        const text      = review.text          || '';
        const headline  = review.headline      || '';
        const date      = review.assigned_date || '';
        const avatarUrl = review.avatar_url    || '';

        article.innerHTML = `
          <div class="card-top">
            <h3 class="product-title"><a href="${esc(url)}">${esc(title)}</a></h3>
            <div class="date">${esc(date)}</div>
          </div>
          <div class="stars">★★★★★</div>
          <div class="identity">
            ${avatarHtml(avatarUrl)}
            <div class="name">${esc(name)}</div>
            <span class="verified"><?php _e('Confirmat','your-textdomain'); ?></span>
          </div>
          ${headline ? `<div class="headline">${esc(headline)}</div>` : ''}
          <div class="content">${esc(text)}</div>
        `;
        grid.appendChild(article);
      });
    }

    seeMore && seeMore.addEventListener('click', function(e){
      e.preventDefault();
      seeMore.style.display='none';
      loader.style.display='block';

      setTimeout(function(){
        if(activeTab === 'product' && nextProduct < (chunksProduct?.length || 0)){
          appendChunk(gridP, chunksProduct[nextProduct]);
          nextProduct++;
        }else if(activeTab === 'shipping' && nextShip < (chunksShip?.length || 0)){
          appendChunk(gridS, chunksShip[nextShip]);
          nextShip++;
        }
        loader.style.display='none';
        const moreAvail = activeTab === 'product'
          ? (nextProduct < (chunksProduct?.length || 0))
          : (nextShip < (chunksShip?.length || 0));
        if(moreAvail) seeMore.style.display='inline-block';
      }, 400);
    });
  });
</script>

<!-- new review styling -->
<style>
/* ===== Reviews: Full corrected CSS ===== */

/* Section + container */
#reviews-section{
  font-family: "Roboto", system-ui, -apple-system, Segoe UI, Arial, sans-serif;
  background:#f9f9f9;
}
.basic-reviews-section-container{
  max-width:1440px;
  margin:0 auto;
  padding:0 0px;
}

/* Tabs */
.reviews-tabs{ display:flex; gap:18px; border-bottom:1px solid #eee; margin-bottom:18px; }
.reviews-tab{
  appearance:none; background:transparent; border:1px solid transparent; border-bottom:0;
  padding:8px 14px; font-weight:700; cursor:pointer;
}
.reviews-tab.is-active{ background:#00000008; border-color:#e6e6e6; }

/* Grid */
.reviews-grid{
  display:grid;
  grid-template-columns:repeat(3, 1fr);
  gap:10px;
  width:100%;
}
@media (max-width:1100px){
  .reviews-grid{ grid-template-columns:repeat(2, 1fr); }
}
@media (max-width:640px){
  .reviews-grid{ grid-template-columns:1fr; }
}

/* Card */
.review-card{
  width:100%;
  height:100%;
  background:#fff;
  border:1px solid #efefef;
  border-radius:4px;
  box-shadow: 0px 4px 16px rgba(0, 0, 0, 0.1);
  padding:18px 20px;
  display:flex;
  flex-direction:column;
}

/* Card top */
.review-card .card-top{
  display:flex; align-items:flex-start; justify-content:space-between; gap:12px;
  margin:-2px 0 6px;
}
.review-card .product-title{
  margin:0; font-weight:800; font-size:16px; line-height:1.25;
}
.review-card .product-title a{
  color:#0e0e0e; text-decoration:underline; text-underline-offset:2px;
}
.review-card .date{
  color:#8c8c8c; font-size:13px; white-space:nowrap; margin-top:2px;
}

/* Stars */
.review-card .stars{
  letter-spacing:3px; font-size:18px; color:#0f0f0f; margin:2px 0 10px;
}

/* Identity */
.review-card .identity{
    
  display:flex;
  align-items:flex-start;   /* ⬅️ top-align items */
  gap:12px;
  margin:2px 0 12px;
  
  
}
.review-card .avatar{
  width:32px; height:32px;
  border:1px solid #dfdfdf;
  border-radius:0px;
  display:flex; align-items:center; justify-content:center;
  font-size:18px; color:#000; background:#fff;
  overflow:hidden;
}
.review-card .avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}
.review-card .name{ font-weight:700; color:#111; font-size:15px; }
.review-card .verified{
  display:inline-block; background:#0f0f0f; color:#fff;
  font-size:12px; font-weight:700; line-height:1;
  padding:5px 8px 4px; border-radius:3px; margin-left:6px;
}

/* Headline + body */
.review-card .headline{ font-weight:800; font-size:16px; color:#111; margin:6px 0 6px; }
.review-card .content{ color:#2b2b2b; font-size:15px; line-height:1.7; }

/* Reveal for appended cards */
.review-card.is-new{ animation:rv-fade .28s ease-out both; }
@keyframes rv-fade{ from{opacity:0; transform:translateY(6px);} to{opacity:1; transform:none;} }

/* Loader */
#reviews-loading .loader{
  width:28px; height:28px; border:3px solid #e6e6e6; border-top-color:#111; border-radius:50%;
  margin:0 auto; animation:rv-spin .75s linear infinite;
}
@keyframes rv-spin{ to{ transform:rotate(360deg);} }



/* Default avatar (placeholder) stays 32x32 */
.review-card .avatar{
  width:32px;
  height:32px;
  border:1px solid #dfdfdf;
  border-radius:0px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  color:#000;
  background:#fff;
  overflow:hidden;
}

/* If avatar contains a real image -> make it 80x80 */
.review-card .avatar:has(img){
  width:250px;
  height:250px;
  font-size:0; /* hide any accidental text spacing */
  align-items:stretch;
  justify-content:stretch;
}

.review-card .avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

/* ONLY reviews with real image */
.review-card .identity:has(.avatar img){
  display:block;              /* ⬅️ image gets own row */
}

/* Real image wrapper */
.review-card .avatar:has(img){
  width:100%;
  height:auto;
  border:none;
  margin-bottom:10px;
}

/* Real image itself */
.review-card .avatar img{
  width:100%;
  max-width:320px;
  height:auto;
  display:block;
  object-fit:cover;
  border:1px solid #dfdfdf;
  border-radius:4px;
}

/* Name + verified BELOW image */
.review-card .identity:has(.avatar img) .name,
.review-card .identity:has(.avatar img) .verified{
  display:inline-block;
  vertical-align:middle;
}


@media (max-width: 991px){

  /* ONLY reviews with real image */
  .review-card .avatar:has(img){
    max-width:100%;
  }

  .review-card .avatar img{
    width:100%;        /* ✅ full width on mobile */
    max-width:100%;
    height:auto;
  }

}


</style>






<?php
$faq_list = get_field('faq_list', 'option');
$faq_list2 = get_field('faq_list_2', 'option');
$faq_list3 = get_field('faq_list_3', 'option');

$is_ortopas_faq   = ( function_exists('noriks_is_type') && noriks_is_type('ortopas') );
$is_controlpro_faq = ( function_exists('noriks_is_type') && noriks_is_type('controlpro') );
$is_bunion_faq    = ( function_exists('noriks_is_type') && noriks_is_type('bunion') );
$is_fisiorest_faq = ( function_exists('noriks_is_type') && noriks_is_type('fisiorest') );
$is_norikshers_page = ( function_exists('noriks_is_type') && noriks_is_type('norikshers') );
$is_leakboxers_faq = ( function_exists('noriks_is_type') && noriks_is_type('leakboxers') );
$is_kompmajice_faq = ( function_exists('noriks_is_type') && noriks_is_type('kompresijske-majice') );
$is_kidsnest_faq   = ( function_exists('noriks_is_type') && noriks_is_type('kidsnest') );
$is_kneefix_faq   = ( function_exists('noriks_is_type') && noriks_is_type('kneefix') );
$is_jastuk_faq     = ( function_exists('noriks_is_type') && noriks_is_type('ortopedski-jastuk') );

// NORIKS FIT (tricou compresiv/modelator) — FAQ despre produs (traducere, NORIKS FIT).
$kompmajice_faq = array(
  array( 'questioon' => 'Cui îi este destinat NORIKS FIT?', 'answer' => 'NORIKS FIT este creat pentru bărbații care își doresc un aspect mai suplu, vor să-și recapete încrederea în propriul corp, să-și corecteze postura, să se simtă mai plini de energie pe parcursul zilei și să arate mai supli sub orice haine.' ),
  array( 'questioon' => 'Cum funcționează de fapt tricoul NORIKS FIT?', 'answer' => 'NORIKS FIT folosește o țesătură compresivă ionică avansată, care activează răspunsul natural al corpului. Fibrele micro-țesute stimulează o circulație sănătoasă și te ajută să menții o postură dreaptă de dimineața până seara. Purtat regulat, oferă un tors vizibil mai bine conturat, o aliniere mai bună a coloanei și mai multă încredere în sine.' ),
  array( 'questioon' => 'Cât de repede voi observa rezultate?', 'answer' => 'Fiecare corp este diferit, dar majoritatea clienților raportează o schimbare vizibilă în primele 30 de zile. Pentru efect maxim, poartă NORIKS FIT zilnic și combină-l cu o alimentație echilibrată și mișcare regulată.' ),
  array( 'questioon' => 'Se vede pe sub cămașă?', 'answer' => 'Nu. NORIKS FIT este subțire, discret și invizibil sub orice cămașă, modelând în același timp abdomenul și pieptul și susținând postura.' ),
  array( 'questioon' => 'Cum se spală și din ce este făcut?', 'answer' => 'Este realizat din 80 % nailon și 20 % elastan. Spală-l la rece, pe un program delicat, ca să păstrezi compresia și să prelungești durata de viață a țesăturii.' ),
);

// NORIKS LEAK BOXERS (boxeri pentru incontinenta) — FAQ despre produs (traducere, NORIKS).
$leakboxers_faq = array(
  array( 'questioon' => 'De ce peste 123.000 de bărbați au ales NORIKS?', 'answer' => 'NORIKS sunt cei mai absorbanți boxeri lavabili pentru scurgerile urinare masculine: rețin până la 300 ml, sunt fără substanțe nocive, lavabili și reutilizabili (o alternativă ecologică la absorbantele de unică folosință), concepuți pentru confort și încredere pe toată ziua. Nu mai puțin de 87 % dintre clienți comandă din nou după prima achiziție.' ),
  array( 'questioon' => 'Cât absorb?', 'answer' => 'Până la 300 ml — de aproape 3 ori mai mult decât majoritatea produselor de pe piață. Datorită nucleului PureDry™ cu 7 straturi, lichidul este absorbit instantaneu și blocat adânc în interior, astfel încât pielea rămâne uscată, iar stratul exterior este hidrofob.' ),
  array( 'questioon' => 'Se văd pe sub haine?', 'answer' => 'Nu. Boxerii NORIKS sunt subțiri, discreți și flexibili — arată și se simt ca lenjeria obișnuită, fără volum inutil și fără senzația de „scutec”.' ),
  array( 'questioon' => 'Cum se spală?', 'answer' => 'Spală-i la 30–40 °C, fără balsam și fără înălbitor, și usucă-i la aer. Își păstrează puterea de absorbție sute de spălări.' ),
  array( 'questioon' => 'Livrarea este discretă?', 'answer' => 'Da. Toate comenzile sunt expediate într-un ambalaj neutru, discret, fără marcaje vizibile ale conținutului, pentru a-ți proteja intimitatea.' ),
  array( 'questioon' => 'Din ce sunt făcuți?', 'answer' => 'Strat exterior din fibră de bambus cu elastan, nucleu absorbant cu 7 straturi din microfibre tehnice și o membrană respirabilă hidrofobă.' ),
);

// Perna KidsNest pentru copii — FAQ despre produs (NORIKS, afirmatii atenuate).
$kneefix_faq = array(
  array(
    'questioon' => 'Este KneeFix potrivită pentru purtare zilnică?',
    'answer'    => 'Da. NORIKS KneeFix a fost creată tocmai pentru mișcările zilnice — mers, muncă, urcatul scărilor sau statul mai mult în picioare.',
  ),
  array(
    'questioon' => 'Pot regla singur compresia?',
    'answer'    => 'Da. Cu rotița de precizie încorporată reglați compresia singur — atât sprijin cât vă este confortabil.',
  ),
  array(
    'questioon' => 'Alunecă orteza în timpul mersului?',
    'answer'    => 'KneeFix are o margine siliconică antiderapantă care ajută la reducerea alunecării și răsucirii ortezei în timpul purtării.',
  ),
  array(
    'questioon' => 'Pot purta orteza pe sub haine?',
    'answer'    => 'Da. Croiala flexibilă și subțire permite purtarea confortabilă sub majoritatea hainelor de zi cu zi.',
  ),
  array(
    'questioon' => 'Este orteza potrivită pentru ambii genunchi?',
    'answer'    => 'La comandă alegeți partea (stânga sau dreapta), astfel încât orteza să se potrivească exact genunchiului pe care doriți să îl sprijiniți.',
  ),
  array(
    'questioon' => 'Pot purta orteza timp îndelungat?',
    'answer'    => 'Orteza este creată pentru purtare zilnică. Mulți clienți o poartă la serviciu, la plimbare și în activitățile zilnice.',
  ),
  array(
    'questioon' => 'Cum aleg mărimea?',
    'answer'    => 'Mărimile sunt stabilite în funcție de greutatea corporală: M (50–75 kg), L (76–90 kg), XL (91–110 kg) și 2XL (110 kg+).',
  ),
);

$kidsnest_faq = array(
  array( 'questioon' => 'Cât de repede voi vedea că respirația pe gură încetează?', 'answer' => 'Majoritatea părinților observă o respirație mai liniștită și mai puține treziri cu gura deschisă în primele 5–7 nopți. Până în noaptea a 14-a, la majoritatea copiilor sforăitul se calmează, iar buzele rămân închise. Diferența completă — o poziție vizibil mai bună și un somn mai liniștit — este descrisă de părinți cel mai adesea în jurul zilelor 21–30. Folosiți perna în fiecare noapte.' ),
  array( 'questioon' => 'Pentru ce vârstă este destinată KidsNest?', 'answer' => 'KidsNest vine în trei mărimi: 1–3, 3–9 și 9–14 ani. Cea mai importantă fereastră este între 3 și 9 ani, când cerul gurii și maxilarul se dezvoltă cel mai intens — dar fiecare vârstă are mărimea și beneficiul ei.' ),
  array( 'questioon' => 'Este sigură? Ce se află înăuntru?', 'answer' => 'KidsNest este realizată din spumă cu memorie hipoalergenică — fără formaldehidă, metale grele sau BPA. Este rezistentă la acarieni și respirabilă, iar husa se scoate și se spală la mașină.' ),
  array( 'questioon' => 'Copilul meu chiar o va folosi?', 'answer' => 'Da. Forma ergonomică se simte ca un sprijin, nu ca ceva ciudat — majoritatea copiilor se obișnuiesc în 1–2 nopți. Părinții ne spun adesea că, după prima săptămână, copiii nu mai vor să doarmă fără ea. Structura cu 3 zone primește capul în mod natural — nu există un „mod corect”, nu există luptă înainte de culcare.' ),
  array( 'questioon' => 'Funcționează dacă copilul meu respiră deja pe gură?', 'answer' => 'Da — exact pentru astfel de copii a fost concepută. Structura cu 3 zone ajută la prevenirea înclinării capului pe spate, din cauza căreia gura se deschide în somn. La majoritatea copiilor, în 7–14 nopți buzele se închid natural și respirația pe nas revine.' ),
  array( 'questioon' => 'Ce se întâmplă dacă nu îl ajută pe copilul meu?', 'answer' => 'Lăsați copilul să doarmă pe KidsNest 30 de nopți. Dacă nu vedeți nicio diferență — mai puțină respirație pe gură, nopți mai liniștite, somn mai odihnitor — scrieți-ne și vă returnăm banii. Fără întrebări și fără litere mici.' ),
);

// Perna ortopedică ErgoSit — FAQ despre produs (NORIKS).
$jastuk_faq = array(
  array( 'questioon' => 'Cum ameliorează NORIKS ErgoSit durerea la statul pe scaun?', 'answer' => 'ErgoSit are un decupaj pentru coccis care elimină presiunea directă asupra osului coccigian și a nervului sciatic, în timp ce forma anatomică din spumă cu memorie de înaltă densitate distribuie greutatea uniform pe șolduri și coapse. Astfel se descarcă punctele sensibile și se susține o postură sănătoasă și dreaptă.' ),
  array( 'questioon' => 'Unde pot folosi perna?', 'answer' => 'Oriunde stai jos — în mașină, pe scaunul de birou, pe scaunul de la masă, în scaunul cu rotile sau acasă. Baza stabilă, antiderapantă, o ține pe loc, astfel confortul merge cu tine toată ziua.' ),
  array( 'questioon' => 'Se turtește spuma în timp?', 'answer' => 'Nu. ErgoSit folosește spumă cu memorie de înaltă densitate, care își păstrează forma și fermitatea chiar și după o utilizare zilnică îndelungată, spre deosebire de pernele ieftine, care se turtesc rapid.' ),
  array( 'questioon' => 'Husa se poate spăla?', 'answer' => 'Da. Husa se scoate și se poate spăla la mașină, astfel perna rămâne proaspătă și curată. Materialul este respirabil și hipoalergenic.' ),
  array( 'questioon' => 'Se potrivește scaunului meu?', 'answer' => 'ErgoSit are o formă universală și se potrivește majorității scaunelor auto, de birou și de bucătărie, precum și scaunelor cu rotile. Nu există mărimi — un singur model se potrivește tuturor.' ),
  array( 'questioon' => 'În cât timp simt diferența?', 'answer' => 'Majoritatea utilizatorilor simt mai puțină presiune pe coccis și un stat pe scaun mai confortabil încă din prima zi. Pentru o postură mai bună și mai puțină durere de spate, efectul se consolidează prin utilizare regulată.' ),
  array( 'questioon' => 'Există o garanție de returnare a banilor?', 'answer' => 'Da, fiecare NORIKS ErgoSit vine cu o garanție de confort de 30 de zile. Dacă nu simți mai puțină durere și mai mult confort, contactează-ne și rezolvăm.' ),
);

// Corector halux — FAQ despre produs (traducere, NORIKS).
$bunion_faq = array(
  array( 'questioon' => 'Cât de repede mă voi simți mai bine?', 'answer' => 'Aproximativ 30 de minute — atât durează până când disconfortul se ameliorează. Cu utilizare regulată timp de două săptămâni, vei simți o ușurare semnificativă în activitățile zilnice, precum mersul, statul în picioare sau somnul.' ),
  array( 'questioon' => 'Cât de repede voi observa o diferență la halux?', 'answer' => 'În funcție de gravitatea haluxului, majoritatea cumpărătorilor observă o îmbunătățire vizibilă după 4–8 săptămâni. Halux ușor: 4 săptămâni. Halux moderat: 4 săptămâni. Halux sever: 8 săptămâni.' ),
  array( 'questioon' => 'Se poate purta în pantofi? Pot merge cu el?', 'answer' => 'Nu, nu intră în pantof. Da, poți merge cu el. Însă este destinat repausului — când stai întins pe canapea, te uiți la TV, citești sau dormi.' ),
  array( 'questioon' => 'Ce fac dacă îmi este inconfortabil?', 'answer' => 'Este perfect normal! Corectorul NORIKS este conceput suficient de ferm încât să alinieze articulația degetului mare, să oprească inflamația și să reducă disconfortul. Ai putea avea nevoie de 1–2 ședințe ca să te obișnuiești, după care te vei simți mult mai bine!' ),
  array( 'questioon' => 'Cât timp ar trebui să îl folosesc?', 'answer' => 'Recomandăm să începi cu 30 de minute pe zi și să crești treptat până la o ședință de 1 până la 3 ore. Când te simți confortabil, îl poți purta chiar și în timpul somnului. Folosește-l în timp ce te relaxezi — pe canapea, la TV, citind sau dormind.' ),
  array( 'questioon' => 'Va ajuta în cazul afecțiunii mele specifice?', 'answer' => 'Corectorul NORIKS este ideal pentru: ameliorarea disconfortului care afectează activitățile zilnice, precum mersul sau statul în picioare; ușurarea disconfortului cauzat de halux în timpul repausului sau somnului; tratarea haluxului în stadiu incipient care ar putea avansa; haluxul revenit după operație; ajutarea în cazul unui halux sever, pregătit pentru operație; precum și ca opțiune non-chirurgicală eficientă.' ),
  array( 'questioon' => 'Se va potrivi piciorului meu? Există o parte stângă și una dreaptă?', 'answer' => 'Indiferent de mărimea piciorului — de la cel mai mic picior de copil până la un picior mare de adult — corectorul NORIKS se potrivește confortabil. Nu are părți! Datorită designului adaptabil, se ajustează la fel de ușor la piciorul stâng sau drept.' ),
);

// Centură ortopedică — FAQ despre produs (traducere, NORIKS).
$ortopas_faq = array(
  array( 'questioon' => 'Cât de repede simt ameliorarea durerii?', 'answer' => 'Mulți utilizatori simt o ușurare vizibilă a sciaticii și a durerilor lombare imediat după ce pun centura NORIKS. Compresia sa țintită oferă un sprijin imediat, stabilizează coloana și reduce presiunea asupra nervilor. Pentru un efect de durată, recomandăm să porți centura în mod constant, conform instrucțiunilor, cel puțin două săptămâni. În timp, cu o utilizare corectă și obiceiuri sănătoase, vei putea simți o ușurare de durată și o mobilitate mai bună.' ),
  array( 'questioon' => 'Cum se pune corect centura?', 'answer' => 'Poartă centura NORIKS în jurul șoldurilor, puțin sub linia taliei. Trebuie să fie deasupra zonei sacrale (partea inferioară a spatelui, chiar deasupra feselor) și sub creasta iliacă (partea superioară a șoldurilor laterale). Pentru mai multe informații, consultă instrucțiunile de utilizare.' ),
  array( 'questioon' => 'Centura îmi slăbește mușchii?', 'answer' => 'Nu, centura NORIKS nu slăbește mușchii așa cum o face un corset pentru spate. Doar ajută la menținerea împreună a articulațiilor SI și reface tensiunea normală a ligamentelor. O poți purta săptămâni sau luni fără teama de atrofie musculară.' ),
  array( 'questioon' => 'Pot purta centura și în timpul somnului?', 'answer' => 'Da, poți purta centura și noaptea. Durata purtării nu este limitată, iar purtarea îndelungată nu are efecte negative.' ),
  array( 'questioon' => 'Cât de strâns să o pun?', 'answer' => 'Centura trebuie să se potrivească strâns, dar nu prea strâns, ca să eviți disconfortul. Trebuie să te poți mișca fără probleme, fără ca centura să te taie sau să alunece. Tensiunea se reglează ușor cu benzile elastice.' ),
  array( 'questioon' => 'Cui o recomandați?', 'answer' => 'Tuturor celor care se confruntă cu dureri lombare, sciatică, tensiune musculară, hernie de disc, dureri de șold sau de bazin, precum și cu probleme la articulația SI. Indiferent de vârstă, sex, înălțime și greutate.' ),
  array( 'questioon' => 'Există o garanție de returnare a banilor?', 'answer' => 'Oferim o garanție a satisfacției! Dacă nu ești mulțumit de centura NORIKS, contactează-ne la info@noriks.com pentru returnare și rambursare în 30 de zile. Termenul se calculează de la primirea centurii.' ),
);

// NeckRelax — FAQ despre produs (traducere, NORIKS).
$fisiorest_faq = array(
  array( 'questioon' => 'Cum funcționează NORIKS NeckRelax?', 'answer' => 'NeckRelax combină tracțiunea, căldura și masajul prin vibrații cu un design ergonomic din spumă cu memorie. Această tehnologie întinde gâtul exact la unghiul potrivit și descarcă coloana cervicală. Apoi, masajul cald și liniștitor stimulează afluxul de sânge bogat în oxigen și nutrienți către mușchi, ajutând la regenerarea țesuturilor.' ),
  array( 'questioon' => 'Prin ce este NeckRelax mai bun decât alte dispozitive?', 'answer' => 'NORIKS NeckRelax este special pentru că îmbină <strong>trei terapii într-una</strong> — căldură, masaj și tracțiune blândă — care relaxează mușchii și realiniază gâtul pentru o ușurare de durată. În plus, este <strong>fără fir, sigur pentru somn și învelit în mătase răcoritoare</strong> pentru un confort pe care nu îl vei găsi în altă parte.' ),
  array( 'questioon' => 'Cum se folosește NeckRelax?', 'answer' => '1. Încarcă-l cu cablul USB-C și încărcătorul incluse, aproximativ 4 până la 6 ore. 2. Ține apăsat butonul de masaj sau de căldură 5 secunde, până când se aprinde ledul. 3. Apasă din nou butoanele pentru a schimba viteza masajului și setările de căldură. 4. Bucură-te de un masaj relaxant!' ),
  array( 'questioon' => 'Cât timp ar trebui să folosesc NeckRelax?', 'answer' => 'Recomandăm să începi cu 15 minute, ca gâtul să se obișnuiască. În timp, poți ajunge la o ședință completă. Ca reper: un ciclu de căldură blândă, masaj și tracțiune durează 30 de minute, ceea ce este de obicei timpul ideal pentru ca gâtul să se relaxeze și să-și recapete curbura naturală.' ),
  array( 'questioon' => 'Este NeckRelax fără fir?', 'answer' => 'Da! NORIKS NeckRelax este complet fără fir și reîncărcabil pentru utilizarea zilnică.' ),
  array( 'questioon' => 'Cum se curăță NeckRelax?', 'answer' => 'Materialul este rezistent la uleiuri și praf, dar recomandăm să ștergi NeckRelax după utilizare cu un șervețel dezinfectant, deoarece husa pernei nu se poate spăla.' ),
  array( 'questioon' => 'Este sigur pentru toată lumea?', 'answer' => 'NORIKS NeckRelax este conceput să se potrivească tuturor, indiferent de vârstă sau sex. Totuși, fiecare situație este diferită. Pentru îndrumări detaliate, adaptate nevoilor tale, recomandăm consultarea unui medic.' ),
  array( 'questioon' => 'Îl pot returna dacă nu văd rezultate?', 'answer' => 'Desigur! Oferim o garanție completă de returnare a banilor în 30 de zile de la livrare, dacă nu ești mulțumit de produs. Scrie-ne la info@noriks.com și îți vom răspunde în 12 ore de la primirea mesajului!' ),
);

// NORIKS HERS — FAQ despre produs (traducere, NORIKS).
$norikshers_faq = array(
  array( 'questioon' => 'Prin ce se deosebește de plasturii clasici pentru riduri sau de cremele pentru cicatrici?', 'answer' => 'Majoritatea plasturilor pentru riduri sunt din hârtie sau hidrocoloid, iar cremele pentru cicatrici rămân adesea doar la suprafața pielii. NORIKS HERS folosește silicon de calitate clinică, în care dermatologii au încredere de ani de zile pentru a îmbunătăți vizibil textura cicatricilor și elasticitatea pielii — iar acum este folosit și pentru reducerea ridurilor.' ),
  array( 'questioon' => 'Poate un singur plasture să acționeze cu adevărat și asupra ridurilor, și asupra cicatricilor?', 'answer' => 'Da, pentru că atât ridurile, cât și cicatricile sunt semne ale degradării colagenului sau ale unei regenerări slabe a pielii. Siliconul susține reținerea umidității, refacerea colagenului și netezirea texturii pielii, ceea ce este benefic pentru ambele.' ),
  array( 'questioon' => 'În cât timp voi vedea rezultate?', 'answer' => 'Majoritatea utilizatorilor observă o netezire vizibilă a liniilor fine deja după 1–3 utilizări, iar aspectul cicatricilor se îmbunătățește în 2–3 săptămâni de utilizare regulată. Cicatricile și ridurile mai adânci pot dura mai mult, dar rezultatele se acumulează în timp.' ),
  array( 'questioon' => 'Este sigur pentru pielea sensibilă sau predispusă la acnee?', 'answer' => 'Cu siguranță. NORIKS HERS este hipoalergenic, fără latex și suficient de delicat pentru zonele sensibile, precum conturul ochilor sau al gurii, ba chiar și pentru urmele de acnee în curs de vindecare. Dacă ai pielea foarte reactivă, testează întotdeauna mai întâi pe o suprafață mică.' ),
  array( 'questioon' => 'Cât timp îl pot purta?', 'answer' => 'Pentru cele mai bune rezultate, recomandăm să porți NORIKS HERS timp de 6–8 ore, pe timpul nopții. Îl poți folosi și în timpul zilei — ai grijă doar ca pielea de dedesubt să fie curată și fără ulei sau ser.' ),
  array( 'questioon' => 'Cât durează o rolă?', 'answer' => 'În funcție de cât de des și unde îl folosești, o rolă poate dura 3–6 săptămâni. Fiind reutilizabil, este mult mai rentabil decât plasturii de unică folosință sau cremele.' ),
  array( 'questioon' => 'Rămâne la locul lui în timp ce dorm?', 'answer' => 'Da! NORIKS HERS este realizat cu un adeziv prietenos cu pielea, rezistent, care urmează mișcările tale. Este respirabil și rămâne la locul lui, chiar și pentru cei care dorm pe o parte.' ),
  array( 'questioon' => 'Pe ce zone îl pot folosi?', 'answer' => 'Oriunde! Majoritatea clienților folosesc NORIKS HERS pe: ridurile de pe frunte, ridurile dintre sprâncene, ridurile de la zâmbet, ridurile gâtului, urmele post-acnee, cicatricile de cezariană, vergeturile, cicatricile chirurgicale sau cele de la răni.' ),
  array( 'questioon' => 'Prin ce este NORIKS HERS mai bun decât plasturii ieftini de pe internet?', 'answer' => 'Mulți plasturi vânduți online sunt de calitate slabă, subțiri sau cu un adeziv prost. NORIKS HERS folosește silicon premium, testat în laborator pentru siguranță și durabilitate, și rămâne la locul lui toată noaptea. În plus, oferim asistență dedicată pentru clienți și înlocuire mai rapidă, dacă ai nevoie de ajutor.' ),
  array( 'questioon' => 'Există o garanție de returnare a banilor?', 'answer' => 'Da, oferim o garanție fără risc de 30 de zile. Dacă nu ești mulțumit, contactează-ne pur și simplu și rezolvăm.' ),
);

$controlpro_faq = array(
  array( 'questioon' => 'Cum se folosește?', 'answer' => 'Așezați-vă pe scaun, puneți aparatul <strong>între genunchi</strong> și strângeți împotriva rezistenței. Recomandăm <strong>3 serii a câte 10 repetări pe zi</strong>, aproximativ cinci minute.' ),
  array( 'questioon' => 'Trebuie introdus ceva?', 'answer' => 'Nu. Fără sonde, fără inserție. Aparatul lucrează <strong>în exteriorul corpului</strong>.' ),
  array( 'questioon' => 'Când pot aștepta rezultate?', 'answer' => 'Majoritatea utilizatorilor raportează primele schimbări după <strong>3 până la 6 săptămâni</strong> de exercițiu regulat.' ),
  array( 'questioon' => 'Are nevoie de baterii sau aplicație?', 'answer' => 'Nu. Aparatul este complet mecanic — fără baterii, cabluri sau aplicație. Are doar un <strong>contor de repetări</strong>.' ),
  array( 'questioon' => 'Prin ce diferă de aparatele EMS?', 'answer' => 'Aparatele EMS contractă mușchiul în locul dumneavoastră. ControlPro cere ca <strong>munca să o faceți singur</strong> împotriva unei rezistențe reale.' ),
  array( 'questioon' => 'Este potrivit după operația de prostată?', 'answer' => 'Da, mulți îl folosesc tocmai după operația de prostată. Dacă sunteți în recuperare, consultați mai întâi medicul.' ),
  array( 'questioon' => 'Cum se curăță?', 'answer' => 'Ștergeți cu o lavetă umedă și detergent delicat. Nu scufundați în apă.' ),
  array( 'questioon' => 'Cum este livrarea?', 'answer' => 'Livrarea este <strong>discretă</strong>, în cutie neutră, fără indicarea conținutului.' ),
  array( 'questioon' => 'Îl pot returna?', 'answer' => 'Da, aveți <strong>30 de zile</strong> pentru returnarea banilor. Este suficient un e-mail, fără formulare.' ),
);

$is_cloath_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloath') );
$cloath_faq = array(
  array(
    'questioon' => 'Ce se întâmplă dacă nu sunt mulțumit de achiziție?',
    'answer'    => 'Ai 30 de zile ca să încerci laveta fără riscuri. Dacă nu ești mulțumit de rezultat, scrie-ne la suport și îți returnăm banii — fără hârtii și fără explicații.',
  ),
  array(
    'questioon' => 'Din ce este făcută laveta?',
    'answer'    => 'Din țesătură densă din microfibră, cu design pe două fețe: partea pufoasă adună murdăria și apa, iar cea în plasă lustruiește. Marginea este întărită cu o bandă moale care nu zgârie.',
  ),
  array(
    'questioon' => 'De ce este mai scumpă decât lavetele obișnuite?',
    'answer'    => 'Pentru că e mai densă și mai grea decât microfibra standard — absoarbe de câteva ori mai multă apă, nu lasă scame și rezistă la sute de spălări. Una singură înlocuiește un șir întreg de lavete ieftine care se destramă după câteva spălări.',
  ),
  array(
    'questioon' => 'Cât durează față de lavetele obișnuite?',
    'answer'    => 'Cu întreținere corectă rezistă la sute de utilizări. Lavetele din magazin își pierd de obicei densitatea după vreo 20 de spălări și încep să lase urme.',
  ),
  array(
    'questioon' => 'Lasă urme sau pete?',
    'answer'    => 'Nu. Datorită densității și designului pe două fețe, apa este absorbită în loc să fie întinsă, așa că sticla și oglinzile rămân fără urme — și fără scame.',
  ),
  array(
    'questioon' => 'Cum se spală cel mai bine?',
    'answer'    => 'La mașină, la 40 °C, cu detergent fără balsam (balsamul înfundă fibrele și scade absorbția). Nu folosi înălbitor și nu usca în uscător — usuc-o la aer.',
  ),
  array(
    'questioon' => 'De ce laveta pare mai închisă la culoare în unele filmări?',
    'answer'    => 'Din cauza luminii. Laveta este gri închis cu margine neagră; în lumină puternică pare mai deschisă, iar în interior mai închisă.',
  ),
  array(
    'questioon' => 'Este potrivită ca și cadou?',
    'answer'    => 'Da — pachetele de 4 și 6 lavete sunt un cadou frecvent de casă nouă și de sărbători. Lavetele vin împăturite frumos, gata de dăruit.',
  ),
);

$is_cloud_faq = ( function_exists('noriks_is_type') && noriks_is_type('cloud') );
$cloud_faq = array(
  array(
    'questioon' => 'Ce fac dacă perna nu mi se potrivește?',
    'answer'    => 'Ai 60 de nopți ca s-o încerci. Dacă nu ești mulțumit, scrie-ne la suport și îți returnăm toată suma — fără condiții și fără hârtii.',
  ),
  array(
    'questioon' => 'Cum se folosește corect perna?',
    'answer'    => 'Întinde-te pe o parte, pune perna între genunchi și strânge banda în jurul piciorului de sus. Șoldurile, bazinul și coloana trebuie să fie în linie dreaptă. Banda se poate scoate, iar perna poate fi folosită sub glezne sau sub gât.',
  ),
  array(
    'questioon' => 'Chiar rămâne la locul ei când mă întorc?',
    'answer'    => 'Da. Banda reglabilă cu capse înconjoară piciorul și ține perna lângă genunchi, așa că nu iese ca o pernă obișnuită. Banda are două poziții de strângere, în funcție de circumferința piciorului.',
  ),
  array(
    'questioon' => 'Din ce este făcută perna?',
    'answer'    => 'Miezul este din spumă cu memorie de calitate medicală, cu perforații care asigură circulația aerului. Husa este din material respirabil, se scoate și se spală. Spuma este certificată CertiPUR-EU.',
  ),
  array(
    'questioon' => 'Este prea tare sau prea moale?',
    'answer'    => 'Are fermitate medie — suficientă cât să mențină distanța dintre picioare toată noaptea, dar sub presiune se muleaază pe forma genunchiului. Nu se turtește și revine la formă după ce te ridici.',
  ),
  array(
    'questioon' => 'Cum se spală?',
    'answer'    => 'Scoate husa și spal-o la mașină la 40 °C, fără balsam și fără înălbitor, apoi usuc-o la aer. Spuma nu se spală la mașină — la nevoie șterge-o cu o lavetă umedă și las-o să se usuce.',
  ),
  array(
    'questioon' => 'Cât durează până mă obișnuiesc?',
    'answer'    => 'Majoritatea utilizatorilor simt diferența din prima sau a doua noapte. Dacă ești obișnuit să dormi cu genunchii lipiți, primele nopți distanța poate părea ciudată — corpul se adaptează de obicei într-o săptămână.',
  ),
  array(
    'questioon' => 'Este potrivită în sarcină?',
    'answer'    => 'Da. În sarcină se recomandă somnul pe partea stângă, iar perna dintre genunchi descarcă șoldurile și zona lombară. Dacă ai complicații medicale, consultă medicul înainte de utilizare.',
  ),
);

$is_hyd_faq = ( function_exists('noriks_is_type') && noriks_is_type('hyd') );
$hyd_faq = array(
  array(
    'questioon' => 'Ce este apa cu hidrogen?',
    'answer'    => 'Este apă potabilă obișnuită în care s-a dizolvat hidrogen molecular (H₂). Hidrogenul este cea mai mică moleculă, iar cercetările îl asociază cu o acțiune antioxidantă selectivă.',
  ),
  array(
    'questioon' => 'Cât durează un ciclu?',
    'answer'    => 'Ciclul scurt durează 3 minute și oferă aproximativ 1.600 ppb de hidrogen, iar cel lung 10 minute și până la 3.000 ppb. Ciclul se alege printr-o apăsare de buton.',
  ),
  array(
    'questioon' => 'Apa atinge plasticul?',
    'answer'    => 'Nu. Sticla este din sticlă borosilicată cu bază din oțel inoxidabil, așa că apa nu are gust de plastic și nu conține particule.',
  ),
  array(
    'questioon' => 'Ce fel de apă pot folosi?',
    'answer'    => 'Orice apă potabilă — de la robinet, filtrată, îmbuteliată sau distilată. Datorită membranei PEM/SPE, aparatul nu are nevoie de minerale.',
  ),
  array(
    'questioon' => 'Trebuie schimbat filtrul?',
    'answer'    => 'Nu. Generatorul are filtru permanent, deci nu există consumabile și nici costuri suplimentare.',
  ),
  array(
    'questioon' => 'Cum se încarcă?',
    'answer'    => 'Prin cablu USB; încărcarea completă durează 30–60 de minute și ajunge pentru mai multe cicluri. Nu încărca sticla cât timp are apă în ea.',
  ),
  array(
    'questioon' => 'Când beau apa?',
    'answer'    => 'Cel mai bine imediat după ciclu, în circa 30 de minute, pentru că în timp concentrația de hidrogen scade.',
  ),
  array(
    'questioon' => 'Ce fac dacă nu sunt mulțumit?',
    'answer'    => 'Ai 30 de zile pentru returnarea banilor. În plus, aparatul are 1 an garanție.',
  ),
);

$is_snug = ( function_exists('noriks_is_type') && noriks_is_type('snug') );
$snug_faq = array(
  array(
    'questioon' => 'Care sunt dimensiunile pernei?',
    'answer'    => 'O singură mărime: <strong>105 cm lungime și 30 cm lățime</strong>. Susține de la umăr până la genunchi, dar nu ocupă tot patul — de aceea e ușor de ținut și te întorci ușor cu ea.',
  ),
  array(
    'questioon' => 'Se turtește în timp?',
    'answer'    => 'Nu. Umplutura este formată din mii de fibre fine și elastice care revin la formă. Sprijinul pe care îl simți în prima noapte este același și după nouăzeci de nopți.',
  ),
  array(
    'questioon' => 'Cu ce este umplută?',
    'answer'    => 'Cu umplutură din fibre de înaltă elasticitate — moale și plăcută la exterior, fermă și susținătoare în interior. Fără spumă cu memorie, care se încălzește.',
  ),
  array(
    'questioon' => 'Cum se spală?',
    'answer'    => 'Husa se scoate și se spală la mașină la 40 °C. Perna în sine nu se spală la mașină — la nevoie, aerisește-o și las-o să se usuce la aer.',
  ),
  array(
    'questioon' => 'Este potrivită în sarcină?',
    'answer'    => 'Da. Forma de S susține burta în față și spatele în spate, iar poziția recomandată în sarcină este somnul pe partea stângă. În caz de complicații medicale, consultă medicul.',
  ),
  array(
    'questioon' => 'Cât durează obișnuința?',
    'answer'    => 'Majoritatea găsesc poziția până în a doua noapte. Forma de S e diferită de o pernă dreaptă, așa că în primele nopți corpul învață unde să se așeze.',
  ),
  array(
    'questioon' => 'Ce culori sunt disponibile?',
    'answer'    => 'Șase culori: albastru, roz, gri, verde, mov și bleumarin. Culoarea o alegi pe această pagină, înainte de a adăuga în coș.',
  ),
  array(
    'questioon' => 'O pot returna?',
    'answer'    => 'Da, ai <strong>30 de zile</strong> pentru returnarea banilor sau schimb. E suficient un e-mail, fără formulare.',
  ),
);

$is_kompwom = ( function_exists('noriks_is_type') && noriks_is_type('kompwom') );
$kompwom_faq = array(
  array(
    'questioon' => 'Cum îmi aleg mărimea?',
    'answer'    => 'După circumferința bustului — ea decide cum stă tricoul pe piept și pe umeri. Dacă ești între două mărimi, ia-o pe cea <strong>mai mare</strong>. Disponibil de la S la 3XL.',
  ),
  array(
    'questioon' => 'Se vede pe sub haine?',
    'answer'    => 'Nu. Tricotajul este fără cusături, subțire și mat, așa că dispare sub cămașă, sacou sau o rochie mulată. Nu are margine care să se contureze.',
  ),
  array(
    'questioon' => 'Se rulează în timpul zilei?',
    'answer'    => 'Nu. Compresia se distribuie pe lățime, în loc să apese într-un singur punct, așa că tricoul rămâne pe loc chiar și după o zi întreagă.',
  ),
  array(
    'questioon' => 'Liniile 3D sunt imprimate?',
    'answer'    => 'Nu. Țesătura este <strong>împletită chiar în material</strong>, așa că nimic nu crapă și nimic nu se cojește în timp, indiferent de câte spălări.',
  ),
  array(
    'questioon' => 'Cât de tare strânge?',
    'answer'    => 'Ferm, dar niciodată strâmt. Trebuie să poți respira și mânca normal, fără să te gândești la tricou. Dacă urma pe piele se vede la douăzeci de minute după ce l-ai scos, mărimea e prea mică.',
  ),
  array(
    'questioon' => 'Cum se spală?',
    'answer'    => 'La mașină, la <strong>30 °C</strong>. Fără înălbitori, fără călcat și fără uscător — lasă-l să se usuce la aer.',
  ),
  array(
    'questioon' => 'Ce culori sunt disponibile?',
    'answer'    => 'Trei culori: negru, gri închis și roz. Culoarea și mărimea le alegi pe această pagină, înainte de a adăuga în coș.',
  ),
  array(
    'questioon' => 'Îl pot returna?',
    'answer'    => 'Da, ai <strong>30 de zile</strong> pentru returnarea banilor sau schimbul mărimii. E suficient un e-mail, fără formulare.',
  ),
);

$is_slim = ( function_exists('noriks_is_type') && noriks_is_type('slim') );
$slim_faq = array(
  array('questioon' => 'Cum aleg mărimea?',
    'answer'    => 'Măsurați <strong>circumferința taliei</strong> în partea cea mai îngustă a trunchiului, puțin deasupra buricului, și comparați cu tabelul de mărimi (XS până la 5XL). Dacă sunteți între două mărimi, alegeți-o pe cea <strong>mai mare</strong>.'),
  array('questioon' => 'Se rulează în jos?',
    'answer'    => 'Nu. Banda lată încrucișată trece în jurul întregii talii — în față, lateral și în spate — așa că presiunea se distribuie în loc să strângă pe o singură linie. Chiloții rămân la locul lor și când stați jos.'),
  array('questioon' => 'Se văd prin haine?',
    'answer'    => 'Nu. Tricotajul este subțire și neted, fără cusături groase, așa că dispar sub rochia mulată, blugi și colanți.'),
  array('questioon' => 'Îi port în loc de chiloți sau peste ei?',
    'answer'    => 'Cum vă este mai comod. Majoritatea îi poartă singuri, ca lenjerie obișnuită, dar îi puteți purta și peste chiloți subțiri.'),
  array('questioon' => 'Îi pot purta după naștere?',
    'answer'    => 'Multe mame îi poartă după naștere pentru că sunt moi și respirabili. După o cezariană sau dacă nu sunteți sigură, consultați-vă medicul înainte de a-i purta.'),
  array('questioon' => 'Cât de tare strâng?',
    'answer'    => 'Ferm, dar nu strâmt. Trebuie să puteți respira și sta jos normal. Dacă vă jenează undeva sau lasă o urmă adâncă, alegeți o mărime mai mare.'),
  array('questioon' => 'Cum se spală?',
    'answer'    => 'Manual sau în mașină la <strong>30 °C</strong>, într-un săculeț pentru rufe. Fără înălbitor, călcare și uscător — uscați la aer.'),
  array('questioon' => 'Ce culori sunt disponibile?',
    'answer'    => 'Șase culori: negru, culoarea pielii, bleumarin, lila, fucsia și prună. Culoarea și mărimea le alegeți pe această pagină înainte de a adăuga în coș.'),
  array('questioon' => 'Îi pot returna?',
    'answer'    => 'Da, aveți <strong>30 de zile</strong> pentru returnarea banilor sau schimbarea mărimii. Este suficient un e-mail, fără formulare.'),
);

$is_p6_tank = ( function_exists('noriks_is_type') && noriks_is_type('tank') );
$p6_tank_faq = array(
  array('questioon' => 'Care sunt avantajele unui maiou cu sutien încorporat?',
    'answer'    => 'Maioul are sutienul încorporat, așa că nu mai aveți nevoie de un sutien cu sârmă. Este moale, respirabil și netezește spatele fără linii vizibile de sutien – atât de comod, încât uitați că îl purtați.'),
  array('questioon' => 'Chiar mă va susține sutienul încorporat?',
    'answer'    => 'Da. Sutienul încorporat este făcut pentru o susținere reală toată ziua – nu este doar o bandă subțire. Rămâne la locul lui, ridică și susține fără să înțepe și fără să intre în piele.'),
  array('questioon' => 'Ce mărime îmi trebuie?',
    'answer'    => 'Alegeți mărimea în funcție de circumferința bustului: S 84 – 89 cm, M 89 – 97 cm, L 97 – 104 cm, XL 104 – 112 cm, 2XL 112 – 119 cm, 3XL 119 – 127 cm. Dacă sunteți între două mărimi, luați-o pe cea mai mare pentru o croială mai lejeră și pe cea mai mică pentru o susținere mai fermă.'),
  array('questioon' => 'Bureții sunt cusuți sau se mișcă?',
    'answer'    => 'Bureții sunt cusuți și nu alunecă – nici în timpul zilei, nici după spălare.'),
  array('questioon' => 'Cum se spală?',
    'answer'    => 'Spălați-l la mașină, la rece, pe un program delicat, și uscați-l întins pe orizontală sau pe umeraș. Evitați uscătorul, pentru ca materialul și sutienul încorporat să reziste mai mult.'),
  array('questioon' => 'Ce culori există?',
    'answer'    => 'Bej, negru și alb, în mărimi de la S la 3XL.'),
  array('questioon' => 'Ce fac dacă nu mi se potrivește?',
    'answer'    => 'Aveți 30 de zile pentru rambursarea banilor sau schimbarea mărimii. Livrarea este gratuită la comenzile de peste 350 lei, iar plata se face ramburs – abia când sosește coletul.'),
);

$is_p6_utilitypants = ( function_exists('noriks_is_type') && noriks_is_type('utilitypants') );
$p6_utilitypants_faq = array(
  array('questioon' => 'Ce mărime să comand?',
    'answer'    => 'Croiala este <strong>de la normală la îngustă</strong>. Dacă sunteți între două mărimi, <strong>vă recomandăm să comandați mărimea mai mare</strong>. Înainte de a cumpăra, consultați tabelul de mărimi: mărimi de la S (talie 78–82 cm) la 3XL (talie 102–107 cm).'),
  array('questioon' => 'Sunt pantalonii cu adevărat impermeabili?',
    'answer'    => 'Da. <strong>Softshellul</strong> ranforsat nu absoarbe apa ca pantalonii de lucru tradiționali din doc sau denim — apa pur și simplu alunecă de pe material, așa că rămâneți <strong>uscat și vă simțiți comod toată ziua</strong>, atât pe ploaie, cât și când stați în genunchi pe pământul ud.'),
  array('questioon' => 'Câte buzunare au?',
    'answer'    => '<strong>10 buzunare funcționale:</strong> 2 buzunare adânci sus în față, 2 buzunare laterale sigure pe coapse, cu fermoar, 2 buzunare pentru ruletă, cu arici, 2 buzunare la spate și 2 buzunare pentru șurubelniță sau foarfecă. În plus, au și <strong>o clemă pentru scule</strong> pe găica pentru curea.'),
  array('questioon' => 'Sunt comozi pentru o zi întreagă de lucru?',
    'answer'    => 'Da. Materialul <strong>se întinde în 4 direcții</strong> și se mișcă odată cu dumneavoastră, iar stratul respirabil care elimină umezeala împiedică acumularea transpirației — chiar și în zilele de lucru de 12 ore. Sunt ușori și comozi inclusiv la genunchi.'),
  array('questioon' => 'Sunt suficient de rezistenți pentru șantier?',
    'answer'    => 'Da. Sunt concepuți special pentru meseriași și pentru cei care lucrează în aer liber: au <strong>zonele solicitate ranforsate</strong>, <strong>genunchi dubli</strong> și <strong>material rip-stop rezistent la rupere</strong>. Stratul exterior Power-shell este flexibil și solid și previne urmele vizibile de uzură.'),
  array('questioon' => 'Îi pot purta pe tot parcursul anului?',
    'answer'    => 'Da. NORIKS UtilityPants sunt făcuți pentru <strong>toate cele 4 anotimpuri</strong>: în diminețile reci țin de cald, iar în timpul zilei nu se supraîncălzesc, datorită stratului respirabil care elimină umezeala.'),
  array('questioon' => 'În ce culori și lungimi sunt disponibili?',
    'answer'    => 'Sunt disponibili în <strong>2 culori: gri și negru</strong>. Vin într-o singură variantă de lungime; lungimea interioară a cracului crește odată cu mărimea — de la 76,2 cm (S) la 80,2 cm (3XL).'),
  array('questioon' => 'Cât timp pot returna produsul?',
    'answer'    => 'Aveți <strong>drept de retur în termen de 30 de zile</strong> de la primirea comenzii, dacă produsul este în ambalajul original și în stare nouă. Aveți nevoie de altă mărime? Scrieți-ne și vă ajutăm cu schimbul.'),
  array('questioon' => 'Cât costă livrarea?',
    'answer'    => '<strong>Livrare gratuită la comenzile de peste 350 lei.</strong> Plata se poate face și ramburs.'),
);

$is_p6_puretitan = ( function_exists('noriks_is_type') && noriks_is_type('puretitan') );
$p6_puretitan_faq = array(
  array('questioon' => 'Se lipește mâncarea de tigaie?',
    'answer'    => 'Nu, și tocmai aceasta este diferența titanului pur. Spre deosebire de o tigaie obișnuită din inox, nu aveți nevoie de trucuri speciale și nici de o preîncălzire lungă – gătiți normal. Suprafața forjată din titan pur aderă în mod natural foarte puțin la alimente, fără niciun strat chimic.'),
  array('questioon' => 'De ce titan și nu o tigaie clasică cu strat antiaderent?',
    'answer'    => 'Stratul unei tigăi clasice se uzează și se cojește în timp, așa că trebuie să schimbați tigaia la fiecare câțiva ani. Tigaia din titan pur nu are strat antiaderent – nu conține PFAS, PTFE sau PFOA – așa că nu are ce să se uzeze sau să se cojească.'),
  array('questioon' => 'Se potrivește cu plita mea?',
    'answer'    => 'Da – cu toate plitele: inducție, gaz, plită electrică și vitroceramică. Fundul este din oțel inoxidabil feritic, deci funcționează și pe inducție, iar tigaia poate fi pusă și în cuptor până la 260 °C.'),
  array('questioon' => 'Pot folosi ustensile din metal?',
    'answer'    => 'Da. Puteți folosi spatule, teluri și clești din metal – tigaia nu are niciun strat care s-ar putea zgâria sau coji.'),
  array('questioon' => 'Cum se curăță?',
    'answer'    => 'Sunt suficiente apa caldă, puțin detergent și o singură trecere cu buretele. Pentru că nimic nu se lipește și nu se arde, curățarea durează câteva secunde. Tigaia poate fi spălată și la mașina de spălat vase.'),
  array('questioon' => 'Ce mărime să aleg?',
    'answer'    => '26 cm – pentru 1–2 persoane (3 ouă), ouă, legume și pește. 28 cm – cea mai versatilă alegere pentru 2–3 persoane (5 ouă). 30 cm – pentru familie și mese mai mari (8 ouă), fripturi și feluri complete.'),
  array('questioon' => 'Se încălzește mânerul?',
    'answer'    => 'Nu. Mânerul este făcut astfel încât să nu se supraîncălzească nici după un gătit mai lung. Mânerul poate fi și detașat – atunci tigăile se așază perfect una într-alta.'),
  array('questioon' => 'O pot returna?',
    'answer'    => 'Da. Aveți 30 de zile pentru rambursarea banilor. Livrarea este gratuită la comenzile de peste 350 lei, iar plata se face ramburs, când sosește coletul.'),
);

$is_p6_gordura = ( function_exists('noriks_is_type') && noriks_is_type('gordura') );
$p6_gordura_faq = array(
  array('questioon' => 'Ce este NORIKS ShapeBody?',
    'answer'    => 'NORIKS ShapeBody este un body modelator dintr-o singură piesă, de la bretele până la cracii scurți. Se poartă ca prim strat, direct pe piele, sub rochie, fustă sau pantaloni.'),
  array('questioon' => 'Pot purta propriul sutien cu body-ul?',
    'answer'    => 'Da. Partea de sus a body-ului este deschisă și se termină imediat sub bust, așa că îl purtați cu sutienul pe care îl aveți deja — clasic, fără bretele sau sport. Sutienul îl puteți îmbrăca înainte sau după body.'),
  array('questioon' => 'Cum se îmbracă și se închide body-ul?',
    'answer'    => 'În față are o bandă cu un șir de copci, de la linia de sub bust până la partea de jos a abdomenului. Desfaceți copcile, intrați în craci, ridicați body-ul peste șolduri, treceți bretelele peste umeri și închideți copcile de jos în sus. Astfel îmbrăcați și dezbrăcați body-ul singură, fără ajutorul nimănui.'),
  array('questioon' => 'Cum sunt bretelele și cracii?',
    'answer'    => 'Bretelele sunt late și făcute din același material ca body-ul, așa că nu intră în umeri ca șnururile subțiri. Cracii scurți ajung până la mijlocul coapsei și se termină cu o margine din dantelă în culoarea body-ului.'),
  array('questioon' => 'Se vede body-ul pe sub haine?',
    'answer'    => 'Body-ul are o croială netedă, marginea de sus este dreaptă și trece pe sub bust, iar cracii se termină cu dantelă în loc de o margine groasă. Pentru haine deschise la culoare alegeți bej, iar pentru cele închise, negru.'),
  array('questioon' => 'În ce culori este disponibil?',
    'answer'    => 'NORIKS ShapeBody este disponibil în două culori: <strong>bej</strong> și <strong>negru</strong>. Ambele au aceeași croială, aceleași copci în față și aceeași margine din dantelă pe craci.'),
  array('questioon' => 'Ce mărimi există?',
    'answer'    => 'Este disponibil în șase mărimi: <strong>S, M, L, XL, 2XL și 3XL</strong>. Body-ul este croit să stea lipit de corp, iar copcile din față trebuie să se poată închide fără efort. Dacă sunteți între două mărimi, scrieți-ne înainte de a comanda.'),
  array('questioon' => 'Ce fac dacă mărimea nu mi se potrivește?',
    'answer'    => 'Aveți <strong>30 de zile pentru retur</strong>. Livrarea este gratuită peste 350 lei, iar plata se face ramburs — abia când vă sosește coletul.'),
);

$is_p6_grandpa = ( function_exists('noriks_is_type') && noriks_is_type('grandpa') );
$p6_grandpa_faq = array(
  array('questioon' => 'Încape cagula sub cască și ochelari?',
    'answer'    => 'Da. Materialul este subțire și elastic în 4 direcții, așa că stă neted sub orice cască de schi și sub orice ochelari, fără cute.'),
  array('questioon' => 'Chiar ține de cald sau e doar o glumă?',
    'answer'    => 'Ține foarte bine de cald. Este căptușită cu fleece și nu lasă vântul să treacă, iar în plus acoperă capul, fața și gâtul. Este în primul rând o cagulă de schi adevărată și abia apoi o glumă.'),
  array('questioon' => 'Mi se vor aburi ochelarii?',
    'answer'    => 'Nu. Materialul este respirabil și elimină umezeala, așa că respirația iese în afară, în loc să urce în ochelari.'),
  array('questioon' => 'O pot spăla?',
    'answer'    => 'Da. Fața este imprimată prin sublimare în material, nu aplicată la suprafață, așa că nu crapă și nu se cojește. Spălați-o la mașină, pe un program rece.'),
  array('questioon' => 'Ce mărime îmi trebuie?',
    'answer'    => 'Cagula are mărime universală și este elastică în 4 direcții – se potrivește adulților de la S la XL și acoperă și gâtul.'),
  array('questioon' => 'Ce fețe există?',
    'answer'    => 'Trei fețe hiperrealiste: Bunicul Gordon, Mustăciosul Manny și Știrbul Gary. Alegeți fața din meniul de deasupra butonului de comandă.'),
  array('questioon' => 'Ce se întâmplă dacă nu mi se potrivește?',
    'answer'    => 'Aveți 30 de zile pentru returnarea banilor. Livrarea este gratuită la comenzile de peste 350 lei, iar plata se face ramburs – abia când sosește coletul.'),
);

$is_p6_straw = ( function_exists('noriks_is_type') && noriks_is_type('straw') );
$p6_straw_faq = array(
  array('questioon' => 'Îl pot folosi zilnic sau doar în situații de urgență?',
    'answer'    => 'Ambele. Este făcut să stea ani de zile în sertar și să funcționeze în ziua în care este nevoie, dar îl puteți folosi și la camping, în drumeții sau ca rezervă. Elimină bacteriile, protozoarele și microplasticele, deci nu înlocuiește apa tratată de la robinet în zilele obișnuite.'),
  array('questioon' => 'Elimină virusurile, substanțele chimice sau metalele grele?',
    'answer'    => 'Nu. Niciun pai cu fibre tubulare nu le elimină. Pentru virusuri, combinați-l cu tablete de purificare sau cu UV, iar pentru substanțe chimice, cu un filtru cu cărbune sau cu osmoză inversă.'),
  array('questioon' => 'Câtă apă poate filtra?',
    'answer'    => 'Un pai filtrează până la 6.800 de litri – adică aproximativ 3,8 litri pe zi, timp de cinci ani.'),
  array('questioon' => 'Ce este în pachet?',
    'answer'    => 'Paiul filtrant și kitul de filtrare: pungă pentru apă, furtun și seringă de clătire.'),
  array('questioon' => 'Cum se folosește kitul?',
    'answer'    => 'Umpleți punga cu apă, înfiletați paiul și agățați-o. Conectați furtunul la muștiuc și îndreptați-l spre o oală sau o sticlă – apa curată curge singură. Când debitul încetinește, clătiți filtrul prin muștiuc, cu seringa umplută cu apă curată.'),
  array('questioon' => 'Are termen de valabilitate?',
    'answer'    => 'Nu, dacă este păstrat uscat și ferit de îngheț. Funcționează fără baterii și fără substanțe chimice, complet mecanic.'),
  array('questioon' => 'Se potrivește pe o sticlă?',
    'answer'    => 'Da, capacul filetat se potrivește la majoritatea sticlelor standard din plastic.'),
  array('questioon' => 'Ce se întâmplă dacă nu sunt mulțumit?',
    'answer'    => 'Aveți 30 de zile pentru returnarea banilor. Livrarea este gratuită peste 350 lei, iar plata se face ramburs.'),
);

$is_p6_leash = ( function_exists('noriks_is_type') && noriks_is_type('leash') );
$p6_leash_faq = array(
  array('questioon' => 'Poate un hoț să taie pur și simplu cablul?',
    'answer'    => 'Cablul are miez din oțel, nu din material textil sau plastic. O smucitură sau o tăietură rapidă nu aduce nimic – de obicei, hoții renunță imediat ce simt rezistență.'),
  array('questioon' => 'Îmi pot încărca telefonul în continuare?',
    'answer'    => 'Încărcarea wireless și MagSafe funcționează cu plăcuța introdusă. Pentru încărcarea prin cablu, scoateți plăcuța în câteva secunde – fără adeziv și fără urme.'),
  array('questioon' => 'Se potrivește cu telefonul și husa mea?',
    'answer'    => 'Da. Plăcuța subțire încape între orice telefon și husă, iPhone sau Android, chiar și la husele de protecție groase. Dacă husa dumneavoastră se fixează pe telefon, șnurul funcționează.'),
  array('questioon' => 'Se poate deschide carabiniera din greșeală?',
    'answer'    => 'Nu. Carabiniera se închide cu filet, așa că nu se poate deschide în aglomerație, pe potecă sau la concert. Se deschide doar când o deșurubați.'),
  array('questioon' => 'Cât de lung este cablul?',
    'answer'    => 'Cablul din oțel se extinde până la 60 cm, aproximativ cât lungimea întregului braț, și se retrage singur.'),
  array('questioon' => 'Pot desprinde telefonul când vreau?',
    'answer'    => 'Da. Desprindeți cârligul de pe plăcuță dintr-o singură mișcare, iar când ieșiți din nou, îl prindeți la loc.'),
  array('questioon' => 'Cât durează livrarea?',
    'answer'    => 'Expediem comenzile rapid, iar livrarea este gratuită la comenzile de peste 350 lei. Plata se face ramburs, când sosește coletul.'),
  array('questioon' => 'Ce fac dacă nu mi se potrivește?',
    'answer'    => 'Aveți 30 de zile pentru rambursarea banilor – fără complicații și fără întrebări.'),
);

$is_p6_kneesleeve = ( function_exists('noriks_is_type') && noriks_is_type('kneesleeve') );
$p6_kneesleeve_faq = array(
  array('questioon' => 'La ce folosesc genunchierele de compresie?',
    'answer'    => 'Genunchierele sunt făcute ca să vă mișcați cu mai multă încredere. Oferă o susținere suplimentară articulației în timpul activităților sportive sau după un efort intens, vă urmează mișcările și dau o senzație de stabilitate și confort sporit.'),
  array('questioon' => 'Cum se folosesc?',
    'answer'    => 'Purtați-le ca accesoriu în timpul activităților sportive – pentru susținere suplimentară la antrenament sau la un efort mai lung. Nu trebuie să le purtați permanent: trageți-le pe picior când doriți mai multă susținere și confort.'),
  array('questioon' => 'Măsurile mele sunt între două mărimi. Pe care să o aleg?',
    'answer'    => 'Recomandăm mărimea mai mică – astfel genunchierele se vor potrivi cel mai bine. Alegeți mărimea în funcție de circumferința coapsei în partea cea mai lată (S 35–45 cm, M 46–50 cm, L 51–57 cm, XL 58–63 cm, 2XL 64–69 cm, 3XL 70–75 cm).'),
  array('questioon' => 'Le pot purta sub pantaloni sau blugi?',
    'answer'    => 'Da, sub pantaloni sau blugi mai largi și comozi. Fiecare genunchieră are o grosime de numai 2 mm.'),
  array('questioon' => 'Ce primesc în pachet?',
    'answer'    => 'O pereche de genunchiere – pentru piciorul stâng și cel drept. Pentru un sprijin uniform, recomandăm purtarea în pereche.'),
  array('questioon' => 'Cum se întrețin?',
    'answer'    => 'Recomandăm spălarea de mână în apă rece, dar le puteți spăla și la mașină. Uscați-le întinse pe orizontală, la aer, pentru a-și păstra elasticitatea. A nu se călca, a nu se folosi înălbitor, a nu se curăța chimic.'),
  array('questioon' => 'Ce culori există?',
    'answer'    => 'Negru în mărimi de la S la 3XL și alb de la S la XL.'),
  array('questioon' => 'Le pot returna?',
    'answer'    => 'Da. Aveți 30 de zile pentru rambursarea banilor. Livrarea este gratuită la comenzile de peste 350 lei, iar plata se face ramburs, când sosește coletul.'),
);

$is_shapeshorts = ( function_exists('noriks_is_type') && noriks_is_type('shapeshorts') );
$shapeshorts_faq = array(
  array('questioon' => 'Prin ce se deosebesc de lenjeria modelatoare obișnuită?',
    'answer'    => 'Sunt croiți pentru corpul masculin: compresia este țintită pe talie și burtă, croiala ridică fesierii și susține coapsele, iar talia înaltă cu ranforsări nu se îndoaie și nu se rulează.'),
  array('questioon' => 'Sunt confortabili toată ziua?',
    'answer'    => 'Da. Materialul este respirabil, așa că nu îți este cald nici în zilele călduroase, iar compresia este fermă, dar blândă – îi poți purta toată ziua fără să te roadă.'),
  array('questioon' => 'Se văd sub haine?',
    'answer'    => 'Nu. Boxerii sunt fără cusături și rămân pe loc – poartă-i sub blugi, pantaloni de birou sau costum.'),
  array('questioon' => 'Cum aleg mărimea?',
    'answer'    => 'Măsoară circumferința taliei și alege mărimea după tabel: S 64–76 cm, M 77–83 cm, L 84–90 cm, XL 91–101 cm, 2XL 102–112 cm, 3XL 113–127 cm, 4XL 128–140 cm. Dacă ești între două mărimi, alege-o pe cea mai mare.'),
  array('questioon' => 'Au deschidere în față?',
    'answer'    => 'Da, boxerii au deschidere în față, așa că nu trebuie să îi dai jos când mergi la toaletă.'),
  array('questioon' => 'Cum îi întrețin?',
    'answer'    => 'Spală-i la mașină la rece și usucă-i la aer. Nu folosi înălbitor sau balsam, ca boxerii să își păstreze elasticitatea și compresia.'),
  array('questioon' => 'Ce culori există?',
    'answer'    => 'Boxerii sunt disponibili în culoarea neagră.'),
  array('questioon' => 'Îi pot returna dacă nu mi se potrivesc?',
    'answer'    => 'Da. Ai 30 de zile pentru returnarea banilor. Livrarea este gratuită pentru comenzi de peste 350 lei, iar plata se face ramburs, când sosește coletul.'),
);

$is_shiftclog = ( function_exists('noriks_is_type') && noriks_is_type('shiftclog') );
$shiftclog_faq = array(
  array('questioon' => 'Pentru cine sunt saboții NORIKS ShiftClog?',
    'answer'    => 'Pentru toți cei care stau toată ziua în picioare – asistente medicale, îngrijitori, bucătari, ospătari, vânzători – dar și pentru purtat acasă, în grădină și la plimbare. Saboții sunt unisex.'),
  array('questioon' => 'Ce mărime să aleg?',
    'answer'    => 'După numărul dumneavoastră de încălțăminte (EU): numerele 36–46. Sunteți între două mărimi? Alegeți mărimea mai mare.'),
  array('questioon' => 'Sunt comozi pentru ture lungi?',
    'answer'    => 'Da. Talpa groasă și moale și pernuța de la călcâi amortizează fiecare pas, iar fiind ușori, nu îi simțiți nici după o zi întreagă în picioare.'),
  array('questioon' => 'Degetele au suficient loc?',
    'answer'    => 'Da. Partea din față este lată, astfel încât degetele se pot răsfira natural – saboții nu strâng și nu apasă piciorul.'),
  array('questioon' => 'Alunecă?',
    'answer'    => 'Nu. Talpa are un profil antiderapant – pentru gresia din spital și bucătărie, dar și pentru aleile ude de afară.'),
  array('questioon' => 'Cum se curăță?',
    'answer'    => 'Pur și simplu ștergeți-i cu o cârpă umedă sau clătiți-i cu apă. Se usucă repede și se păstrează ușor curați.'),
  array('questioon' => 'Ce culori există?',
    'answer'    => 'Negru și bej. Puteți comanda și mai multe perechi în culori diferite.'),
  array('questioon' => 'Îi pot returna sau schimba?',
    'answer'    => 'Da. Aveți 30 de zile pentru returnarea banilor. Livrarea este gratuită pentru comenzile de peste 350 lei, iar plata se face ramburs, la primirea coletului.'),
);

$is_tradesman = ( function_exists('noriks_is_type') && noriks_is_type('tradesman') );
$tradesman_faq = array(
  array('questioon' => 'Din ce sunt făcute?',
    'answer'    => '56 % lyocell din bambus, 38 % nailon și 6 % elastan. Fără bumbac – nailonul e întărit la călcâi și la degete, acolo unde șosetele se rod cel mai tare. Rezistă natural la mirosurile neplăcute, absorb umezeala și sunt foarte moi pe piele.'),
  array('questioon' => 'Ce mărime să aleg?',
    'answer'    => 'După numărul de pantof (EU): 39–42, 43–45, 46–49. Sunteți între două mărimi? Luați-o pe cea mai mare.'),
  array('questioon' => 'Îmi vor rămâne picioarele uscate?',
    'answer'    => 'Bambusul absoarbe umezeala de pe piele toată tura, iar ventilația din plasă lasă transpirația să iasă. Nu opresc transpirația, dar o țin sub control – și în bocancii grei de lucru.'),
  array('questioon' => 'Rămân sus în bocanci?',
    'answer'    => 'Da. Manșeta dublă cu buclă de tras și banda pentru arcadă țin șoseta pe loc – nu se strânge și nu alunecă toată tura.'),
  array('questioon' => 'Rezistă la ture lungi?',
    'answer'    => 'Da. Pernuța moale și călcâiul întărit amortizează fiecare pas – pentru cei care stau 8–12 ore în picioare pe beton, pietriș sau teren denivelat.'),
  array('questioon' => 'Cât de înalte sunt?',
    'answer'    => 'Înălțime clasică – aproximativ 18 cm de la călcâi până la marginea manșetei.'),
  array('questioon' => 'Cum se spală?',
    'answer'    => 'Spălați-le la rece și uscați-le la aer. Țesătura din bambus își păstrează moliciunea și forma și după multe spălări.'),
  array('questioon' => 'Le pot returna?',
    'answer'    => 'Da. Aveți 30 de zile pentru returnarea banilor. Livrarea e gratuită pentru comenzi peste 350 lei, iar plata se face ramburs, când primiți coletul.'),
);

$is_slabproof = ( function_exists('noriks_is_type') && noriks_is_type('slabproof') );
$slabproof_faq = array(
  array('questioon' => 'Ce mărime să comand? Am piciorul mare.',
    'answer'    => 'Trei mărimi după numărul de pantof (EU): <strong>39–42</strong>, <strong>43–45</strong> și <strong>46–49</strong>. Comandați numărul obișnuit de încălțăminte.'),
  array('questioon' => 'Sunt din lână? Nu suport să mă zgârie.',
    'answer'    => 'Fără lână, niciun fir. Nimic nu zgârie, nu irită pielea și piciorul nu fierbe când e cald. Tricotajul trage transpirația de pe piele în loc s-o rețină.'),
  array('questioon' => 'Nu o să-mi înoate picioarele în transpirație?',
    'answer'    => 'Exact de asta sunt făcute așa. Plasa aerisită de pe partea de sus a labei piciorului și tricotajul care elimină umezeala scot transpirația de pe piele.'),
  array('questioon' => 'Cum le spăl? Trebuie să am grijă?',
    'answer'    => 'La mașină, la rece, apoi în uscător la temperatură joasă, împreună cu hainele de lucru. Fără spălare de mână, fără uscare pe sfoară și fără detergent special.'),
  array('questioon' => 'Chiar rezistă sau se găuresc ca toate celelalte?',
    'answer'    => 'Călcâiul și degetele sunt întărite cu nailon tricotat dublu, exact acolo unde șosetele cedează primele. Dacă totuși nu vă convin, aveți <strong>30 de zile pentru returnarea banilor</strong>.'),
  array('questioon' => 'Când o să simt diferența?',
    'answer'    => 'Amortizarea, din prima clipă în care stați în ele. Că nu alunecă și că rămân uscate, pe parcursul turei. Majoritatea observă asta deja în drum spre casă, în prima zi, iar semnul adevărat e când a doua zi dimineață le luați din nou.'),
  array('questioon' => 'Cât costă livrarea și cum se plătește?',
    'answer'    => 'Livrarea este <strong>gratuită pentru comenzi peste 350 lei</strong>, iar plata se face ramburs, la primirea coletului.'),
  array('questioon' => 'Ce fac dacă pur și simplu nu-mi convin?',
    'answer'    => 'Aveți <strong>30 de zile pentru returnarea banilor</strong>. Dacă nu sunteți mulțumit, ne contactați și vă dăm banii înapoi.'),
);

$is_bowl = ( function_exists('noriks_is_type') && noriks_is_type('bowl') );
$bowl_faq = array(
  array('questioon' => 'Pentru ce câini este potrivit bolul?',
    'answer'    => 'Pentru <strong>rasele mici</strong> — teckel, buldog francez, schnauzer, mops, bichon maltez și altele similare. Bolul are un diametru de 15 cm și o capacitate de aproximativ 430 ml.'),
  array('questioon' => 'La ce folosește înclinarea de 15°?',
    'answer'    => 'Bolul este înclinat spre câine, așa că hrana alunecă spre el, iar capul și gâtul sunt într-o poziție mai naturală. Câinele nu trebuie să împingă botul în colțul bolului și nici să își îndoaie gâtul până la podea.'),
  array('questioon' => 'De ce este înălțat?',
    'answer'    => 'Suportul de 11 cm ridică bolul mai aproape de înălțimea câinelui, astfel încât acesta mănâncă în picioare, cu mai puțină îndoire a gâtului și a spatelui. Este deosebit de comod pentru câinii în vârstă.'),
  array('questioon' => 'Îl pot folosi pentru apă?',
    'answer'    => 'Da. Bolul este din oțel inoxidabil și este la fel de potrivit pentru hrană și pentru apă. Mulți stăpâni iau două — unul pentru hrană, altul pentru apă.'),
  array('questioon' => 'Cum se curăță?',
    'answer'    => 'Clătiți bolul cu apă caldă și detergent de vase. Oțelul neted nu absoarbe mirosurile și nu reține resturile de hrană precum plasticul.'),
  array('questioon' => 'Alunecă pe podea?',
    'answer'    => 'Suportul este stabil și nu se răstoarnă când câinele mănâncă. Pe podelele foarte netede recomandăm un suport antiderapant dedesubt.'),
  array('questioon' => 'Îl pot returna?',
    'answer'    => 'Da, aveți <strong>30 de zile</strong> pentru returnarea banilor. Este suficient un e-mail, fără formulare.'),
);

$is_pal = ( function_exists('noriks_is_type') && noriks_is_type('pal') );
$pal_faq = array(
  array(
    'questioon' => 'La ce folosește al doilea mâner?',
    'answer'    => 'Pentru <strong>ridicare</strong>. Mânerul de jos îl apuci când te ridici din fotoliu, din pat sau de pe un scaun jos — presiunea merge vertical în jos, așa că nu trebuie să te apleci în față și nici să ceri ajutor.',
  ),
  array(
    'questioon' => 'Chiar stă singur în picioare?',
    'answer'    => 'Da. Baza are <strong>patru picioare de cauciuc</strong> care țin bastonul drept când îi dai drumul. Nu cade pe jos, așa că nu trebuie să te apleci după el.',
  ),
  array(
    'questioon' => 'Alunecă pe podele netede?',
    'answer'    => 'Nu. Picioarele sunt din cauciuc antiderapant și țin pe gresie, parchet și laminat. Baza se adaptează și la teren denivelat, afară.',
  ),
  array(
    'questioon' => 'Cum funcționează lanterna?',
    'answer'    => 'Lanterna este integrată în mâner și se aprinde cu un buton. Luminează drumul din fața ta — pentru drumul de noapte la baie sau o plimbare pe înserat.',
  ),
  array(
    'questioon' => 'Ce face alarma?',
    'answer'    => 'Apăsarea butonului pornește un <strong>semnal sonor puternic</strong>, care îi avertizează pe cei din casă dacă ai căzut sau ai nevoie de ajutor.',
  ),
  array(
    'questioon' => 'Se poate regla înălțimea?',
    'answer'    => 'Da. Înălțimea se reglează în câteva secunde, fără unelte, așa că bastonul se potrivește oricărei staturi.',
  ),
  array(
    'questioon' => 'Se pliază?',
    'answer'    => 'Da. Se pliază în mai multe părți și încape în geantă sau în torpedoul mașinii — practic pentru călătorii și vizite la medic.',
  ),
  array(
    'questioon' => 'Îl pot returna?',
    'answer'    => 'Da, ai <strong>30 de zile</strong> pentru returnarea banilor sau schimb. E suficient un e-mail, fără formulare.',
  ),
);

$is_red = ( function_exists('noriks_is_type') && noriks_is_type('red') );
$red_faq = array(
  array(
    'questioon' => 'Cum ajută terapia cu lumină roșie în sindromul de tunel carpian?',
    'answer'    => 'Lumina roșie și infraroșie pătrunde în țesut și stimulează <strong>producția de energie celulară (ATP)</strong>, ceea ce ajută la calmarea inflamației din jurul nervului median, la îmbunătățirea circulației și la susținerea vindecării naturale.',
  ),
  array(
    'questioon' => 'În cât timp apar primele rezultate?',
    'answer'    => 'Majoritatea utilizatorilor simt mai puține furnicături nocturne în <strong>1 – 2 săptămâni</strong>. O schimbare mai clară a forței de prindere apare de obicei în jurul săptămânii a patra. Recomandăm folosirea regulată, zilnică, timp de cel puțin opt săptămâni.',
  ),
  array(
    'questioon' => 'Este sigur de folosit în fiecare zi?',
    'answer'    => 'Da. Dispozitivul este conceput pentru <strong>ședințe zilnice de 15 minute</strong>. Lumina, la aceste doze, nu încălzește țesutul. Dispozitivul se oprește singur la finalul ședinței.',
  ),
  array(
    'questioon' => 'Funcționează pentru ambele mâini?',
    'answer'    => 'Da, banda se poate pune <strong>și pe mâna stângă, și pe cea dreaptă</strong>. Dacă ai probleme la ambele mâini, fă două ședințe de 15 minute una după alta sau alege pachetul cu două dispozitive.',
  ),
  array(
    'questioon' => 'Pentru ce mărimi de mână se potrivește?',
    'answer'    => 'Banda elastică, cu curea reglabilă, se potrivește <strong>majorității mărimilor de mână de adult</strong>, inclusiv celor mai mari. Orificiul pentru degetul mare ține dispozitivul pe loc pe toată durata ședinței.',
  ),
  array(
    'questioon' => 'Ce conține pachetul?',
    'answer'    => '1× bandă NORIKS RED, <strong>1× cablu de încărcare USB-C</strong> și instrucțiuni cu protocolul de terapie recomandat.',
  ),
  array(
    'questioon' => 'Cât ține bateria?',
    'answer'    => 'O încărcare ajunge pentru <strong>până la 4 ședințe</strong>. Dispozitivul se încarcă prin cablu USB-C, așa că îl încarci de la încărcătorul telefonului sau de la laptop.',
  ),
  array(
    'questioon' => 'Înlocuiește medicul?',
    'answer'    => 'Nu. NORIKS RED este un dispozitiv de uz casnic și <strong>nu înlocuiește consultul medical</strong> și nici tratamentul prescris. În caz de dureri persistente sau puternice, mergi la medic.',
  ),
  array(
    'questioon' => 'Îl pot returna?',
    'answer'    => 'Da, ai <strong>30 de zile</strong> pentru returnarea banilor sau schimb. E suficient un e-mail, fără formulare.',
  ),
);

$is_kneeheat = ( function_exists('noriks_is_type') && noriks_is_type('kneeheat') );
$kneeheat_faq = array(
  array(
    'questioon' => 'Cum funcționează de fapt dispozitivul?',
    'answer'    => 'Căldura de până la <strong>42 °C</strong> dilată vasele de sânge și facilitează fluxul de sânge către țesutul mai profund. Compresia ritmică cu aer împinge lichidul acumulat și readuce sânge proaspăt, iar vibrațiile de <strong>60 Hz</strong> eliberează rigiditatea din jurul articulației. Toate cele trei terapii funcționează simultan.',
  ),
  array(
    'questioon' => 'Pentru ce probleme este destinat?',
    'answer'    => 'Pentru probleme cronice, apărute treptat — un genunchi rigid, dureros sau umflat, care apare odată cu vârsta și efortul. În cazul unei leziuni recente, al unei operații recente sau al tulburărilor de circulație, consultați mai întâi medicul.',
  ),
  array(
    'questioon' => 'Cât durează o ședință?',
    'answer'    => '<strong>12 minute.</strong> Dispozitivul pornește cu un singur buton și se oprește singur la finalul ședinței.',
  ),
  array(
    'questioon' => 'Când se simte diferența?',
    'answer'    => 'Mulți simt că genunchiul este mai relaxat încă după prima ședință. O schimbare mai vizibilă apare de obicei după <strong>7–14 zile</strong> de utilizare zilnică.',
  ),
  array(
    'questioon' => 'Îl pot folosi pe ambii genunchi?',
    'answer'    => 'Da. Manșeta se potrivește la piciorul stâng și la cel drept — dacă vă supără amândoi, porniți câte o ședință pe fiecare.',
  ),
  array(
    'questioon' => 'Prin ce diferă de un dispozitiv TENS sau de o pernă termică?',
    'answer'    => 'TENS acoperă semnalul durerii, iar perna termică încălzește doar suprafața și se răcește în câteva minute. KneeHeat îmbină căldura de durată, compresia și vibrațiile pentru a acționa asupra țesutului mai profund.',
  ),
  array(
    'questioon' => 'Trebuie încărcat?',
    'answer'    => 'Da, dispozitivul este fără fir și se încarcă prin cablul USB-C inclus. O încărcare ajunge pentru mai multe ședințe.',
  ),
  array(
    'questioon' => 'Se potrivește la orice mărime de picior?',
    'answer'    => 'Benzile sunt reglabile, iar în pachet se află și o bandă de prelungire pentru circumferințe mai mari ale piciorului.',
  ),
);

$is_winecooler = ( function_exists('noriks_is_type') && noriks_is_type('winecooler') );
$winecooler_faq = array(
  array('questioon' => 'Cum funcționează oferta pentru mai multe bucăți?',
    'answer'    => 'Alegeți pur și simplu oferta <strong>1x buc</strong>, <strong>2x buc</strong> sau <strong>3x buc</strong> — în coș ajunge numărul ales de răcitoare de vin, iar reducerea se calculează automat.'),
  array('questioon' => 'Ce metode de plată pot folosi?',
    'answer'    => 'La noi puteți plăti cu Apple Pay, Google Pay, Mastercard și Visa.'),
  array('questioon' => 'Cum funcționează?',
    'answer'    => 'Puneți tija de răcire în congelator pentru cel puțin 1 oră. Introduceți tija răcită în sticla de vin. Beți o gură ca să faceți puțin loc și bucurați-vă de un vin perfect răcit la fiecare pahar turnat.'),
  array('questioon' => 'Informații despre livrare',
    'answer'    => 'Livrare gratuită pentru comenzi peste 350 lei. Termenul de livrare este de 5–12 zile lucrătoare de la data expedierii.'),
  array('questioon' => 'Politica de retur',
    'answer'    => 'Dreptul de retur în termen de 30 de zile. Dacă nu sunteți complet mulțumit de achiziție, contactați-ne în termen de 30 de zile de la primirea comenzii și vă ajutăm cu plăcere cu returnarea produsului sau a banilor.'),
);

// NORIKS MamaBelt: pogosta vprasanja (kot HR auto_reviews/FAQ_HR_mamabelt.php).
$is_mamabelt = ( function_exists('noriks_is_type') && noriks_is_type('mamabelt') );
$mamabelt_faq = array(
  array('questioon' => 'Cum se montează adaptorul?',
    'answer'    => 'În patru pași: treceți cureaua adaptorului printre șezut și spătar, conduceți-o pe sub șezut (fără să fie răsucită), treceți capătul prin deschiderea de sus și cea de jos a cataramei și trageți în jos, pentru ca adaptorul să se fixeze bine.'),
  array('questioon' => 'Cum se prinde apoi centura?',
    'answer'    => 'Ca de obicei – doar că partea de jos a centurii de siguranță se trece prin cârligul adaptorului înainte de a o prinde. Astfel, partea de jos a centurii rămâne jos, peste coapse.'),
  array('questioon' => 'Se va slăbi pe scaun?',
    'answer'    => 'Cureaua adaptorului are lungime reglabilă și, după strângere, ține ferm. Stratul interior al adaptorului este din oțel, iar cel exterior din cauciuc termoplastic.'),
  array('questioon' => 'Se potrivește mașinii mele?',
    'answer'    => 'Adaptorul se montează pe scaun, iar cureaua se reglează pe lungime, așa că se potrivește majorității scaunelor auto standard.'),
  array('questioon' => 'Îl pot folosi și după sarcină?',
    'answer'    => 'Da. Deși a fost conceput pentru sarcină, se potrivește oricui îl deranjează partea de jos a centurii peste burtă.'),
  array('questioon' => 'Ce culori sunt disponibile?',
    'answer'    => 'Negru și roz.'),
  array('questioon' => 'Există reducere pentru mai multe bucăți?',
    'answer'    => 'Da – la cumpărarea a 2 sau 3 bucăți, prețul pe bucată este mai mic. Ofertele le găsiți deasupra butonului de comandă.'),
  array('questioon' => 'Ce se întâmplă dacă nu mi se potrivește?',
    'answer'    => 'Aveți 30 de zile pentru returnarea banilor. Livrarea este gratuită la comenzile de peste 350 lei, iar plata se face ramburs, la primirea coletului.'),
);

$faq_pick = function( $title, $list ) use ( $is_p6_tank, $p6_tank_faq, $is_p6_utilitypants, $p6_utilitypants_faq, $is_p6_puretitan, $p6_puretitan_faq, $is_p6_gordura, $p6_gordura_faq, $is_p6_leash, $p6_leash_faq, $is_p6_grandpa, $p6_grandpa_faq, $is_p6_straw, $p6_straw_faq, $is_p6_kneesleeve, $p6_kneesleeve_faq, $is_shapeshorts, $shapeshorts_faq, $is_shiftclog, $shiftclog_faq, $is_mamabelt, $mamabelt_faq, $is_winecooler, $winecooler_faq, $is_slim, $slim_faq, $is_tradesman, $tradesman_faq, $is_slabproof, $slabproof_faq, $is_bowl, $bowl_faq, $is_snug, $snug_faq, $is_kompwom, $kompwom_faq, $is_pal, $pal_faq, $is_red, $red_faq, $is_kneeheat, $kneeheat_faq, $is_hyd_faq, $hyd_faq, $is_cloud_faq, $cloud_faq, $is_cloath_faq, $cloath_faq, $is_controlpro_faq, $controlpro_faq, $is_ortopas_faq, $ortopas_faq, $is_bunion_faq, $bunion_faq, $is_fisiorest_faq, $fisiorest_faq, $is_norikshers_page, $norikshers_faq, $is_leakboxers_faq, $leakboxers_faq, $is_kompmajice_faq, $kompmajice_faq, $is_kidsnest_faq, $kidsnest_faq, $is_jastuk_faq, $jastuk_faq, $is_kneefix_faq, $kneefix_faq ) {
  // Odporno na naslov sklopa: sprejme romunsko 'produs' in podedovano hrvasko 'proizvod'.
  $is_info = ( stripos( (string) $title, 'produs' ) !== false ) || ( stripos( (string) $title, 'proizvod' ) !== false );
  if ( $is_snug && $is_info ) { return $snug_faq; }
  if ( $is_kompwom && $is_info ) { return $kompwom_faq; }
  if ( $is_p6_tank && $is_info ) { return $p6_tank_faq; }
  if ( $is_p6_utilitypants && $is_info ) { return $p6_utilitypants_faq; }
  if ( $is_p6_puretitan && $is_info ) { return $p6_puretitan_faq; }
  if ( $is_p6_gordura && $is_info ) { return $p6_gordura_faq; }
  if ( $is_p6_leash && $is_info ) { return $p6_leash_faq; }
  if ( $is_p6_grandpa && $is_info ) { return $p6_grandpa_faq; }
  if ( $is_p6_straw && $is_info ) { return $p6_straw_faq; }
  if ( $is_p6_kneesleeve && $is_info ) { return $p6_kneesleeve_faq; }
  if ( $is_shapeshorts && $is_info ) { return $shapeshorts_faq; }
  if ( $is_shiftclog && $is_info ) { return $shiftclog_faq; }
  if ( $is_tradesman && $is_info ) { return $tradesman_faq; }
  if ( $is_slim && $is_info ) { return $slim_faq; }
  if ( $is_slabproof && $is_info ) { return $slabproof_faq; }
  if ( $is_bowl && $is_info ) { return $bowl_faq; }
  if ( $is_mamabelt && $is_info ) { return $mamabelt_faq; }
  if ( $is_winecooler && $is_info ) { return $winecooler_faq; }
  if ( $is_pal && $is_info ) { return $pal_faq; }
  if ( $is_red && $is_info ) { return $red_faq; }
  if ( $is_kneeheat && $is_info ) { return $kneeheat_faq; }
  if ( $is_hyd_faq && $is_info ) { return $hyd_faq; }
  if ( $is_cloud_faq && $is_info ) { return $cloud_faq; }
  if ( $is_cloath_faq && $is_info ) { return $cloath_faq; }
  if ( $is_kneefix_faq && $is_info )    { return $kneefix_faq; }
  if ( $is_controlpro_faq && $is_info ) { return $controlpro_faq; }
  if ( $is_kidsnest_faq && $is_info )  { return $kidsnest_faq; }
  if ( $is_jastuk_faq && $is_info )   { return $jastuk_faq; }
  if ( $is_leakboxers_faq && $is_info ) { return $leakboxers_faq; }
  if ( $is_kompmajice_faq && $is_info ) { return $kompmajice_faq; }
  if ( $is_norikshers_page && $is_info ) { return $norikshers_faq; }
  if ( $is_fisiorest_faq && $is_info ) { return $fisiorest_faq; }
  if ( $is_bunion_faq && $is_info )    { return $bunion_faq; }
  if ( $is_ortopas_faq && $is_info )   { return $ortopas_faq; }
  return $list;
};
?>





<section class="faq-section">
  <h2><?php echo get_field("singlepp_content_part_faq_h1","options"); ?></h2>
  

   <!-- first faq container --> 
      <div class="faq-container">
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #222223;
            margin-bottom: 10px; "><?php echo get_field('faq_title_1', 'option'); ?></h4>
            <?php
              $faq_list = $faq_pick( get_field('faq_title_1', 'option'), $faq_list );
              if( $faq_list && is_array($faq_list) ):
                      foreach( $faq_list as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
    <!-- first faq container --> 
  
     <!-- 2 faq container --> 
      <div class="faq-container">
          <br/>
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #001e36;
            margin-bottom: 10px; "><?php echo get_field('faq_title_2', 'option'); ?></h4>
            <?php
              $faq_list2 = $faq_pick( get_field('faq_title_2', 'option'), $faq_list2 );
              if( $faq_list2 && is_array($faq_list2) ):
                      foreach( $faq_list2 as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
        <!-- 2 faq container --> 
  
     <!-- 3 faq container --> 
      <div class="faq-container">
          <br/>
         <h4 style="text-align:left; font-size: 1rem;
            font-weight: 700;
            color: #001e36;
            margin-bottom: 10px; "><?php echo get_field('faq_title_3', 'option'); ?></h4>
            <?php
              $faq_list3 = $faq_pick( get_field('faq_title_3', 'option'), $faq_list3 );
              if( $faq_list3 && is_array($faq_list3) ):
                      foreach( $faq_list3 as $faq_item ):
              ?>
                    <div class="faq-item">
                      <button class="faq-question">
                         <?php echo function_exists('noriks_no_free_exchange') ? noriks_no_free_exchange( $faq_item["questioon"] ) : $faq_item["questioon"]; ?>
                        <span class="arrow">&#9660;</span>
                      </button>
                      <div class="faq-answer">
                        <p>  <?php echo $faq_item["answer"]; ?></p>
                      </div>
                    </div>
          <?php endforeach;
            endif;
            ?>
      </div>
  <!-- 3 faq container --> 
  
</section>

<script>
  document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
      const faqAnswer = button.nextElementSibling;
      const arrow = button.querySelector('.arrow');

      if (faqAnswer.style.maxHeight) {
        faqAnswer.style.maxHeight = null;
        arrow.style.transform = 'rotate(0deg)';
      } else {
        document.querySelectorAll('.faq-answer').forEach(item => {
          item.style.maxHeight = null;
        });
        document.querySelectorAll('.arrow').forEach(item => {
          item.style.transform = 'rotate(0deg)';
        });
        faqAnswer.style.maxHeight = faqAnswer.scrollHeight + 'px';
        arrow.style.transform = 'rotate(180deg)';
      }
    });
  });
</script>
		
