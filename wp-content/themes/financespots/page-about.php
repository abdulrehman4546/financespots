<?php
/**
 * Template Name: About Us
 */
get_header();
?>

<div class="fs-about-page">

    <!-- Hero -->
    <section class="fs-about-hero">
        <div class="container">
            <div class="fs-about-hero__inner">
                <span class="fs-badge fs-badge--green">&#128075; Our Story</span>
                <h1 class="fs-about-hero__title">We Make Financial<br><span class="fs-about-hero__accent">Clarity Simple</span></h1>
                <p class="fs-about-hero__desc">FinanceSpots is a free platform built to give everyone -- regardless of income or background -- access to clear financial calculators and plain-English guides.</p>
                <div class="fs-about-hero__stats">
                    <div class="fs-about-stat"><span class="fs-about-stat__num"><?php echo wp_count_posts('fs_tool')->publish; ?>+</span><span class="fs-about-stat__lbl">Free Tools</span></div>
                    <div class="fs-about-stat"><span class="fs-about-stat__num"><?php echo (int) wp_count_posts('post')->publish; ?></span><span class="fs-about-stat__lbl">Guides</span></div>
                    <div class="fs-about-stat"><span class="fs-about-stat__num">100%</span><span class="fs-about-stat__lbl">Free to Use</span></div>
                    <div class="fs-about-stat"><span class="fs-about-stat__num">No</span><span class="fs-about-stat__lbl">Sign-up Needed</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission -->
    <section class="fs-about-section">
        <div class="container">
            <div class="fs-about-two-col">
                <div class="fs-about-two-col__text">
                    <span class="fs-badge fs-badge--green">&#127919; Our Mission</span>
                    <h2>Financial Tools That Work For Everyone</h2>
                    <p>Most financial tools are either too expensive, too complicated, or hidden behind paywalls and aggressive upsells. We built FinanceSpots to change that.</p>
                    <p>Every calculator on our platform is completely free, runs instantly in your browser, and requires absolutely no account creation. We believe financial clarity is a right, not a premium feature.</p>
                    <p>Whether you are calculating your first mortgage, trying to pay off credit card debt, or planning for retirement -- you can run the same kind of math a planner would use and check the numbers for yourself. The site is supported by advertising, which is how we keep every tool free.</p>
                </div>
                <div class="fs-about-two-col__visual">
                    <div class="fs-about-mission-card">
                        <div class="fs-about-mission-item"><span class="fs-about-mission-icon">&#9989;</span><span>No account required</span></div>
                        <div class="fs-about-mission-item"><span class="fs-about-mission-icon">&#9989;</span><span>No hidden fees or subscriptions</span></div>
                        <div class="fs-about-mission-item"><span class="fs-about-mission-icon">&#9989;</span><span>We do not sell the numbers you enter</span></div>
                        <div class="fs-about-mission-item"><span class="fs-about-mission-icon">&#9989;</span><span>All calculations run in your browser</span></div>
                        <div class="fs-about-mission-item"><span class="fs-about-mission-icon">&#9989;</span><span>A plain-English guide with sources for every tool</span></div>
                        <div class="fs-about-mission-item"><span class="fs-about-mission-icon">&#9989;</span><span>Print and PDF export on the tool pages</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Founder -->
    <section class="fs-about-section fs-about-section--dark">
        <div class="container">
            <div class="fs-about-founder">
                <div class="fs-about-founder__avatar">
                    <div class="fs-about-founder__initials">AR</div>
                </div>
                <div class="fs-about-founder__content">
                    <span class="fs-badge fs-badge--green">&#128075; Founder</span>
                    <h2 class="fs-about-founder__name">Abdul</h2>
                    <p class="fs-about-founder__role">Founder & Developer, FinanceSpots &middot; United States</p>
                    <p>FinanceSpots is built and run by Keira Lake, who is personally responsible for every calculator, every guide and every number published on this site. Every figure is checked directly against a primary source — IRS publications and revenue procedures, the Social Security Administration, the CFPB, and current Treasury and Federal Reserve data — and every calculator is tested against independent, hand-worked examples before it goes live. FinanceSpots is not a licensed financial adviser, tax professional or lender, and nothing here is personal advice. You can read our full fact-checking and correction process in our <a href="<?php echo esc_url(home_url('/editorial-policy/')); ?>" style="color:#10B981;">editorial policy</a>, or reach out any time at <a href="mailto:info@financespots.com" style="color:#10B981;">info@financespots.com</a>.</p>
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="fs-about-contact-btn">Get In Touch &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contributing writer -->
    <section class="fs-about-section fs-about-section--dark">
        <div class="container">
            <div class="fs-about-founder">
                <div class="fs-about-founder__avatar">
                    <img src="https://financespots.com/wp-content/uploads/2026/11/keira-lake-author-photo.png" alt="Keira Lake" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                </div>
                <div class="fs-about-founder__content">
                    <span class="fs-badge fs-badge--green">&#128221; Contributing Writer</span>
                    <h2 class="fs-about-founder__name">Keira Lake</h2>
                    <p class="fs-about-founder__role">Financial Content Reviewer &middot; Dorchester, England, UK</p>
                    <p>Keira Lake contributes to FinanceSpots' guides and reviews the numeric worked examples on our calculator pages for accuracy. She is AAT (Association of Accounting Technicians) Level 2 qualified and currently training toward AAT Level 3, and works professionally as a Financial Assistant at Dorchester Town Council and as a Bookkeeper and Internal Auditor at Fluid Financial Services, where her day-to-day work includes bank reconciliations, invoicing, VAT checks, and financial audits for UK local-government bodies. She is also a Co-Founder of Young Voices of AAT and serves as an AAT Advocate.</p>
                    <p>Keira is not a licensed U.S. tax professional or financial adviser; her role at FinanceSpots is checking that the arithmetic and worked examples on each page are correct and reproducible, not providing personal financial advice. All U.S.-specific figures (tax brackets, contribution limits, benefit amounts) are still sourced and checked directly against primary agencies such as the IRS, Social Security Administration, and CFPB, as described in our <a href="<?php echo esc_url(home_url('/editorial-policy/')); ?>" style="color:#10B981;">editorial policy</a>.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="fs-about-section">
        <div class="container">
            <div class="fs-about-section-header">
                <span class="fs-badge fs-badge--green">&#10024; What We Stand For</span>
                <h2>Our Core Values</h2>
            </div>
            <div class="fs-about-values">
                <div class="fs-about-value-card">
                    <div class="fs-about-value-icon">&#128275;</div>
                    <h3>Radical Transparency</h3>
                    <p>Every formula we use is explained. We show our work so you understand the numbers, not just the output.</p>
                </div>
                <div class="fs-about-value-card">
                    <div class="fs-about-value-icon">&#9889;</div>
                    <h3>Speed & Simplicity</h3>
                    <p>No signups and no complexity. Enter your numbers and the results update instantly as you type.</p>
                </div>
                <div class="fs-about-value-card">
                    <div class="fs-about-value-icon">&#128274;</div>
                    <h3>Your Privacy First</h3>
                    <p>The calculators run in your browser, so the numbers you enter are not sent to us. The site does use advertising cookies from Google, described in our Privacy Policy.</p>
                </div>
                <div class="fs-about-value-card">
                    <div class="fs-about-value-icon">&#127891;</div>
                    <h3>Education Built In</h3>
                    <p>Every tool comes with a plain-English guide that explains the concept, shows the formula and a worked example, and links to official sources.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Internal Links Section -->
    <section class="fs-about-section" style="padding:40px 0;">
        <div class="container">
            <div style="background:#131929;border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:28px 32px;">
                <h3 style="font-size:1rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;margin:0 0 18px;">&#128279; Explore FinanceSpots</h3>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;">
                    <a href="<?php echo esc_url(home_url('/all-tools/')); ?>" style="display:flex;align-items:center;gap:8px;background:rgba(16,185,129,.06);border:1px solid rgba(16,185,129,.18);border-radius:10px;padding:12px 16px;text-decoration:none;color:#CBD5E1;font-size:.88rem;font-weight:600;transition:background .2s;" onmouseover="this.style.background='rgba(16,185,129,.12)'" onmouseout="this.style.background='rgba(16,185,129,.06)'"><span style="font-size:1rem;">&#129518;</span> Browse All Tools</a>
                    <a href="<?php echo esc_url(home_url('/pricing/')); ?>" style="display:flex;align-items:center;gap:8px;background:rgba(16,185,129,.06);border:1px solid rgba(16,185,129,.18);border-radius:10px;padding:12px 16px;text-decoration:none;color:#CBD5E1;font-size:.88rem;font-weight:600;transition:background .2s;" onmouseover="this.style.background='rgba(16,185,129,.12)'" onmouseout="this.style.background='rgba(16,185,129,.06)'"><span style="font-size:1rem;">&#11088;</span> View Pricing Plans</a>
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" style="display:flex;align-items:center;gap:8px;background:rgba(16,185,129,.06);border:1px solid rgba(16,185,129,.18);border-radius:10px;padding:12px 16px;text-decoration:none;color:#CBD5E1;font-size:.88rem;font-weight:600;transition:background .2s;" onmouseover="this.style.background='rgba(16,185,129,.12)'" onmouseout="this.style.background='rgba(16,185,129,.06)'"><span style="font-size:1rem;">&#128233;</span> Contact Us</a>
                    <a href="<?php echo esc_url(home_url('/blog/')); ?>" style="display:flex;align-items:center;gap:8px;background:rgba(16,185,129,.06);border:1px solid rgba(16,185,129,.18);border-radius:10px;padding:12px 16px;text-decoration:none;color:#CBD5E1;font-size:.88rem;font-weight:600;transition:background .2s;" onmouseover="this.style.background='rgba(16,185,129,.12)'" onmouseout="this.style.background='rgba(16,185,129,.06)'"><span style="font-size:1rem;">&#128221;</span> Finance Blog</a>
                    <a href="<?php echo esc_url(home_url('/categories/')); ?>" style="display:flex;align-items:center;gap:8px;background:rgba(16,185,129,.06);border:1px solid rgba(16,185,129,.18);border-radius:10px;padding:12px 16px;text-decoration:none;color:#CBD5E1;font-size:.88rem;font-weight:600;transition:background .2s;" onmouseover="this.style.background='rgba(16,185,129,.12)'" onmouseout="this.style.background='rgba(16,185,129,.06)'"><span style="font-size:1rem;">&#128450;&#65039;</span> Tool Categories</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Tools CTA -->
    <section class="fs-about-cta">
        <div class="container">
            <div class="fs-about-cta__inner">
                <h2>&#128200; Ready to Take Control of Your Finances?</h2>
                <p>Use FinanceSpots to check the numbers behind your money decisions -- completely free.</p>
                <div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center;">
                    <a href="<?php echo esc_url(home_url('/all-tools/')); ?>" class="fs-btn fs-btn--primary fs-btn--lg">Explore All Free Tools &rarr;</a>
                    <a href="<?php echo esc_url(home_url('/blog/')); ?>" class="fs-btn fs-btn--outline fs-btn--lg">Read Finance Guides</a>
                </div>
            </div>
        </div>
    </section>

