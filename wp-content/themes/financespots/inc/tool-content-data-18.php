<?php
defined( 'ABSPATH' ) || exit;

function fs_tool_content_data_18() {
	return [
		'usd-to-inr-converter' => [
			'focus'     => 'usd to inr converter',
			'secondary' => [ 'dollar to rupee converter', 'usd to indian rupee', 'convert dollars to rupees', 'us dollar to inr rate' ],
			'title'     => 'USD to INR Converter (Live Exchange Rate)',
			'meta'      => 'Convert US Dollars to Indian Rupees at today\'s live mid-market rate. Free, instant, no sign-up -- swap direction for INR to USD too.',
			'excerpt'   => 'Convert US Dollars to Indian Rupees (and back) using today\'s live mid-market exchange rate.',
			'answer'    => 'As of today\'s live mid-market rate, 1 US Dollar converts to Indian Rupees at the rate shown in the calculator above -- enter any amount to see the exact converted total. This is the real bank-to-bank rate; your bank or transfer app will likely add its own margin on top.',
			'steps'     => [
				'Enter the amount you want to convert in the amount box.',
				'Use the Swap button if you want to convert INR to USD instead.',
				'Read the converted amount, the current rate, and the inverse rate.',
				'Compare that mid-market rate against the exact quote your bank, app or exchange counter offers before sending money.',
			],
			'formula'   => '<p><code>INR amount = USD amount x live USD/INR rate</code>. The live rate is pulled from a public exchange-rate feed directly in your browser each time you load this page, so the numbers reflect current market conditions rather than a fixed table.</p>',
			'example'   => '<p>Sample case: converting 500 USD at a sample rate of 89.50 INR per USD gives 500 x 89.50 = 44,750 INR. Your own result will use today\'s real-time rate, which moves throughout the trading day.</p>',
			'sections'  => [
				[ 'Why the "no fee" sender can still cost more', '<p>Most senders quote either a flat/percentage fee or a margin on the exchange rate -- and many quote both without making the exchange-rate part obvious. A transfer advertised as "0% fee" can still take a meaningful cut by offering you a rate that is 2-4% below the real mid-market rate shown here. Always compare the final amount the recipient would actually get, not just the headline fee.</p>' ],
				[ 'Sending money from the US to India', '<p>The US-India corridor is the largest remittance corridor in the world by dollar volume. Costs vary widely between banks, dedicated transfer apps and cash-pickup services -- the right choice depends on how fast the money needs to arrive and whether the recipient has a bank account (most Indian banks support near-instant deposits via UPI-linked transfer partners) or needs cash pickup.</p>' ],
				[ 'Weighted vs. retail exchange rates', '<p>The mid-market rate shown here is the same rate banks use when trading currency between themselves, with no markup added. Retail services -- bank counters, some transfer apps, and airport kiosks -- typically apply their own spread on top, which is why the amount you actually receive is usually a little lower than a pure mid-market calculation.</p>' ],
			],
			'terms'     => [
				[ 'Mid-market rate', 'The real exchange rate at which banks trade currencies with each other, with no retail markup added.' ],
				[ 'Exchange-rate margin', 'The gap between the mid-market rate and the rate a specific bank or app actually offers you -- often the larger hidden cost in a transfer.' ],
			],
			'faqs'      => [
				[ 'Is this the exact rate I will get from my bank?', 'No -- this is the live mid-market rate. Banks and transfer apps normally add their own margin on top, so your actual rate will usually be slightly less favorable than the figure shown here.' ],
				[ 'How often does the rate update?', 'The rate is fetched live each time you load the page or hit Convert, from a public exchange-rate data provider that updates throughout the trading day.' ],
				[ 'Can I convert Indian Rupees back to US Dollars on this page?', 'Yes -- use the Swap button above the amount field to switch the conversion direction.' ],
			],
			'sources'   => [ [ 'open.er-api.com (exchange rate data provider)', 'https://www.exchangerate-api.com/docs/free' ] ],
			'related'   => [ 'usd-to-mxn-converter', 'usd-to-php-converter', 'usd-to-pkr-converter', 'pkr-to-usd-converter' ],
		],
	];
}
