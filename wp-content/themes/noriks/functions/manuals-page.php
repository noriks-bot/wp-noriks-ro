<?php
/**
 * Podstranica s PDF uputama za NORIKS proizvode.
 *
 * Stranica se kreira jednom iz teme (slug: instructiuni) i koristi predlozak page-upute.php.
 * PDF-ovi stoje lokalno u temi, u mapi /manuals/.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function noriks_manuals_list() {
    return array(
        array(
            'file'  => 'noriks-majice.pdf',
            'sku'   => 'NORIKS-ALL-BLACK-6-PACK',
            'title' => 'Tricouri NORIKS',
            'sub'   => 'Tricouri din bumbac — alegerea mărimii, purtare și îngrijire.',
        ),
        array(
            'file'  => 'noriks-bokserice.pdf',
            'sku'   => 'NORIKS-BOX-BLACK-5-PACK',
            'title' => 'Boxeri NORIKS',
            'sub'   => 'Boxeri din modal — dimensiuni, purtare și îngrijire.',
        ),
        array(
            'file'  => 'noriks-kompresijske-carape.pdf',
            'sku'   => array( 'NORIKS-KOMZIPS', 'NORIKS-BOXERS-ORTO-4' ),
            'title' => 'Ciorapi compresivi NORIKS cu fermoar',
            'sub'   => 'Compresie graduală 15–20 mmHg cu fermoar lateral.',
        ),
        array(
            'file'  => 'noriks-kneefix.pdf',
            'sku'   => 'NORIKS-KNEEFIX',
            'title' => 'NORIKS KneeFix — orteză ortopedică pentru genunchi',
            'sub'   => 'Compresie reglabilă, stabilizatoare laterale și pernuță din gel pentru rotulă.',
        ),
        array(
            'file'  => 'noriks-bunion-fix.pdf',
            'sku'   => 'NORIKS-BUNION',
            'title' => 'NORIKS Bunion Fix — corector pentru monturi',
            'sub'   => 'Realinierea treptată a degetului mare cu 30 de minute până la 3 ore pe zi.',
        ),
        array(
            'file'  => 'noriks-ortopas.pdf',
            'sku'   => 'NORIKS-ORTOPAS',
            'title' => 'Centură ortopedică NORIKS pentru spate',
            'sub'   => 'Compresie țintită pentru zona lombară și stabilizare în mișcările de zi cu zi.',
        ),
        array(
            'file'  => 'noriks-fisiorest.pdf',
            'sku'   => 'NORIKS-FISIOREST',
            'title' => 'NORIKS NeckRelax — dispozitiv pentru gât',
            'sub'   => 'Tracțiune, căldură și masaj cu vibrații într-o ședință de 15 până la 30 de minute.',
        ),
        array(
            'file'  => 'noriks-fit-kompresijska-majica.pdf',
            'sku'   => 'NORIKS-KOMPSFIT',
            'title' => 'NORIKS FIT — tricou compresiv',
            'sub'   => 'Compresie mulată care netezește silueta și susține o postură dreaptă.',
        ),
        array(
            'file'  => 'noriks-leakbox.pdf',
            'sku'   => 'NORIKS-LEAKBOX',
            'title' => 'NORIKS PureDry — boxeri lavabili pentru incontinență',
            'sub'   => 'Până la 300 ml absorbție, miez în șapte straturi și membrană impermeabilă.',
        ),
        array(
            'file'  => 'noriks-ergosit.pdf',
            'sku'   => 'NORIKS-ERGOSIT',
            'title' => 'NORIKS ErgoSit — pernă ortopedică de ședere',
            'sub'   => 'Decupaj pentru coccis și spumă cu memorie de densitate mare pentru șederea îndelungată.',
        ),
        array(
            'file'  => 'noriks-kidsnest.pdf',
            'sku'   => 'NORIKS-KIDSNEST',
            'title' => 'NORIKS KidsNest — pernă ortopedică pentru copii',
            'sub'   => 'Trei mărimi care cresc odată cu copilul și susțin poziția corectă a capului.',
        ),
        array(
            'file'  => 'noriks-slim.pdf',
            'sku'   => 'NORIKS-SLIM',
            'title' => 'NORIKS Slim — chiloți modelatori cu talie înaltă',
            'sub'   => 'Bandă încrucișată 360°, talie înaltă și tricot fără cusături pentru purtare zilnică.',
        ),
        array(
            'file'  => 'noriks-redrelief.pdf',
            'sku'   => 'NORIKS-RED',
            'title' => 'NORIKS RedRelief — terapie cu lumină roșie pentru încheietură',
            'sub'   => 'Lungime de undă dublă, 660 nm și 850 nm, 48 de LED-uri duble, ședință de 15 minute.',
        ),
        array(
            'file'  => 'noriks-pal.pdf',
            'sku'   => 'NORIKS-PAL',
            'title' => 'NORIKS Pal — baston cu al doilea mâner',
            'sub'   => 'Al doilea mâner pentru ridicare, patru picioare, lanternă și alarmă. Pliabil și reglabil pe înălțime.',
        ),
        array(
            'file'  => 'noriks-duodry.pdf',
            'sku'   => 'NORIKS-CLOATH',
            'title' => 'NORIKS DuoDry — lavetă din microfibră cu două fețe',
            'sub'   => 'Format 60 × 40 cm pentru baie și bucătărie. O față adună apa și murdăria, cealaltă lustruiește.',
        ),
        array(
            'file'  => 'noriks-slabproof.pdf',
            'sku'   => 'NORIKS-SLABPROOF',
            'title' => 'NORIKS SlabProof — șosete de lucru cu pernuță',
            'sub'   => 'Croială joasă sub gleznă, pernuțe pe zone sub călcâi și sub partea din față a tălpii.',
        ),
        array(
            'file'  => 'noriks-controlpro.pdf',
            'sku'   => 'NORIKS-CONTROLPRO',
            'title' => 'NORIKS ControlPro — aparat pentru mușchii planșeului pelvin',
            'sub'   => 'Exercițiu cu rezistență între genunchi: trei serii a câte zece strângeri pe zi, fără inserție și fără aplicație.',
        ),
        array(
            'file'  => 'noriks-tradesman.pdf',
            'sku'   => 'NORIKS-SLABPROOF-2',
            'title' => 'NORIKS Tradesman — șosete de lucru cu pernuță și susținere a bolții plantare',
            'sub'   => 'Bambus, pernuțe pe zone, bandă sub bolta plantară și manșetă dublă pentru ture lungi în bocanci de lucru.',
        ),
        array(
            'file'  => 'noriks-bowl.pdf',
            'sku'   => 'NORIKS-BOWL',
            'title' => 'NORIKS Bowl — castron ortopedic pentru câini cu înclinare de 15°',
            'sub'   => 'Ridicat la 11 cm și înclinat la 15° — câinele mănâncă într-o poziție mai naturală, fără să-și îndoaie gâtul până la podea.',
        ),
        array(
            'file'  => 'noriks-cloud.pdf',
            'sku'   => 'NORIKS-CLOUD',
            'title' => 'NORIKS Cloud — pernă ortopedică între genunchi',
            'sub'   => 'Pentru somnul pe o parte: menține genunchii și șoldurile în linie, cu o bandă reglabilă care o ține pe loc toată noaptea.',
        ),
        array(
            'file'  => 'noriks-kneeheat.pdf',
            'sku'   => 'NORIKS-KNEEHEAT',
            'title' => 'NORIKS KneeHeat — încălzire, compresie și masaj pentru genunchi',
            'sub'   => 'Trei terapii într-o singură ședință: căldură până la 42 °C, compresie cu aer și vibrații de 60 Hz. Ședința durează 12 minute.',
        ),
        array(
            'file'  => 'noriks-mamafit.pdf',
            'sku'   => 'NORIKS-SLIM-2',
            'title' => 'NORIKS MamaFit — chiloți compresivi postnatali 360°',
            'sub'   => 'Talie înaltă și compresie încrucișată 360° — susținere a abdomenului în față, lateral și în spate.',
        ),
        array(
            'file'  => 'noriks-snug.pdf',
            'sku'   => 'NORIKS-SNUG',
            'title' => 'NORIKS Snug — pernă pentru tot corpul în formă de S',
            'sub'   => 'Susține umerii, șoldurile și genunchii în același timp. Dimensiuni 105 × 30 cm, husă răcoritoare.',
        ),
        array(
            'file'  => 'noriks-hyd.pdf',
            'sku'   => 'NORIKS-HYD',
            'title' => 'NORIKS HYD — sticlă pentru apă cu hidrogen, cu electroliză PEM',
            'sub'   => 'Transformă apa obișnuită în apă cu hidrogen. Ciclu de 3 sau 10 minute, filtru permanent, sticlă și oțel inoxidabil.',
        ),
        array(
            'file'  => 'noriks-winecooler.pdf',
            'sku'   => 'NORIKS-WINECOOLER',
            'title' => 'NORIKS WineCooler — răcitor de vin cu turnător',
            'sub'   => 'Baston din oțel inoxidabil care răcește sticla din interior și toarnă fără să picure.',
        ),
        array(
            'file'  => 'noriks-shiftclog.pdf',
            'sku'   => 'NORIKS-CLOGS',
            'title' => 'NORIKS ShiftClog — saboți de lucru cu talpă moale',
            'sub'   => 'Talpă groasă și moale, amortizare la călcâi și profil antiderapant pentru toată ziua.',
        ),
        array(
            'file'  => 'noriks-shapeshorts.pdf',
            'sku'   => array( 'NORIKS-SHAPE', 'NORIKS-SHORTS-2' ),
            'title' => 'NORIKS ShapeShorts — boxeri de compresie cu talie înaltă pentru bărbați',
            'sub'   => 'Compresie țintită pe talie și abdomen, talie înaltă cu ranforsări, material fără cusături.',
        ),
    );
}

/** Slika i poveznica proizvoda po SKU-u — uvijek aktualne, bez rucnog upisa URL-a. */
function noriks_manual_product( $sku ) {
    $out = array( 'img' => '', 'url' => '' );
    if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) { return $out; }

    $pid = 0;
    foreach ( (array) $sku as $candidate ) {
        $pid = wc_get_product_id_by_sku( $candidate );
        if ( $pid ) { break; }
    }
    if ( ! $pid ) { return $out; }

    $out['url'] = get_permalink( $pid );
    $out['img'] = get_the_post_thumbnail_url( $pid, 'woocommerce_thumbnail' );

    if ( ! $out['img'] && function_exists( 'wc_get_product' ) ) {
        $product = wc_get_product( $pid );
        if ( $product ) {
            $gallery = $product->get_gallery_image_ids();
            if ( ! empty( $gallery[0] ) ) {
                $out['img'] = wp_get_attachment_image_url( $gallery[0], 'woocommerce_thumbnail' );
            }
        }
    }
    return $out;
}

/** Jednokratno kreira pravu WP stranicu i dodijeli joj predlozak page-upute.php. */
function noriks_manuals_ensure_page() {
    $opt = 'noriks_manuals_page_id';
    $id  = (int) get_option( $opt );
    if ( $id && get_post_status( $id ) ) { return; }

    $existing = get_page_by_path( 'instructiuni' );
    if ( $existing ) {
        update_post_meta( $existing->ID, '_wp_page_template', 'page-upute.php' );
        update_option( $opt, $existing->ID );
        return;
    }

    $id = wp_insert_post( array(
        'post_title'   => 'Instrucțiuni de utilizare',
        'post_name'    => 'instructiuni',
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_content' => '',
        'meta_input'   => array( '_wp_page_template' => 'page-upute.php' ),
    ) );
    if ( $id && ! is_wp_error( $id ) ) { update_option( $opt, $id ); }
}
add_action( 'init', 'noriks_manuals_ensure_page' );
