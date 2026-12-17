<?php
/**
 * Eventi: calendario, elenco e archivio.
 *
 * @package fioridiluce
 */

get_header();

$passati = fdl_get_events(['quando' => 'passati']);
$passati = array_slice(array_reverse($passati), 0, 6);
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="<?php esc_attr_e('Percorso di navigazione', 'fioridiluce'); ?>">
            <ol>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'fioridiluce'); ?></a></li>
                <li aria-current="page"><?php the_title(); ?></li>
            </ol>
        </nav>
        <h1><?php the_title(); ?></h1>
        <p><?php esc_html_e('Seminari, corsi e incontri dedicati al benessere di mente, corpo e anima. Scegli una data sul calendario e prenota il tuo posto in pochi passaggi.', 'fioridiluce'); ?></p>
    </div>
</section>

<section class="section section--tight">
    <div class="container">
        <?php echo do_shortcode('[fdl_calendario]'); ?>
    </div>
</section>

<section class="section section--sand">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow"><?php esc_html_e('Come funziona', 'fioridiluce'); ?></p>
            <h2><?php esc_html_e('Prenotare il tuo posto è semplice', 'fioridiluce'); ?></h2>
        </div>
        <ol class="steps">
            <li class="step reveal">
                <span class="step__num" aria-hidden="true">1</span>
                <h3><?php esc_html_e('Scegli la data', 'fioridiluce'); ?></h3>
                <p><?php esc_html_e('Consulta il calendario, filtra per sede e apri la scheda dell’evento che ti interessa.', 'fioridiluce'); ?></p>
            </li>
            <li class="step reveal">
                <span class="step__num" aria-hidden="true">2</span>
                <h3><?php esc_html_e('Compila il modulo', 'fioridiluce'); ?></h3>
                <p><?php esc_html_e('Indica nome, email e numero di partecipanti: l’evento viene preselezionato per te.', 'fioridiluce'); ?></p>
            </li>
            <li class="step reveal">
                <span class="step__num" aria-hidden="true">3</span>
                <h3><?php esc_html_e('Ricevi la conferma', 'fioridiluce'); ?></h3>
                <p><?php esc_html_e('Ti rispondiamo via email con conferma, orario e indicazioni per raggiungere la sede.', 'fioridiluce'); ?></p>
            </li>
        </ol>
        <p class="mt-2"><a class="btn btn--primary" href="<?php echo esc_url(fdl_page_url('prenota')); ?>"><?php esc_html_e('Vai al modulo di prenotazione', 'fioridiluce'); ?></a></p>
    </div>
</section>

<?php if ($passati) : ?>
<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow"><?php esc_html_e('Archivio', 'fioridiluce'); ?></p>
            <h2><?php esc_html_e('Eventi passati', 'fioridiluce'); ?></h2>
            <p class="lead"><?php esc_html_e('Un estratto degli incontri già realizzati: seminari, corsi e presentazioni organizzati con il territorio.', 'fioridiluce'); ?></p>
        </div>
        <div class="past-events">
            <?php foreach ($passati as $ev) : ?>
                <details class="past-event">
                    <summary>
                        <span class="past-event__date"><?php echo esc_html(gmdate('j', strtotime($ev['inizio'])) . ' ' . fdl_mesi()[(int) gmdate('n', strtotime($ev['inizio']))] . ' ' . gmdate('Y', strtotime($ev['inizio']))); ?></span>
                        <span class="past-event__title"><?php echo esc_html($ev['titolo']); ?></span>
                    </summary>
                    <div class="past-event__body">
                        <?php if ($ev['estratto']) : ?>
                            <p><?php echo esc_html($ev['estratto']); ?></p>
                        <?php endif; ?>
                        <p class="field__hint">
                            <?php echo esc_html(trim(implode(' · ', array_filter([$ev['luogo'], $ev['citta']])))); ?>
                        </p>
                        <p><a class="link-arrow" href="<?php echo esc_url($ev['url']); ?>"><?php esc_html_e('Leggi la scheda', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section--plum050">
    <div class="container">
        <div class="cta-band reveal">
            <div class="cta-band__inner">
                <div>
                    <h2><?php esc_html_e('Organizziamo un evento insieme?', 'fioridiluce'); ?></h2>
                    <p><?php esc_html_e('Scuole, associazioni e amministrazioni: costruiamo percorsi di prevenzione su misura per il vostro territorio.', 'fioridiluce'); ?></p>
                </div>
                <div class="cta-band__actions">
                    <a class="btn btn--light btn--lg" href="<?php echo esc_url(fdl_page_url('contatti')); ?>"><?php esc_html_e('Scrivici', 'fioridiluce'); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
get_footer();
