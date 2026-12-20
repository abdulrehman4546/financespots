<?php
/**
 * Renders the editorial content for tools that have an entry in
 * tool-content-data.php, feeds the FAQPage schema from the same data, and
 * syncs the matching Rank Math meta (title, description, focus keywords).
 *
 * @package financespots
 */
defined( 'ABSPATH' ) || exit;

require_once get_template_directory() . '/inc/tool-content-data.php';

/** Content record for a tool post (by slug), or null. */
function fs_tool_content_for( $post_id = null ) {
    $post = get_post( $post_id ?: get_the_ID() );
    if ( ! $post || 'fs_tool' !== $post->post_type ) return null;
    $all = fs_tool_content_data();
    return $all[ $post->post_name ] ?? null;
}

/** Short direct answer, shown right under the H1, before the calculator (AEO/GEO: the answer a crawler or AI Overview sees first). */
function fs_render_tool_quick_answer( $c ) {
    if ( empty( $c['answer'] ) ) return;
    echo '<div class="fst-answer" id="quick-answer"><strong class="fst-answer__label">Quick answer</strong><p>' . esc_html( $c['answer'] ) . '</p></div>';
}

/**
 * wp_kses_post() plus the small set of static SVG elements used for inline
 * diagrams in tool content sections (no scripts, no event handlers, no hrefs).
 */
