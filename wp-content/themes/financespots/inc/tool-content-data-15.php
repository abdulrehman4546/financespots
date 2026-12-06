<?php
defined( 'ABSPATH' ) || exit;

function fs_tool_content_data_15() {
	return [
		'final-grade-calculator' => [
			'focus'     => 'final grade calculator',
			'secondary' => [ 'what do i need on my final', 'final exam grade calculator', 'grade needed on final exam', 'how to calculate final grade' ],
			'title'     => 'Final Grade Calculator -- What You Need on the Exam',
			'meta'      => 'Find the exact score you need on your final exam to hit your target grade. Enter your current grade and the exam weight for an instant answer.',
			'excerpt'   => 'See exactly what score you need on your final exam to reach the grade you want.',
			'answer'    => 'To find what you need on your final, multiply your current grade by (1 minus the final\'s weight), subtract that from your target grade, then divide by the final\'s weight. For example, with an 85% current grade, a 20% final weight, and a 90% target, you need about 95% on the final exam.',
			'steps'     => [
				'Enter your current grade in the class, as a percentage.',
				'Enter how much the final exam counts toward your overall grade (check your syllabus).',
				'Enter the grade you want to end up with in the class.',
				'The calculator shows the score you need on the final, plus your best- and worst-case final grades.',
			],
			'formula'   => '<p><code>Needed score = (Target grade - Current grade x (1 - Final weight)) / Final weight</code>. This assumes your "current grade" already reflects everything except the final exam.</p>',
			'example'   => '<p>Sample case: a student has an 85% going into finals, the final is worth 20% of the course grade, and they want to finish with a 90%. Carried grade from non-final work: 85% x 0.80 = 68 percentage points. Needed on the final: (90 - 68) / 0.20 = 110% -- not possible, so this student cannot reach a 90% even with a perfect final, and the calculator flags that case and suggests asking about extra credit.</p>',
			'sections'  => [
				[ 'Why your "current grade" matters more than your average', '<p>Most online gradebooks already show a running percentage that excludes the final exam -- that is the number to enter here, not a simple average of your test scores. If your gradebook does not separate the final out yet, you may need to back it out manually: take your overall grade as it stands right now (before the final is recorded) and use that.</p>' ],
				[ 'What if the number you need is over 100%?', '<p>That means it is mathematically impossible to reach your target grade through the final exam alone, even with a perfect score. At that point your realistic options are asking your instructor about extra credit, a curve, or dropped assignments -- or adjusting what grade you are aiming for.</p>' ],
				[ 'Weighted vs. points-based grading', '<p>This calculator assumes a weighted system, where the final counts for a fixed percentage of your grade regardless of how many points it is out of. If your class uses a pure points system instead (everything added up out of a total point pool), the required score will be different -- check your syllabus for which system your instructor uses.</p>' ],
			],
			'terms'     => [
				[ 'Current grade', 'Your grade in the class from everything except the final exam, expressed as a percentage.' ],
				[ 'Final weight', 'The percentage of your overall course grade that the final exam counts for, set by your instructor\'s syllabus.' ],
				[ 'Target grade', 'The overall grade you want to finish the course with.' ],
			],
			'faqs'      => [
				[ 'How do I know my final exam weight?', 'Check your course syllabus -- instructors are generally required to disclose grading breakdowns there. If it is not listed, ask your instructor directly; do not guess, since even a small error changes the required score noticeably.' ],
				[ 'What if my gradebook only shows letter grades?', 'Convert the letter grade to the percentage your school uses (for example, many US schools treat a B+ as 87-89%) and use the midpoint or your instructor\'s stated scale.' ],
				[ 'Can I use this for a final project instead of an exam?', 'Yes -- the math is the same for any single assessment that counts for a fixed percentage of your grade, whether it is an exam, a final paper or a project.' ],
				[ 'Why does it say I cannot reach my target grade?', 'If the needed score comes out above 100%, your current grade combined with the final\'s weight makes that target mathematically unreachable through the exam alone -- see the "best possible final grade" result for the highest grade you could still finish with.' ],
			],
			'sources'   => [],
			'related'   => [],
		],
	];
}
