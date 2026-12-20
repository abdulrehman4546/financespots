<?php
/**
 * Duplicate tool consolidation.
 *
 * Many tools were the same generic calculator under a different title, which
 * Google treats as duplicate content ("crawled, currently not indexed"). Each
 * duplicate is 301-redirected to the tool that really does the job, removed
 * from sitemaps and hidden from tool listings. The posts stay in the database,
 * so a redirect can be removed here when a real, distinct calculator is built.
 *
 * Kept on purpose (rank in Google today but still show a generic calculator;
 * build a real calculator for each next): property-tax-calculator,
 * ira-calculator, nft-roi-calculator.
 *
 * @package financespots
 */
defined( 'ABSPATH' ) || exit;

function fs_usd_pkr_preset_amounts() {
    return [ 100, 200, 500, 1000, 2000, 5000 ];
}

function fs_tool_redirect_fragment( $slug ) {
    if ( ! preg_match( '/^([0-9]+)-usd-to-pkr$/D', $slug, $match ) ) return '';
    return in_array( (int) $match[1], fs_usd_pkr_preset_amounts(), true ) ? '#amount=' . (int) $match[1] : '';
}

/** old slug => slug of the tool that replaces it */
function fs_tool_redirect_map() {
    return [
        /* budgets */
        'expense-tracker' => 'monthly-budget-planner', 'income-vs-expense-analyzer' => 'monthly-budget-planner',
        'household-budget-calculator' => 'monthly-budget-planner', 'zero-based-budget-calculator' => 'monthly-budget-planner',
        'annual-budget-planner' => 'monthly-budget-planner', 'cash-flow-calculator' => 'monthly-budget-planner',
        'bill-payment-planner' => 'monthly-budget-planner', 'grocery-budget-calculator' => 'monthly-budget-planner',
        'entertainment-budget-calculator' => 'monthly-budget-planner',
        /* compound interest and savings-rate products */
        'investment-growth-calculator' => 'compound-interest-calculator', 'mutual-fund-calculator' => 'compound-interest-calculator',
        'etf-calculator' => 'compound-interest-calculator', 'future-value-calculator' => 'compound-interest-calculator',
        'investment-fee-calculator' => 'compound-interest-calculator',
        'cd-calculator' => 'savings-goal-calculator', 'money-market-calculator' => 'savings-goal-calculator',
        'high-yield-savings-calculator' => 'savings-goal-calculator',
        /* income tax */
        'tax-deduction-estimator' => 'income-tax-calculator', 'tax-bracket-calculator' => 'income-tax-calculator',
        'amt-calculator' => 'income-tax-calculator', 'w-4-calculator' => 'income-tax-calculator',
        'state-tax-calculator' => 'income-tax-calculator', 'tax-withholding-calculator' => 'income-tax-calculator',
        'effective-tax-rate-calculator' => 'income-tax-calculator',
        /* retirement */
        'pension-calculator' => 'retirement-savings-calculator', 'social-security-calculator' => 'retirement-savings-calculator',
        'retirement-income-calculator' => 'retirement-savings-calculator', 'rmd-calculator' => 'retirement-savings-calculator',
        'roth-conversion-calculator' => 'retirement-savings-calculator',
        'early-retirement-calculator' => 'fire-calculator',
        /* currency */
        '100-usd-to-pkr' => 'usd-to-pkr-converter',
        '200-usd-to-pkr' => 'usd-to-pkr-converter',
        '500-usd-to-pkr' => 'usd-to-pkr-converter',
        '1000-usd-to-pkr' => 'usd-to-pkr-converter',
        '2000-usd-to-pkr' => 'usd-to-pkr-converter',
        '5000-usd-to-pkr' => 'usd-to-pkr-converter',

        'historical-exchange-rate' => 'live-currency-converter', 'forex-pip-calculator' => 'live-currency-converter',
        'currency-strength-meter' => 'live-currency-converter', 'cross-rate-calculator' => 'live-currency-converter',
        'travel-money-calculator' => 'live-currency-converter', 'currency-comparison-tool' => 'live-currency-converter',
        /* savings goals */
        'savings-rate-calculator' => 'savings-goal-calculator', 'round-up-savings-calculator' => 'savings-goal-calculator',
        'vacation-savings-calculator' => 'savings-goal-calculator', 'down-payment-savings-calculator' => 'savings-goal-calculator',
        'savings-milestone-tracker' => 'savings-goal-calculator',
        /* portfolio */
        'asset-allocation-calculator' => 'portfolio-analyzer', 'portfolio-rebalancing-tool' => 'portfolio-analyzer',
        'crypto-portfolio-tracker' => 'portfolio-analyzer',
        /* capital gains and crypto */
        'capital-gains-calculator' => 'capital-gains-tax-calculator', 'crypto-tax-calculator' => 'capital-gains-tax-calculator',
        'cryptocurrency-converter' => 'crypto-converter', 'bitcoin-halving-countdown' => 'crypto-converter',
        'stock-return-calculator' => 'roi-calculator', 'crypto-dca-calculator' => 'dollar-cost-averaging',
        'monthly-payment-calculator' => 'amortization-calculator', 'quarterly-tax-calculator' => 'self-employment-tax-calculator',
        'yield-farming-calculator' => 'staking-rewards-calculator',
    ];
}

