<?php
defined( 'ABSPATH' ) || exit;

function fs_tool_content_data_17() {
	return [
		'hsa-contribution-room-calculator' => [
			'focus'     => 'hsa contribution room calculator',
			'secondary' => [ 'hsa contribution limit 2027', 'hsa contribution limit 2026', 'employer hsa contribution limit', 'how much can i contribute to my hsa', 'hsa catch up contribution' ],
			'title'     => 'HSA Contribution Room Calculator (2026 & 2027)',
			'meta'      => 'Estimate remaining HSA room with full-year eligibility for 2026 or 2027, counting employer and personal contributions together, plus the age-55+ catch-up.',
			'excerpt'   => 'Find your remaining HSA contribution room for 2026 or 2027, counting employer and your own contributions against the same annual limit.',
			'answer'    => 'For 2027, the IRS HSA limit is $4,500 for self-only HDHP coverage and $9,000 for family coverage (IRS Rev. Proc. 2026-24), up from $4,400 and $8,750 in 2026 (Rev. Proc. 2025-19). An eligible person who is 55 or older by December 31 can add a $1,000 catch-up to their own HSA. Employer contributions count toward the limit. The estimator covers full-year eligibility with one coverage type and uses your share of the family base limit.',
			'steps'     => [
				'Select the tax year (2026 or 2027) and your HDHP coverage type (self-only or family).',
				'Confirm you were eligible each month with the same coverage. For family coverage, enter your share of the annual base amount if a spouse shares it.',
				'Check the box if you will be 55 or older by December 31 of that tax year.',
				'Enter any employer HSA contributions for the year, including employer matches or a lump-sum "seed" deposit.',
				'Enter your own contributions so far (payroll deferrals plus any direct deposits).',
				'See your total limit, what has been contributed, your remaining room, and whether you have gone over.',
			],
			'formula'   => '<p><code>Total limit = your base allocation (self-only or your share of the family limit) + $1,000 if age 55+</code>.</p><p><code>Remaining room = Total limit − (employer contributions + your own contributions)</code>. If that result is negative, the difference is an excess contribution instead.</p><p>Employer contributions and employee contributions (whether through payroll or made directly) all draw from one single annual limit per IRS Publication 969 -- there is no separate "employer-only" allowance.</p>',
			'example'   => '<p>Sample case: full-year 2027 eligibility, family coverage, age 57, with the entire family base limit allocated to this person:</p><ul><li>Base 2027 family limit: <strong>$9,000</strong></li><li>Age 55+ catch-up: <strong>+$1,000</strong></li><li>Total limit: <strong>$10,000</strong></li><li>Employer contributed: <strong>$1,200</strong></li><li>Employee contributed (payroll) so far: <strong>$6,000</strong></li><li>Used so far: $1,200 + $6,000 = <strong>$7,200</strong></li><li>Remaining room for the year: $10,000 − $7,200 = <strong>$2,800</strong></li></ul><p>If this person instead contributed $11,000 of their own on top of the $1,200 employer amount, used would be $12,200 against a $10,000 limit -- a <strong>$2,200 excess contribution</strong>, which the calculator flags with the 6% excise tax warning.</p>',
			'sections'  => [
				[ 'Why employer contributions count against your limit', '<p>Many people assume the IRS limit only applies to what comes out of their own paycheck, but employer contributions -- including employer matches and lump-sum "seed" deposits at the start of the year -- count toward the exact same annual limit as employee contributions. If your employer contributes $1,000 toward a $4,500 self-only limit, you personally can contribute at most $3,500 more that year, not the full $4,500.</p>' ],
				[ 'What happens if you contribute too much', '<p>Excess HSA contributions are subject to a 6% excise tax for each year the excess stays in the account (IRS Form 5329), on top of normal income tax if the excess was originally deducted. The fix is a corrective withdrawal of the excess amount, plus any earnings it generated, made before your tax filing deadline (including extensions) for that year -- after that deadline, the 6% excise tax applies and keeps applying each year the excess remains.</p>' ],
				[ 'The age-55+ catch-up is not inflation-adjusted', '<p>Unlike the base HSA limits, which the IRS adjusts for inflation most years, the $1,000 catch-up contribution for people 55 and older is a fixed amount set directly in the tax code (26 U.S.C. §223(b)(3)) and has not changed since it was introduced. Each spouse who is 55+ and has their own HSA can claim their own $1,000 catch-up -- a married couple cannot combine both catch-ups into one spouse\'s account.</p>' ],
			],
			'terms'     => [
				[ 'HDHP', 'High-deductible health plan -- the type of health insurance required to be eligible to contribute to an HSA.' ],
				[ 'Catch-up contribution', 'An extra $1,000 a year that HSA owners 55 and older can contribute on top of the standard limit.' ],
				[ 'Excess contribution', 'Any amount contributed above your annual HSA limit, which is subject to a 6% excise tax unless corrected before the tax filing deadline.' ],
			],
			'faqs'      => [
				[ 'Does my spouse\'s HSA contribution count against my limit?', 'Only if you share one family-coverage HSA limit between you. If you are both 55+ and each have your own HSA, each of you can add your own $1,000 catch-up, but it must go into your own account, not your spouse\'s.' ],
				[ 'Can I still contribute for 2026 after the year ends?', 'Yes -- HSA contributions for a given tax year can be made up until that year\'s federal tax filing deadline, typically April 15 of the following year, not counting extensions.' ],
				[ 'Does my employer\'s HSA contribution show up on my W-2?', 'Employer HSA contributions are typically reported in Box 12 with code W on your W-2, combined with any pre-tax payroll contributions you made yourself -- check that figure against what you entered here.' ],
				[ 'What if I switch from self-only to family coverage mid-year?', 'The IRS generally allows a prorated limit based on the number of months under each coverage type, or the full family limit if you had family coverage on December 1 and remain HSA-eligible through the following year (the "last-month rule"). This tool does not apply the last-month rule or estimate partial-year eligibility. See IRS Publication 969 and the instructions for Form 8889. Medicare enrollment can be retroactive, which may also affect eligible months.' ],
			],
			'sources'   => [
				[ 'IRS Revenue Procedure 2026-24 (2027 HSA limits)', 'https://www.irs.gov/pub/irs-drop/rp-26-24.pdf' ],
				[ 'IRS Revenue Procedure 2025-19 (2026 HSA limits)', 'https://www.irs.gov/pub/irs-drop/rp-25-19.pdf' ],
				[ 'IRS Publication 969 (HSAs and other tax-favored health plans)', 'https://www.irs.gov/publications/p969' ],
				[ 'IRS Instructions for Form 8889', 'https://www.irs.gov/instructions/i8889' ],
			],
			'related'   => [ 'ira-calculator', '401k-calculator', '2027-401k-ira-contribution-limit-calculator', 'retirement-savings-calculator', 'income-tax-calculator' ],
		],
	];
}