</div>

<style>
.fs-about-page{background:#0A0F1E;min-height:100vh;}

/* Hero */
.fs-about-hero{padding:90px 0 70px;background:linear-gradient(135deg,#0A0F1E 0%,#131929 60%,#0A0F1E 100%);border-bottom:1px solid rgba(255,255,255,.07);}
.fs-about-hero__inner{text-align:center;max-width:740px;margin:0 auto;}
.fs-about-hero__title{font-size:clamp(2.2rem,4.5vw,3.2rem);font-weight:900;color:#fff;margin:18px 0 14px;line-height:1.15;}
.fs-about-hero__accent{background:linear-gradient(135deg,#10B981,#06B6D4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.fs-about-hero__desc{font-size:1.1rem;color:#94A3B8;line-height:1.7;margin-bottom:40px;}
.fs-about-hero__stats{display:flex;gap:32px;justify-content:center;flex-wrap:wrap;}
.fs-about-stat{text-align:center;}
.fs-about-stat__num{display:block;font-size:2rem;font-weight:900;color:#10B981;line-height:1;}
.fs-about-stat__lbl{display:block;font-size:.78rem;color:#64748B;font-weight:600;margin-top:4px;text-transform:uppercase;letter-spacing:.05em;}

/* Sections */
.fs-about-section{padding:70px 0;}
.fs-about-section--dark{background:#0D1424;}
.fs-about-section-header{text-align:center;margin-bottom:48px;}
.fs-about-section-header h2{font-size:2rem;font-weight:800;color:#fff;margin:12px 0 0;}

/* Two col */
.fs-about-two-col{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;}
@media(max-width:800px){.fs-about-two-col{grid-template-columns:1fr;gap:32px;}}
.fs-about-two-col__text h2{font-size:1.8rem;font-weight:800;color:#fff;margin:12px 0 18px;}
.fs-about-two-col__text p{color:#94A3B8;line-height:1.75;margin-bottom:14px;font-size:.97rem;}

/* Mission card */
.fs-about-mission-card{background:#131929;border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:28px;display:flex;flex-direction:column;gap:14px;}
.fs-about-mission-item{display:flex;align-items:center;gap:12px;color:#CBD5E1;font-size:.92rem;}
.fs-about-mission-icon{font-size:1rem;flex-shrink:0;}

/* Founder */
.fs-about-founder{display:grid;grid-template-columns:auto 1fr;gap:48px;align-items:start;}
@media(max-width:700px){.fs-about-founder{grid-template-columns:1fr;}.fs-about-founder__avatar{margin:0 auto;}}
.fs-about-founder__avatar{width:120px;height:120px;border-radius:50%;background:linear-gradient(135deg,#10B981,#06B6D4);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.fs-about-founder__initials{font-size:2.5rem;font-weight:900;color:#fff;}
.fs-about-founder__name{font-size:1.8rem;font-weight:800;color:#fff;margin:10px 0 4px;}
.fs-about-founder__role{font-size:.88rem;color:#10B981;font-weight:600;margin-bottom:20px;display:block;}
.fs-about-founder__quote{border-left:3px solid #10B981;padding-left:18px;margin:20px 0;font-size:1rem;color:#CBD5E1;line-height:1.75;font-style:italic;}
.fs-about-founder__content p{color:#94A3B8;line-height:1.75;font-size:.95rem;margin-bottom:20px;}
.fs-about-contact-btn{display:inline-flex;align-items:center;gap:6px;background:#10B981;color:#fff;text-decoration:none;padding:11px 24px;border-radius:10px;font-weight:700;font-size:.9rem;transition:background .2s;}
.fs-about-contact-btn:hover{background:#0d9e6f;}

/* Values */
.fs-about-values{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:20px;}
.fs-about-value-card{background:#131929;border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:26px;transition:transform .25s,border-color .25s;}
.fs-about-value-card:hover{transform:translateY(-4px);border-color:rgba(16,185,129,.3);}
.fs-about-value-icon{font-size:2rem;margin-bottom:14px;display:block;}
.fs-about-value-card h3{font-size:1rem;font-weight:700;color:#F1F5F9;margin:0 0 10px;}
.fs-about-value-card p{font-size:.875rem;color:#94A3B8;line-height:1.65;margin:0;}

/* CTA */
.fs-about-cta{padding:70px 0;background:linear-gradient(135deg,#0F2027,#1a3a4a);border-top:1px solid rgba(255,255,255,.07);}
.fs-about-cta__inner{text-align:center;max-width:620px;margin:0 auto;}
.fs-about-cta__inner h2{font-size:1.9rem;font-weight:800;color:#fff;margin-bottom:12px;}
.fs-about-cta__inner p{color:#94A3B8;font-size:1rem;line-height:1.7;margin-bottom:28px;}
</style>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Person",
      "name": "Abdul Rahman",
      "jobTitle": "Founder & Developer",
      "worksFor": { "@type": "Organization", "name": "FinanceSpots" },
      "url": "<?php echo esc_url( home_url( '/about/' ) ); ?>",
      "description": "Founder and developer of FinanceSpots, responsible for every calculator, guide and published figure on the site."
    },
    {
      "@type": "Person",
      "name": "Keira Lake",
      "jobTitle": "Financial Content Reviewer",
      "worksFor": { "@type": "Organization", "name": "FinanceSpots" },
      "url": "<?php echo esc_url( home_url( '/about/' ) ); ?>",
      "description": "Contributing writer and financial content reviewer at FinanceSpots. AAT Level 2 qualified, training toward AAT Level 3. Works as a Financial Assistant at Dorchester Town Council and as a Bookkeeper and Internal Auditor at Fluid Financial Services.",
      "alumniOf": { "@type": "EducationalOrganization", "name": "AAT (Association of Accounting Technicians)" },
      "hasCredential": {
        "@type": "EducationalOccupationalCredential",
        "credentialCategory": "AAT Level 2 Accounting Qualification",
        "recognizedBy": { "@type": "Organization", "name": "Association of Accounting Technicians (AAT)" }
      }
    }
  ]
}
</script>

<?php get_footer(); ?>