/** Tools with no matching calculator and no better target: keep reachable, ask Google not to index. */
function fs_tool_noindex_slugs() {
    /* sales-tax, estate-tax, irs-penalty and gas-fee now have real calculators and content, so they are indexable again */
    /* ai-financial-dashboard has no editorial content record (interactive-only page) */
    return [ 'ai-financial-dashboard' ];
}

/* 301 to the replacement tool */
add_action( 'template_redirect', function () {
    if ( ! is_singular( 'fs_tool' ) ) return;
    $map  = fs_tool_redirect_map();
    $slug = get_post_field( 'post_name', get_queried_object_id() );
    if ( ! isset( $map[ $slug ] ) ) return;
    $target = get_page_by_path( $map[ $slug ], OBJECT, 'fs_tool' );
    if ( $target && 'publish' === $target->post_status ) {
        wp_safe_redirect( get_permalink( $target ) . fs_tool_redirect_fragment( $slug ), 301 );
        exit;
    }
}, 1 );

/* 301 for old URLs that 404 outright: legacy /tools/ (plural) paths, and
   consolidated old slugs that never had their own post (so the hook above,
   which requires is_singular('fs_tool'), never runs for them). Google's
   Search Console flagged these as real 404s from old inbound links. */
add_action( 'template_redirect', function () {
    if ( ! is_404() ) return;
    $path = trim( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
    $parts = explode( '/', $path );
    if ( count( $parts ) !== 2 || ! in_array( $parts[0], [ 'tool', 'tools' ], true ) ) return;
    $slug = sanitize_title( $parts[1] );

    $target_slug = null;
    $map = fs_tool_redirect_map();
    if ( isset( $map[ $slug ] ) ) {
        $target_slug = $map[ $slug ];
    } elseif ( get_page_by_path( $slug, OBJECT, 'fs_tool' ) ) {
        $target_slug = $slug; /* real tool, just hit via the old /tools/ (plural) prefix */
    } else {
        /* old slugs with no 1:1 current tool but a clear closest match */
        $aliases = [
            'dividend-reinvestment-calculator' => 'dividend-calculator',
            'investment-return-calculator'     => 'roi-calculator',
        ];
        if ( isset( $aliases[ $slug ] ) ) $target_slug = $aliases[ $slug ];
    }
    if ( ! $target_slug ) return;
    $target = get_page_by_path( $target_slug, OBJECT, 'fs_tool' );
    if ( $target && 'publish' === $target->post_status ) {
        wp_safe_redirect( get_permalink( $target ) . fs_tool_redirect_fragment( $slug ), 301 );
        exit;
    }
}, 0 );

/* IDs of redirected tools (cached per request) */
function fs_redirected_tool_ids() {
    static $ids = null;
    if ( null !== $ids ) return $ids;
    global $wpdb;
    $slugs = array_keys( fs_tool_redirect_map() );
    $ph    = implode( ',', array_fill( 0, count( $slugs ), '%s' ) );
    $ids   = array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'fs_tool' AND post_name IN ($ph)", $slugs ) ) );
    return $ids;
}

/* Hide redirected tools from every front-end listing (archives, grids, widgets, related lists) */
add_action( 'pre_get_posts', function ( $q ) {
    if ( is_admin() || $q->is_singular() ) return;
    $pt = (array) $q->get( 'post_type' );
    if ( ! in_array( 'fs_tool', $pt, true ) && ! $q->get( 'fs_tool_cat' ) && ! $q->is_tax( 'fs_tool_cat' ) && ! $q->is_post_type_archive( 'fs_tool' ) ) return;
    $ids = fs_redirected_tool_ids();
    if ( $ids ) $q->set( 'post__not_in', array_merge( (array) $q->get( 'post__not_in' ), $ids ) );
} );

/* Keep them out of sitemaps */
add_filter( 'rank_math/sitemap/entry', function ( $url, $type, $object ) {
    if ( 'post' === $type && isset( $object->post_type, $object->post_name ) && 'fs_tool' === $object->post_type
        && ( isset( fs_tool_redirect_map()[ $object->post_name ] ) || in_array( $object->post_name, fs_tool_noindex_slugs(), true ) ) ) {
        return false;
    }
    return $url;
}, 10, 3 );

/* noindex for the placeholder-calculator tools */
add_filter( 'rank_math/frontend/robots', function ( $robots ) {
    if ( is_singular( 'fs_tool' ) && in_array( get_post_field( 'post_name', get_queried_object_id() ), fs_tool_noindex_slugs(), true ) ) {
        $robots['index'] = 'noindex';
    }
    return $robots;
} );

/* Links inside post and page content that point at a redirected tool go straight to its replacement,
   so visitors and crawlers skip the 301 hop. Also upgrades the one outbound http:// link to https. */
add_filter( 'the_content', function ( $html ) {
    $html = str_replace( 'href="/debt-to-income-ratio-calculator/"', 'href="/tool/debt-to-income-ratio-calculator/"', $html );
    if ( false === strpos( $html, '/tool/' ) && false === strpos( $html, 'http://www.aboutads.info' ) ) return $html;
    $map = fs_tool_redirect_map() + [
        'debt-to-income-ratio' => 'debt-to-income-ratio-calculator',
        'home-loan-calculator' => 'mortgage-calculator',
        'va-loan-calculator'   => 'va-loan-funding-fee-calculator',
    ];
    $html = str_replace( 'http://www.aboutads.info', 'https://www.aboutads.info', $html );
    return preg_replace_callback( '#(href=["\'])((?:https?://[^"\'/]+)?)/tool/([a-z0-9-]+)/?(["\'])#i', function ( $m ) use ( $map ) {
        $slug = strtolower( $m[3] );
        return isset( $map[ $slug ] ) ? $m[1] . $m[2] . '/tool/' . $map[ $slug ] . '/' . fs_tool_redirect_fragment( $slug ) . $m[4] : $m[0];
    }, $html );
}, 25 );

/* The default Archives and Meta widgets add date-archive links (301 to the homepage) and a login link. */
add_action( 'widgets_init', function () {
    unregister_widget( 'WP_Widget_Archives' );
    unregister_widget( 'WP_Widget_Meta' );
    unregister_widget( 'WP_Widget_Recent_Comments' );
}, 20 );

/* Public tool counts ("64+ tools") must not include the old duplicates that now redirect elsewhere. */
add_filter( 'wp_count_posts', function ( $counts, $type ) {
    if ( 'fs_tool' === $type && ! is_admin() && is_object( $counts ) && isset( $counts->publish ) ) {
        $counts = clone $counts;
        $counts->publish = max( 0, (int) $counts->publish - count( fs_redirected_tool_ids() ) );
    }
    return $counts;
}, 10, 2 );

/* Tool category counts shown on the site ("23 tools") skip the old duplicates that redirect elsewhere. */
function fs_live_term_count( $term_taxonomy_id ) {
    static $cache = [];
    $term_taxonomy_id = (int) $term_taxonomy_id;
    if ( isset( $cache[ $term_taxonomy_id ] ) ) return $cache[ $term_taxonomy_id ];
    global $wpdb;
    $ids  = fs_redirected_tool_ids();
    $excl = $ids ? ' AND p.ID NOT IN (' . implode( ',', array_map( 'intval', $ids ) ) . ')' : '';
    $cache[ $term_taxonomy_id ] = (int) $wpdb->get_var( $wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->term_relationships} tr JOIN {$wpdb->posts} p ON p.ID = tr.object_id WHERE tr.term_taxonomy_id = %d AND p.post_type = 'fs_tool' AND p.post_status = 'publish'{$excl}",
        $term_taxonomy_id
    ) );
    return $cache[ $term_taxonomy_id ];
}
add_filter( 'get_terms', function ( $terms, $taxonomies ) {
    if ( is_admin() || ! in_array( 'fs_tool_cat', (array) $taxonomies, true ) ) return $terms;
    foreach ( (array) $terms as $t ) {
        if ( is_object( $t ) && isset( $t->taxonomy, $t->term_taxonomy_id ) && 'fs_tool_cat' === $t->taxonomy ) $t->count = fs_live_term_count( $t->term_taxonomy_id );
    }
    return $terms;
}, 10, 2 );
add_filter( 'get_term', function ( $term ) {
    if ( ! is_admin() && is_object( $term ) && isset( $term->taxonomy, $term->term_taxonomy_id ) && 'fs_tool_cat' === $term->taxonomy ) {
        $term->count = fs_live_term_count( $term->term_taxonomy_id );
    }
    return $term;
} );

add_action( 'init', function () {
    if ( get_option( 'fs_usd_pkr_presets_consolidated' ) ) return;
    if ( class_exists( '\RankMath\Sitemap\Cache' ) ) {
        \RankMath\Sitemap\Cache::invalidate_storage();
    }
    update_option( 'fs_usd_pkr_presets_consolidated', true );
}, 70 );