function fs_tool_kses( $html ) {
    static $allowed = null;
    if ( null === $allowed ) {
        $shape   = [ 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-dasharray' => true, 'opacity' => true, 'class' => true ];
        $allowed = wp_kses_allowed_html( 'post' );
        $allowed['svg']   = [ 'viewbox' => true, 'width' => true, 'height' => true, 'role' => true, 'aria-labelledby' => true, 'focusable' => true, 'class' => true, 'preserveaspectratio' => true ];
        $allowed['title'] = [ 'id' => true ];
        $allowed['desc']  = [ 'id' => true ];
        $allowed['g']     = $shape + [ 'text-anchor' => true, 'font-size' => true, 'font-weight' => true ];
        $allowed['rect']  = $shape + [ 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true ];
        $allowed['line']  = $shape + [ 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true ];
        $allowed['text']  = $shape + [ 'x' => true, 'y' => true, 'text-anchor' => true, 'font-size' => true, 'font-weight' => true ];
    }
    return wp_kses( $html, $allowed );
}

/** Full article-style content below the calculator. */
function fs_render_tool_content( $c ) {
    $post_id = get_the_ID();
    $focus   = $c['focus'];
    ?>
<section class="fst-content" aria-label="About this calculator">
  <div class="container fst-content__inner">
    <p class="fst-content__meta">Maintained by <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">FinanceSpots</a> &middot; Updated <time datetime="<?php echo esc_attr( get_the_modified_date( 'c', $post_id ) ); ?>"><?php echo esc_html( get_the_modified_date( 'F j, Y', $post_id ) ); ?></time></p>

    <h2>How to use this <?php echo esc_html( $focus ); ?></h2>
    <ol class="fst-steps">
      <?php foreach ( $c['steps'] as $step ) echo '<li>' . esc_html( $step ) . '</li>'; ?>
    </ol>

    <h2>The math behind the result</h2>
    <?php echo wp_kses_post( $c['formula'] ); ?>

    <h2>Worked example</h2>
    <?php echo wp_kses_post( $c['example'] ); ?>

    <?php foreach ( $c['sections'] as $sec ) : ?>
      <h2><?php echo esc_html( $sec[0] ); ?></h2>
      <?php echo fs_tool_kses( $sec[1] ); ?>
    <?php endforeach; ?>

    <h2>Key terms</h2>
    <dl class="fst-terms">
      <?php foreach ( $c['terms'] as $t ) echo '<dt>' . esc_html( $t[0] ) . '</dt><dd>' . esc_html( $t[1] ) . '</dd>'; ?>
    </dl>

    <h2>Frequently asked questions</h2>
    <div class="fst-faq">
      <?php foreach ( $c['faqs'] as $f ) : ?>
        <h3><?php echo esc_html( $f[0] ); ?></h3>
        <p><?php echo esc_html( $f[1] ); ?></p>
      <?php endforeach; ?>
    </div>

    <?php if ( ! empty( $c['sources'] ) ) : ?>
    <h2>Sources and further reading</h2>
    <ul class="fst-sources">
      <?php foreach ( $c['sources'] as $s ) echo '<li><a href="' . esc_url( $s[1] ) . '" rel="noopener" target="_blank">' . esc_html( $s[0] ) . '</a></li>'; ?>
    </ul>
    <?php endif; ?>

    <?php
    $links = [];
    foreach ( (array) ( $c['related'] ?? [] ) as $slug ) {
        $rel = get_page_by_path( $slug, OBJECT, 'fs_tool' );
        if ( $rel && 'publish' === $rel->post_status ) {
            $links[] = '<li><a href="' . esc_url( get_permalink( $rel ) ) . '">' . esc_html( get_the_title( $rel ) ) . '</a></li>';
        }
    }
    if ( $links ) echo '<h2>Related calculators</h2><ul class="fst-related">' . implode( '', $links ) . '</ul>';

    /* Guides that explain the same topic, so readers (and crawlers) can move from a calculator to its article */
    $guides = [];
    $map = fs_tool_guide_map();
    $here = get_post_field( 'post_name', get_the_ID() );
    foreach ( (array) ( $map[ $here ] ?? [] ) as $gslug ) {
        $g = get_page_by_path( $gslug, OBJECT, 'post' );
        if ( $g && 'publish' === $g->post_status ) {
            $guides[] = '<li><a href="' . esc_url( get_permalink( $g ) ) . '">' . esc_html( get_the_title( $g ) ) . '</a></li>';
        }
    }
    if ( $guides ) echo '<h2>Related guides</h2><ul class="fst-related">' . implode( '', $guides ) . '</ul>';
    ?>
    <p class="fst-content__disclaimer">Figures in the examples are illustrative and use the inputs shown. Market rates and program rules change; confirm current terms with your lender or the linked official sources before making a decision.</p>
  </div>
</section>
    <?php
}

/** FAQPage schema entity for a tool, built from the content record. */
function fs_tool_content_faq_schema( $c ) {
    $entities = [];
    foreach ( $c['faqs'] as $f ) {
        $entities[] = [
            '@type'          => 'Question',
            'name'           => $f[0],
            'acceptedAnswer' => [ '@type' => 'Answer', 'text' => $f[1] ],
        ];
    }
    return $entities ? [ '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entities ] : null;
}

/**
 * Sync Rank Math meta + hero excerpt for the tools we have copy for.
 * Re-runs automatically whenever tool-content-data.php changes.
 */
function fs_apply_tool_content_seo() {
    $all  = fs_tool_content_data();
    /* Bump this salt whenever the title/meta-building LOGIC below changes
       (not just the data array), so cached postmeta gets regenerated. */
    $logic_version = 'v2-60char-title-cap';
    $hash = md5( $logic_version . wp_json_encode( $all ) );
    if ( get_option( 'fs_tool_content_seo_hash' ) === $hash ) return;

    foreach ( $all as $slug => $c ) {
        $post = get_page_by_path( $slug, OBJECT, 'fs_tool' );
        if ( ! $post ) continue;
        $id    = $post->ID;
        /* Keep the visible title at 60 chars or less. Only add the brand
           suffix if the body already leaves room for it; a 55-60 char
           keyword-rich body on its own is worth more than a clipped one. */
        $title = ( mb_strlen( $c['title'] ) <= 45 ) ? $c['title'] . ' | FinanceSpots' : $c['title'];
        $kw    = implode( ',', array_slice( array_merge( [ $c['focus'] ], $c['secondary'] ), 0, 5 ) );
        update_post_meta( $id, 'rank_math_title', $title );
        update_post_meta( $id, 'rank_math_description', $c['meta'] );
        update_post_meta( $id, 'rank_math_focus_keyword', $kw );
        update_post_meta( $id, 'rank_math_og_title', $title );
        update_post_meta( $id, 'rank_math_og_description', $c['meta'] );
        update_post_meta( $id, 'rank_math_twitter_title', $title );
        update_post_meta( $id, 'rank_math_twitter_description', $c['meta'] );
        if ( $post->post_excerpt !== $c['excerpt'] ) {
            wp_update_post( [ 'ID' => $id, 'post_excerpt' => $c['excerpt'] ] );
        }
    }
    update_option( 'fs_tool_content_seo_hash', $hash, false );
}
add_action( 'init', 'fs_apply_tool_content_seo', 60 );


/** Which blog guides belong with which calculator. */
function fs_tool_guide_map() {
    $debt  = [ 'debt-avalanche-vs-snowball', 'does-debt-consolidation-hurt-your-credit' ];
    $car   = [ 'negative-equity-car-loan-how-to-get-out', 'cash-back-or-low-apr-car-deal' ];
    $stud  = [ 'how-to-pay-off-student-loans-faster-2026', 'rap-vs-tiered-standard-student-loan-plan' ];
    $inv   = [ 'index-fund-investing-beginners-guide-2026' ];
    $ret   = [ 'retirement-planning-how-much-need-2026', 'index-fund-investing-beginners-guide-2026' ];
    $save  = [ 'emergency-fund-how-much-where-to-keep-2026', 'how-to-save-10000-in-6-months-2026' ];
    $home  = [ 'first-time-home-buyer-guide-2026', 'va-loan-benefits-complete-guide-veterans-2026' ];
    $crypto = [ 'bitcoin-vs-gold-better-investment-2026' ];
    return [
        'debt-consolidation-calculator' => [ 'does-debt-consolidation-hurt-your-credit', 'balance-transfer-vs-personal-loan', 'debt-avalanche-vs-snowball' ],
        'balance-transfer-calculator'   => [ 'balance-transfer-vs-personal-loan', 'does-debt-consolidation-hurt-your-credit', 'debt-avalanche-vs-snowball' ],
        'loan-payoff-calculator'        => array_merge( [ 'debt-avalanche-vs-snowball' ], [ 'how-to-pay-off-student-loans-faster-2026', 'mortgage-recast-vs-refinance' ] ),
        'amortization-calculator'       => [ 'mortgage-recast-vs-refinance', 'should-i-refinance-my-mortgage' ],
        'personal-loan-calculator'      => [ 'does-debt-consolidation-hurt-your-credit', 'balance-transfer-vs-personal-loan', 'how-to-improve-credit-score-fast-2026' ],
        'debt-to-income-ratio-calculator' => [ 'how-to-improve-credit-score-fast-2026', 'first-time-home-buyer-guide-2026' ],
        'student-loan-calculator'       => $stud,
        'student-loan-rap-calculator'   => $stud,
        'auto-loan-calculator'          => $car,
        'negative-equity-car-loan-calculator' => $car,
        'cash-back-vs-low-apr-calculator' => $car,
        'refinance-calculator'          => [ 'negative-equity-car-loan-how-to-get-out', 'first-time-home-buyer-guide-2026', 'mortgage-recast-vs-refinance' ],
        'loan-comparison-calculator'    => [ 'cash-back-or-low-apr-car-deal', 'balance-transfer-vs-personal-loan' ],
        'mortgage-calculator'           => array_merge( $home, [ 'mortgage-recast-vs-refinance' ] ),
        'home-loan-calculator'          => array_merge( $home, [ 'should-i-refinance-my-mortgage', 'mortgage-points-explained' ] ),
        'tax-bonus-calculator'          => [ 'year-end-tax-planning-checklist', 'tax-loss-harvesting' ],
        '401k-early-withdrawal-calculator' => [ 'roth-conversion-before-year-end', 'gift-tax-guide-2026' ],
        'retirement-withdrawal-calculator' => [ 'how-long-will-my-money-last-in-retirement', 'retirement-planning-how-much-need-2026' ],
        'child-tax-credit-calculator'      => [ '2026-federal-tax-brackets', 'year-end-tax-planning-checklist' ],
        'salt-deduction-calculator'         => [ '2026-federal-tax-brackets', 'year-end-tax-planning-checklist' ],
        'senior-deduction-calculator'       => [ '6000-senior-tax-deduction-2026', '2026-federal-tax-brackets', 'retirement-planning-how-much-need-2026' ],
        'auto-loan-interest-deduction-calculator' => [ '2026-federal-tax-brackets', 'used-car-loan-guide' ],
        'bnpl-credit-score-impact-calculator' => [ 'debt-avalanche-vs-snowball', 'does-debt-consolidation-hurt-your-credit' ],
        'estimated-tax-penalty-calculator' => [ '2026-federal-tax-brackets', 'year-end-tax-planning-checklist' ],
        'student-loan-401k-match-calculator' => [ 'year-end-tax-planning-checklist' ],
        '2027-401k-ira-contribution-limit-calculator' => [ '2026-federal-tax-brackets', 'retirement-planning-how-much-need-2026' ],
        '2027-tax-bracket-calculator'   => [ '2026-federal-tax-brackets', 'year-end-tax-planning-checklist', '6000-senior-tax-deduction-2026' ],
        'rv-loan-calculator'                => [ 'used-car-loan-guide', 'cash-back-or-low-apr-car-deal' ],
        'grad-plus-loan-calculator'          => [ 'how-to-pay-off-student-loans-faster-2026', 'rap-vs-tiered-standard-student-loan-plan' ],
        'fha-loan-calculator'           => [ 'first-time-home-buyer-guide-2026' ],
        'va-loan-calculator'            => [ 'va-loan-benefits-complete-guide-veterans-2026', 'first-time-home-buyer-guide-2026' ],
        'va-loan-funding-fee-calculator' => [ 'va-loan-benefits-complete-guide-veterans-2026' ],
        'loan-affordability-calculator' => [ 'first-time-home-buyer-guide-2026', 'how-to-improve-credit-score-fast-2026' ],
        'home-equity-loan-calculator'   => [ 'first-time-home-buyer-guide-2026' ],
        'retirement-savings-calculator' => array_merge( $ret, [ 'social-security-2027-cola-increase' ] ),
        '401k-calculator'               => $ret,
        'ira-calculator'                => $ret,
        'fire-calculator'               => $ret,
        'compound-interest-calculator'  => array_merge( $inv, [ 'trump-accounts-explained' ] ),
        'cagr-calculator'               => $inv,
        'dollar-cost-averaging'         => $inv,
        'portfolio-analyzer'            => $inv,
        'roi-calculator'                => $inv,
        'sharpe-ratio-calculator'       => $inv,
        'dividend-calculator'           => $inv,
        'risk-assessment-tool'          => $inv,
        'emergency-fund-calculator'     => $save,
        'savings-goal-calculator'       => array_merge( $save, [ 'trump-accounts-explained' ] ),
        '52-week-savings-challenge'     => $save,
        'monthly-budget-planner'        => [ '50-30-20-budget-rule-guide-2026', 'how-to-save-10000-in-6-months-2026' ],
        '50-30-20-budget-calculator'    => [ '50-30-20-budget-rule-guide-2026', 'emergency-fund-how-much-where-to-keep-2026' ],
        'net-worth-calculator'          => [ 'retirement-planning-how-much-need-2026', 'emergency-fund-how-much-where-to-keep-2026' ],
        'inflation-calculator'          => [ 'retirement-planning-how-much-need-2026', 'emergency-fund-how-much-where-to-keep-2026' ],
        'present-value-calculator'      => $inv,
        'crypto-converter'              => $crypto,
        'crypto-pl-calculator'          => $crypto,
        'staking-rewards-calculator'    => $crypto,
        'mining-profitability-calculator' => $crypto,
        'nft-roi-calculator'            => $crypto,
        'cardano-staking-calculator'    => array_merge( [ 'how-does-cardano-staking-work' ], $crypto ),
        'polkadot-staking-calculator'   => array_merge( [ 'how-does-polkadot-staking-work' ], $crypto ),
        'cosmos-staking-calculator'     => array_merge( [ 'how-does-cosmos-staking-work' ], $crypto ),
        'income-tax-calculator'         => [ 'retirement-planning-how-much-need-2026', 'social-security-2027-cola-increase' ],
        'social-security-cola-calculator' => [ 'social-security-2027-cola-increase', 'retirement-planning-how-much-need-2026' ],
        'trump-account-calculator'      => [ 'trump-accounts-explained', 'index-fund-investing-beginners-guide-2026' ],
        'usd-to-pkr-converter'          => [ 'best-way-to-send-money-usa-to-pakistan' ],
        'pkr-to-usd-converter'          => [ 'best-way-to-send-money-usa-to-pakistan' ],
        '100-usd-to-pkr'                => [ 'best-way-to-send-money-usa-to-pakistan' ],
        '200-usd-to-pkr'                => [ 'best-way-to-send-money-usa-to-pakistan' ],
        '500-usd-to-pkr'                => [ 'best-way-to-send-money-usa-to-pakistan' ],
        '1000-usd-to-pkr'               => [ 'best-way-to-send-money-usa-to-pakistan' ],
        '2000-usd-to-pkr'               => [ 'best-way-to-send-money-usa-to-pakistan' ],
        '5000-usd-to-pkr'               => [ 'best-way-to-send-money-usa-to-pakistan' ],
    ];
}
