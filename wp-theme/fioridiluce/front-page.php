<?php
/**
 * Home page.
 *
 * I testi principali e i numeri si modificano da Impostazioni → Fiori di Luce.
 *
 * @package fioridiluce
 */

get_header();

$titolo = esc_html(fdl_opt('hero_titolo'));
$titolo = str_replace('benessere', '<em>benessere</em>', $titolo);
$numeri = fdl_numeri();
?>

<section class="hero">
    <div class="container hero__grid">
        <div class="hero__content">
            <p class="eyebrow"><?php esc_html_e('Associazione ODV · Roma e Lecce', 'fioridiluce'); ?></p>
            <h1 class="hero__title"><?php echo wp_kses_post($titolo); ?></h1>
            <p class="hero__text"><?php echo wp_kses_post(fdl_opt('hero_testo')); ?></p>
            <div class="hero__actions">
                <a class="btn btn--primary btn--lg" href="<?php echo esc_url(fdl_page_url('prenota')); ?>"><?php esc_html_e('Prenota una consulenza', 'fioridiluce'); ?></a>
                <a class="btn btn--ghost btn--lg" href="<?php echo esc_url(fdl_page_url('eventi')); ?>"><?php echo fdl_icon('calendar'); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e('Scopri gli eventi', 'fioridiluce'); ?></a>
            </div>
            <ul class="hero__trust">
                <li><?php echo fdl_icon('check'); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e('Team medico qualificato', 'fioridiluce'); ?></li>
                <li><?php echo fdl_icon('check'); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e('Sedi a Roma e Lecce', 'fioridiluce'); ?></li>
                <li><?php echo fdl_icon('check'); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e('8.000+ sessioni di consulenza', 'fioridiluce'); ?></li>
            </ul>
        </div>
        <div class="hero__visual">
            <svg class="hero__dots" viewBox="0 0 120 120" aria-hidden="true" focusable="false">
                <g fill="#681050">
                    <?php
                    for ($i = 0; $i < 90; $i++) {
                        $a = $i * 2.399963;
                        $r = 6 + sqrt($i / 90) * 46;
                        $x = 60 + cos($a) * $r;
                        $y = 60 + sin($a) * $r;
                        $rad = (0 === $i % 7) ? 1.6 : 0.9;
                        $op = round(0.25 + (1 - $r / 52) * 0.6, 2);
                        printf('<circle cx="%.1f" cy="%.1f" r="%.1f" opacity="%s"/>', esc_attr($x), esc_attr($y), esc_attr($rad), esc_attr($op));
                    }
                    ?>
                </g>
            </svg>
            <div class="hero__media">
                <img src="<?php echo esc_url(FDL_URI . '/assets/img/mano-gruppo-612.webp'); ?>" width="612" height="408" alt="<?php esc_attr_e('Mani unite in cerchio: la comunità e il sostegno di Fiori di Luce', 'fioridiluce'); ?>" fetchpriority="high" decoding="async">
            </div>
            <span class="hero__badge"><span aria-hidden="true"></span> <?php esc_html_e('Associazione ODV', 'fioridiluce'); ?></span>
            <?php echo do_shortcode('[fdl_prossimo_evento]'); ?>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow"><?php esc_html_e('I nostri risultati', 'fioridiluce'); ?></p>
            <h2><?php esc_html_e('Numeri che raccontano la nostra comunità', 'fioridiluce'); ?></h2>
            <p class="lead"><?php esc_html_e('L’Associazione Fiori di Luce è lieta di condividere i nostri risultati chiave, che riflettono il nostro impegno e la qualità del nostro supporto.', 'fioridiluce'); ?></p>
        </div>
        <div class="numbers">
            <?php foreach ($numeri as $n) : ?>
                <div class="number-card reveal">
                    <span class="number-card__value">
                        <span data-count="<?php echo esc_attr(preg_replace('/\D/', '', $n['valore'])); ?>"><?php echo esc_html($n['valore']); ?></span><?php echo (is_numeric($n['valore']) && (int) $n['valore'] >= 100) ? '+' : ''; ?>
                    </span>
                    <span class="number-card__label"><?php echo esc_html($n['etichetta']); ?></span>
                    <p class="number-card__text"><?php echo esc_html($n['testo']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--sand">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow"><?php esc_html_e('Come lavoriamo', 'fioridiluce'); ?></p>
            <h2><?php esc_html_e('Fiori di Luce: i nostri specialisti al tuo fianco.', 'fioridiluce'); ?></h2>
            <p class="lead"><?php esc_html_e('L’Associazione Fiori di Luce, nel cuore della comunità, offre supporto di alta qualità. Con un team di professionisti dedicati, garantiamo un approccio completo e soddisfacente per ogni individuo.', 'fioridiluce'); ?></p>
        </div>
        <div class="pillars">
            <?php foreach (fdl_pilastri() as $p) : ?>
                <article class="pillar reveal">
                    <div class="pillar__media">
                        <img src="<?php echo esc_url(FDL_URI . '/assets/img/' . $p['foto']); ?>" width="612" height="408" alt="<?php echo esc_attr($p['alt']); ?>" loading="lazy" decoding="async">
                    </div>
                    <h3><?php echo esc_html($p['titolo']); ?></h3>
                    <p><?php echo esc_html($p['testo']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="sedi">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow"><?php esc_html_e('Dove siamo', 'fioridiluce'); ?></p>
            <h2><?php esc_html_e('Sedi operative dell’Associazione', 'fioridiluce'); ?></h2>
            <p class="lead"><?php esc_html_e('Fiori di Luce offre supporto e servizi nelle seguenti aree:', 'fioridiluce'); ?></p>
        </div>
        <div class="sedi">
            <?php foreach (fdl_sedi() as $sede) : ?>
                <article class="sede-card reveal">
                    <span class="sede-card__region"><?php echo esc_html($sede['regione']); ?></span>
                    <h3><?php echo esc_html($sede['citta']); ?></h3>
                    <p><?php echo esc_html($sede['testo']); ?></p>
                    <ul class="tags">
                        <?php foreach ($sede['tag'] as $tag) : ?>
                            <li><?php echo esc_html($tag); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="link-arrow" href="<?php echo esc_url(add_query_arg('sede', $sede['sede'], fdl_page_url('prenota'))); ?>">
                        <?php printf(esc_html__('Prenota nella sede di %s', 'fioridiluce'), esc_html($sede['citta'])); ?>
                        <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="mt-3 reveal">
            <a class="map-link" href="<?php echo esc_url(fdl_opt('mappe')); ?>" target="_blank" rel="noopener noreferrer">
                <span><?php echo fdl_icon('pin'); // phpcs:ignore WordPress.Security.EscapeOutput ?>&nbsp; <?php printf(esc_html__('Sede legale: %1$s, %2$s %3$s (%4$s)', 'fioridiluce'), esc_html(fdl_opt('indirizzo')), esc_html(fdl_opt('cap')), esc_html(fdl_opt('citta')), esc_html(fdl_opt('provincia'))); ?></span>
                <span class="link-arrow"><?php esc_html_e('Indicazioni', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
            </a>
        </div>
    </div>
</section>

<section class="section section--plum050" id="staff">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow"><?php esc_html_e('Le persone', 'fioridiluce'); ?></p>
            <h2><?php esc_html_e('Il nostro staff', 'fioridiluce'); ?></h2>
            <p class="lead"><?php esc_html_e('I nostri specialisti vantano un’ampia esperienza, offrendo cura innovativa e su misura.', 'fioridiluce'); ?></p>
        </div>
        <div class="staff">
            <?php foreach (fdl_staff() as $persona) : ?>
                <article class="staff-card reveal">
                    <div class="staff-card__photo">
                        <?php if (!empty($persona['img'])) : ?>
                            <?php echo $persona['img']; // phpcs:ignore WordPress.Security.EscapeOutput ?>
                        <?php else : ?>
                        <picture>
                            <source type="image/webp" srcset="<?php echo esc_url(FDL_URI . '/assets/img/' . $persona['foto']); ?>">
                            <img src="<?php echo esc_url(FDL_URI . '/assets/img/' . $persona['foto']); ?>" width="760" height="900" alt="<?php echo esc_attr($persona['alt']); ?>" loading="lazy" decoding="async">
                        </picture>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="staff-card__role"><?php echo esc_html($persona['ruolo']); ?></p>
                        <h3><?php echo esc_html($persona['nome']); ?></h3>
                        <p><?php echo esc_html($persona['testo']); ?></p>
                        <?php if ($persona['cv']) : ?>
                        <a class="link-arrow" href="<?php echo esc_url($persona['cv']); ?>" target="_blank" rel="noopener noreferrer">
                            <?php echo fdl_icon('download'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                            <?php echo esc_html($persona['cv_label']); ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow"><?php echo esc_html(fdl_get_events(['quando' => 'futuri', 'limite' => 1]) ? __('Eventi in programma', 'fioridiluce') : __('Eventi e incontri', 'fioridiluce')); ?></p>
            <h2><?php esc_html_e('Incontri, seminari e presentazioni', 'fioridiluce'); ?></h2>
            <p class="lead"><?php esc_html_e('Un calendario sempre aggiornato di appuntamenti dedicati alla salute e al benessere, a Roma, in Puglia e online.', 'fioridiluce'); ?></p>
        </div>
        <?php echo do_shortcode('[fdl_eventi numero="3"]'); ?>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <div class="section-head section-head--center reveal">
            <p class="eyebrow"><?php esc_html_e('Domande frequenti', 'fioridiluce'); ?></p>
            <h2><?php esc_html_e('Le risposte alle domande più comuni', 'fioridiluce'); ?></h2>
        </div>
        <div class="faq">
            <?php foreach (fdl_faq() as $i => $item) : ?>
                <details class="reveal" <?php echo 0 === $i ? 'open' : ''; ?>>
                    <summary><?php echo esc_html($item['domanda']); ?></summary>
                    <p><?php echo esc_html($item['risposta']); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-band reveal">
            <div class="cta-band__inner">
                <div>
                    <h2><?php esc_html_e('Prenota una consulenza', 'fioridiluce'); ?></h2>
                    <p><?php esc_html_e('L’Associazione Fiori di Luce, nel cuore della comunità, offre supporto d’eccellenza. La nostra missione è garantire che ogni persona si senta accolta, sostenuta e compresa. Contattaci oggi stesso!', 'fioridiluce'); ?></p>
                </div>
                <div class="cta-band__actions">
                    <a class="btn btn--light btn--lg" href="<?php echo esc_url(fdl_page_url('prenota')); ?>"><?php esc_html_e('Prenota online', 'fioridiluce'); ?></a>
                    <a class="btn btn--outline-light" href="tel:<?php echo esc_attr(fdl_opt('telefono_link')); ?>"><?php echo esc_html(fdl_opt('telefono')); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
