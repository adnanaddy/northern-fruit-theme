<?php
/**
 * Editable content: every text and photo the designed pages use, with the launch copy as defaults.
 * Each entry is key => [label, default, type]. Types: text, textarea, html (inline tags allowed),
 * image (default is a file in assets/img), email, url.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

/**
 * The Customizer sections, in the order they appear.
 *
 * @return array<string, array{title: string, page: string, fields: array<string, array{0: string, 1: string, 2: string}>}>
 */
function nf_content_schema(): array {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}

	$schema = array(
		'nf_contact_info' => array(
			'title'  => 'Contact details',
			'page'   => '',
			'fields' => array(
				'phone_main'     => array( 'Main office phone', '(509) 884-6651', 'text' ),
				'phone_sales'    => array( 'Sales and shipping phone', '(509) 884-3575', 'text' ),
				'phone_icelakes' => array( 'Ice Lakes shipping phone', '(509) 884-3575', 'text' ),
				'phone_fax'      => array( 'Fax', '(509) 884-1990', 'text' ),
				'addr_northern'  => array( 'Northern warehouse address', "220 2nd Street NE\nEast Wenatchee, WA 98802", 'textarea' ),
				'addr_icelakes'  => array( 'Ice Lakes warehouse address', "1647 Rock Island Road\nEast Wenatchee, WA 98802", 'textarea' ),
				'contact_email'  => array( 'Contact form messages go to (leave empty to use the site admin email; separate several with commas)', '', 'text' ),
				'contact_form_shortcode' => array( 'Use a form plugin instead (optional shortcode, for example a Gravity Forms shortcode)', '', 'text' ),
				'footer_line'    => array( 'Footer line', 'Packing and shipping Washington apples and cherries from East Wenatchee since 1928.', 'textarea' ),
			),
		),
		'nf_home'         => array(
			'title'  => 'Home page',
			'page'   => 'home',
			'fields' => array(
				'home_kicker'      => array( 'Hero: small line', 'Since 1928 in East Wenatchee, Washington', 'text' ),
				'home_title'       => array( 'Hero: title', 'The Northern Difference', 'text' ),
				'home_lead'        => array( 'Hero: text', 'Washington apples and cherries from two warehouses on the Columbia. Sized by camera, packed by hand, and owned by the people who run it.', 'textarea' ),
				'home_hero_img'    => array( 'Hero: arch photo', 'cherries.jpg', 'image' ),
				'home_orb_img'     => array( 'Hero: round photo', 'apples-red.jpg', 'image' ),
				'home_statement'   => array( 'Statement', 'Since 1928, Northern has packed apples and cherries in the Wenatchee Valley. The machines have changed many times over. The handshake has not.', 'textarea' ),
				'fact1_num'        => array( 'Fact 1: number', '1928', 'text' ),
				'fact1_text'       => array( 'Fact 1: text', 'Founded by Roy Tedford on Columbia Street', 'text' ),
				'fact2_num'        => array( 'Fact 2: number', '2', 'text' ),
				'fact2_text'       => array( 'Fact 2: text', 'Warehouses, Northern and Ice Lakes', 'text' ),
				'fact3_num'        => array( 'Fact 3: number', '2012', 'text' ),
				'fact3_text'       => array( 'Fact 3: text', 'First UniTec optical cherry sizer in the United States', 'text' ),
				'story_title'      => array( 'Blossom to box: title', 'From blossom to box', 'text' ),
				'story_lead'       => array( 'Blossom to box: text', "Four stops between a spring orchard and a customer's shelf. Every one of them is about eating quality.", 'textarea' ),
				'step1_title'      => array( 'Step 1: title', 'Bloom', 'text' ),
				'step1_text'       => array( 'Step 1: text', "Every season starts in our growers' orchards. What happens in spring decides how the fruit eats in summer and fall.", 'textarea' ),
				'step1_img'        => array( 'Step 1: photo', 'blossom.jpg', 'image' ),
				'step2_title'      => array( 'Step 2: title', 'Harvest', 'text' ),
				'step2_text'       => array( 'Step 2: text', 'Growers pick for flavor and firmness, not color alone. Each one is paid for their own fruit, so quality pays them back.', 'textarea' ),
				'step2_img'        => array( 'Step 2: photo', 'apples-red.jpg', 'image' ),
				'step3_title'      => array( 'Step 3: title', 'The line', 'text' ),
				'step3_text'       => array( 'Step 3: text', 'Greefa and UniTec optical sizers read every piece for size, color and defects. On the apple line, a flap sets each apple down instead of dropping it.', 'textarea' ),
				'step3_img'        => array( 'Step 3: photo', 'granny.jpg', 'image' ),
				'step4_title'      => array( 'Step 4: title', 'The box', 'text' ),
				'step4_text'       => array( 'Step 4: text', 'Hand packers, athletes and artists every one, fill each box. Then it ships from Northern and Ice Lakes to customers around the world.', 'textarea' ),
				'step4_img'        => array( 'Step 4: photo', 'bin.jpg', 'image' ),
				'card_apples_text' => array( 'Apples card: text', 'Greefa iQS4 optical sizing, hand packed', 'text' ),
				'card_apples_img'  => array( 'Apples card: photo', 'apples-trunk.jpg', 'image' ),
				'card_cherries_text' => array( 'Cherries card: text', 'The first UniTec cherry line in the U.S.', 'text' ),
				'card_cherries_img'  => array( 'Cherries card: photo', 'cherries.jpg', 'image' ),
				'beliefs_title'    => array( 'Beliefs: title', 'What we believe', 'text' ),
				'beliefs_lead'     => array( 'Beliefs: text', 'Five beliefs sit above everything at Northern. Here is what each one looks like on an ordinary day.', 'textarea' ),
				'belief1_quote'    => array( 'Belief 1', 'Every member of our team is important.', 'text' ),
				'belief1_proof'    => array( 'Belief 1: what it looks like (bold with <b>)', 'Our leadership team and shareholders are <b>long-time Northern employees</b>, from the packing floor to the sales desk.', 'html' ),
				'belief2_quote'    => array( 'Belief 2', 'Our best partnerships are still built on a handshake.', 'text' ),
				'belief2_proof'    => array( 'Belief 2: what it looks like', 'We marketed apples for Alan and Larry Witte for <b>more than 20 years</b> before buying their warehouse in 2009.', 'html' ),
				'belief3_quote'    => array( 'Belief 3', 'A child reaching for a second apple, cherry or pear is essential to our success.', 'text' ),
				'belief3_proof'    => array( 'Belief 3: what it looks like', 'That is why we sort for <b>flavor and eating quality</b>, not color alone.', 'html' ),
				'belief4_quote'    => array( 'Belief 4', 'Eating quality matters.', 'text' ),
				'belief4_proof'    => array( 'Belief 4: what it looks like', 'Each grower is paid for <b>their own packed boxes</b>, so better fruit earns a better return.', 'html' ),
				'belief5_quote'    => array( 'Belief 5', 'Even the impossible is possible.', 'text' ),
				'belief5_proof'    => array( 'Belief 5: what it looks like', 'In 2012 Northern ran the <b>first UniTec optical cherry sizer in the United States</b>.', 'html' ),
				'belief1_img'      => array( 'Belief 1: photo', 'team/carla-hoffert.jpg', 'image' ),
				'belief2_img'      => array( 'Belief 2: photo', 'bin.jpg', 'image' ),
				'belief3_img'      => array( 'Belief 3: photo', 'apples-red.jpg', 'image' ),
				'belief4_img'      => array( 'Belief 4: photo', 'cherries.jpg', 'image' ),
				'belief5_img'      => array( 'Belief 5: photo', 'granny.jpg', 'image' ),
				'faces_title'      => array( 'Team strip: title', 'The people behind every box', 'text' ),
				'faces_lead'       => array( 'Team strip: text', 'Packers, receivers, orchard crews, sales and the office. These are some of the people who lead the work, and many more carry each season.', 'textarea' ),
				'grow_title'       => array( 'Closing band: title', 'Grow with Northern.', 'text' ),
				'grow_text'        => array( 'Closing band: text', 'Get paid for your own fruit, with a team that answers the phone and a handshake that still means something.', 'textarea' ),
				'band_img'         => array( 'Closing band: photo (also used on the team page)', 'ridge.jpg', 'image' ),
			),
		),
		'nf_apples'       => array(
			'title'  => 'Apples page',
			'page'   => 'apple-program',
			'fields' => array(
				'apples_title'     => array( 'Title', 'Apples', 'text' ),
				'apples_lead'      => array( 'Intro', 'Packed on the gentlest sizing technology we know of, by people who take pride in every box.', 'textarea' ),
				'apples_hero_img'  => array( 'Hero photo', 'apples-red.jpg', 'image' ),
				'apples_s1_title'  => array( 'Section 1: title', 'Greefa iQS Performance Sizer and Sorter', 'text' ),
				'apples_s1_text'   => array( 'Section 1: text (blank line between paragraphs)', "All Northern apples are packed on Greefa sizers, the gentlest packing technology on the planet. IQS4 optical sorting gives more consistent size, color and defect separation.\n\nA flap system sets each apple down instead of dropping it, so there is less bruising between the orchard and the box.", 'textarea' ),
				'apples_s1_img'    => array( 'Section 1: photo', 'apple-line.jpg', 'image' ),
				'apples_s2_title'  => array( 'Section 2: title', 'Every hand packer is an athlete and an artist.', 'text' ),
				'apples_s2_text'   => array( 'Section 2: text', "The talent, focus and pride our Northern and Ice Lakes packers put into each box is what gives customers around the world the same \"wow\" every time they open one.\n\nNorthern's individual account sales system pays growers for the sales of their own apples instead of mixing them into a pool. That gives every grower a reason to deliver better eating quality and flavor.", 'textarea' ),
				'apples_s2_img'    => array( 'Section 2: photo', 'granny.jpg', 'image' ),
				'apples_video'     => array( 'Apple line video (YouTube link)', 'https://www.youtube.com/watch?v=YAh_qBqVKAE', 'url' ),
			),
		),
		'nf_cherries'     => array(
			'title'  => 'Cherries page',
			'page'   => 'cherry-program',
			'fields' => array(
				'cherries_title'    => array( 'Title', 'Cherries', 'text' ),
				'cherries_lead'     => array( 'Intro', 'Home of the first UniTec optical cherry sizer in the United States, with a sales team that sits right beside the line.', 'textarea' ),
				'cherries_hero_img' => array( 'Hero photo', 'cherries.jpg', 'image' ),
				'cherries_s1_title' => array( 'Section 1: title', 'UniTec Cherry Vision 3.0', 'text' ),
				'cherries_s1_text'  => array( 'Section 1: text', "All Northern cherries are packed on UniTec cherry sizers. UniTec, the global leader in optical cherry sizing, installed its first line in the United States at Northern in 2012, and a second one the following year.\n\nNorthern still works with UniTec's research and development team on what comes next for the technology.", 'textarea' ),
				'cherries_s1_img'   => array( 'Section 1: photo', 'blossom.jpg', 'image' ),
				'cherries_s2_title' => array( 'Section 2: title', 'Sales sits beside the cherry line.', 'text' ),
				'cherries_s2_text'  => array( 'Section 2: text', "Cherry season moves fast. Because our sales office is next to the packing line, the team can see changes in quality, volume, sizing, weather and the market as they happen, and respond quickly.\n\nCherry growers are paid on individual account sales, not grower pools. Standing on their own gives each grower more reason to deliver better flavor, firmness and quality.", 'textarea' ),
				'cherries_s2_img'   => array( 'Section 2: photo', 'bin.jpg', 'image' ),
				'cherries_video'    => array( 'Cherry line video (YouTube link)', 'https://www.youtube.com/watch?v=t4Uwq1vU1v4', 'url' ),
			),
		),
		'nf_growers'      => array(
			'title'  => 'Growers page',
			'page'   => 'growers',
			'fields' => array(
				'growers_title'    => array( 'Title', 'Paid for your own fruit.', 'text' ),
				'growers_lead'     => array( 'Intro', 'We believe growers should be paid for producing superior eating quality and flavor, not just color.', 'textarea' ),
				'growers_hero_img' => array( 'Hero photo', 'apples-trunk.jpg', 'image' ),
				'how_title'        => array( 'How it works: title', 'How individual accounts work', 'text' ),
				'how_lead'         => array( 'How it works: text', 'Most packers average growers together in a pool. Northern does not.', 'textarea' ),
				'how1_title'       => array( 'Step 1: title', 'Deliver your fruit', 'text' ),
				'how1_text'        => array( 'Step 1: text', 'Bring your apples or cherries to Northern or Ice Lakes.', 'textarea' ),
				'how2_title'       => array( 'Step 2: title', 'Packed as yours', 'text' ),
				'how2_text'        => array( 'Step 2: text', 'Your packed boxes stay on your own account instead of a pool.', 'textarea' ),
				'how3_title'       => array( 'Step 3: title', 'Sold by our team', 'text' ),
				'how3_text'        => array( 'Step 3: text', 'Our sales team markets the fruit to customers around the world.', 'textarea' ),
				'how4_title'       => array( 'Step 4: title', 'Credited to you', 'text' ),
				'how4_text'        => array( 'Step 4: text', 'The actual selling price, including any adjustments on arrival, is credited to your account.', 'textarea' ),
				'return_title'     => array( 'Pay comparison: title', 'Better fruit, better return.', 'text' ),
				'return_text'      => array( 'Pay comparison: text', "In a pool, every grower gets the same average. The best fruit pays for the rest. On an individual account, each grower earns what their own fruit sells for.\n\nWe believe this gives every grower a real reason to produce higher and more consistent quality.", 'textarea' ),
			),
		),
		'nf_food_safety'  => array(
			'title'  => 'Food safety',
			'page'   => 'food-safety',
			'fields' => array(
				'fs_title' => array( 'Title', 'Food safety', 'text' ),
				'fs_text'  => array( 'Text', "Northern's growers and warehouses are food safety certified under one or more of these programs. Our sales team can send the details.", 'textarea' ),
				'fs_certs' => array( 'Certifications (comma separated)', 'USDA, SQF, GlobalG.A.P.', 'text' ),
			),
		),
		'nf_story'        => array(
			'title'  => 'Our story page',
			'page'   => 'history',
			'fields' => array(
				'story_page_title' => array( 'Title', 'Since 1928', 'text' ),
				'story_page_lead'  => array( 'Intro', 'A family company for 45 years. Then a company of its own people.', 'textarea' ),
				'story_hero_img'   => array( 'Hero photo', 'blossom.jpg', 'image' ),
				'tl1_year'  => array( 'Timeline 1: year or word', '1928', 'text' ),
				'tl1_title' => array( 'Timeline 1: title', 'Roy Tedford opens Northern', 'text' ),
				'tl1_text'  => array( 'Timeline 1: text', 'Apples and cherries go out from a brick warehouse on Columbia Street in Wenatchee.', 'textarea' ),
				'tl2_year'  => array( 'Timeline 2: year or word', '45 years', 'text' ),
				'tl2_title' => array( 'Timeline 2: title', 'Roy, Rex and Duane', 'text' ),
				'tl2_text'  => array( 'Timeline 2: text', 'Roy, his son Rex and his grandson Duane pack and ship apples and cherries from Columbia Street for three generations.', 'textarea' ),
				'tl3_year'  => array( 'Timeline 3: year or word', 'Then', 'text' ),
				'tl3_title' => array( 'Timeline 3: title', 'The sales manager buys the company', 'text' ),
				'tl3_text'  => array( 'Timeline 3: text', 'After Duane died in a plane crash, sales manager Jim Pauly bought Northern with two partners, Al Chandler and Jim Fulleton.', 'textarea' ),
				'tl4_year'  => array( 'Timeline 4: year or word', '1975', 'text' ),
				'tl4_title' => array( 'Timeline 4: title', 'Across the river', 'text' ),
				'tl4_text'  => array( 'Timeline 4: text', 'Northern buys the Mann and Farrington warehouse and moves to East Wenatchee.', 'textarea' ),
				'tl5_year'  => array( 'Timeline 5: year or word', '2009', 'text' ),
				'tl5_title' => array( 'Timeline 5: title', 'Ice Lakes', 'text' ),
				'tl5_text'  => array( 'Timeline 5: text', 'After marketing apples for Alan and Larry Witte for more than 20 years, Northern buys the Witte Orchards warehouse and renames it Ice Lakes.', 'textarea' ),
				'tl6_year'  => array( 'Timeline 6: year or word', '2012', 'text' ),
				'tl6_title' => array( 'Timeline 6: title', 'A first for the country', 'text' ),
				'tl6_text'  => array( 'Timeline 6: text', 'UniTec installs its first U.S. optical cherry sizer at Northern. A second line follows in 2013.', 'textarea' ),
				'tl7_year'  => array( 'Timeline 7: year or word', 'Today', 'text' ),
				'tl7_title' => array( 'Timeline 7: title', 'Owned by the people who run it', 'text' ),
				'tl7_text'  => array( 'Timeline 7: text', "Northern's leadership team and shareholders are all key long-term employees.", 'textarea' ),
				'tl8_year'  => array( 'Timeline 8 (optional): year or word', '', 'text' ),
				'tl8_title' => array( 'Timeline 8: title', '', 'text' ),
				'tl8_text'  => array( 'Timeline 8: text', '', 'textarea' ),
				'owners_title' => array( 'Owners: title', 'The owners today', 'text' ),
				'owners_lead'  => array( 'Owners: text', 'Long-time employees who lead Northern and own a share of it.', 'textarea' ),
			),
		),
		'nf_paths'        => array(
			'title'  => 'Home page: How can we help',
			'page'   => 'home',
			'fields' => array(
				'paths_title' => array( 'Title', 'How can we help?', 'text' ),
				'paths_lead'  => array( 'Intro', "Tell us what brings you here and we'll point you to the right people.", 'textarea' ),
				'path1_title' => array( 'Buyers card: title', 'I buy fruit', 'text' ),
				'path1_text'  => array( 'Buyers card: text', 'Retail, wholesale or export. Our sales team sits beside the cherry line and knows what is packing today.', 'textarea' ),
				'path2_title' => array( 'Growers card: title', 'I grow fruit', 'text' ),
				'path2_text'  => array( 'Growers card: text', 'Get paid for your own fruit, not a pool average. Tell us about your orchard and we will call you.', 'textarea' ),
				'path3_title' => array( 'Job seekers card: title', "I'm looking for work", 'text' ),
				'path3_text'  => array( 'Job seekers card: text', 'Packing, receiving, the orchards and the office. Every member of our team is important.', 'textarea' ),
			),
		),
		'nf_grow'         => array(
			'title'  => 'Become a grower page',
			'page'   => 'become-a-grower',
			'fields' => array(
				'bg_title'       => array( 'Title', 'Grow with Northern.', 'text' ),
				'bg_lead'        => array( 'Intro', 'Tell us about your orchard. Our team will call you to talk about packing and selling your fruit on your own account.', 'textarea' ),
				'bg_hero_img'    => array( 'Hero photo', 'blossom.jpg', 'image' ),
				'bg_step1_title' => array( 'Step 1: title', 'Tell us about your orchard', 'text' ),
				'bg_step1_text'  => array( 'Step 1: text', 'It takes about two minutes.', 'text' ),
				'bg_step2_title' => array( 'Step 2: title', 'We call you', 'text' ),
				'bg_step2_text'  => array( 'Step 2: text', 'Someone from our team gets in touch to talk about your fruit.', 'text' ),
				'bg_step3_title' => array( 'Step 3: title', 'We talk it through', 'text' ),
				'bg_step3_text'  => array( 'Step 3: text', 'How individual accounts work, timing for your crop, and what comes next.', 'text' ),
			),
		),
		'nf_careers'      => array(
			'title'  => 'Careers page',
			'page'   => 'careers',
			'fields' => array(
				'jobs_title'       => array( 'Title', 'Work with us.', 'text' ),
				'jobs_lead'        => array( 'Intro', 'Every hand packer is an athlete and an artist. We hire for the packing floor, receiving, the orchards and the office.', 'textarea' ),
				'jobs_hero_img'    => array( 'Hero photo', 'granny.jpg', 'image' ),
				'jobs_areas_title' => array( 'Areas: title', 'Where you could work', 'text' ),
				'jobs_areas_lead'  => array( 'Areas: intro', 'Openings change through the season. Call the office to ask what is open now.', 'textarea' ),
				'job1_title'       => array( 'Area 1: title', 'Packing floor', 'text' ),
				'job1_text'        => array( 'Area 1: text', 'Hand packing, sorting and running the lines at Northern and Ice Lakes.', 'textarea' ),
				'job2_title'       => array( 'Area 2: title', 'Receiving and cold storage', 'text' ),
				'job2_text'        => array( 'Area 2: text', 'Receiving bins from growers, refrigeration, and keeping fruit at its best.', 'textarea' ),
				'job3_title'       => array( 'Area 3: title', 'Orchards', 'text' ),
				'job3_text'        => array( 'Area 3: text', 'Orchard work alongside our field team, through the growing season.', 'textarea' ),
				'job4_title'       => array( 'Area 4: title (leave empty to hide)', 'Office', 'text' ),
				'job4_text'        => array( 'Area 4: text', 'Sales, accounting, payroll, human resources and administration.', 'textarea' ),
			),
		),
		'nf_team'         => array(
			'title'  => 'Team page',
			'page'   => 'team',
			'fields' => array(
				'team_title'    => array( 'Title', 'Every member of our team is important.', 'text' ),
				'team_lead'     => array( 'Intro', 'These are the people who lead the work. Behind them are the packers and crews who carry every season.', 'textarea' ),
				'team_hero_img' => array( 'Hero photo', 'apples-trunk.jpg', 'image' ),
				'cf_title'      => array( 'Contact form: title', 'Contact us.', 'text' ),
				'cf_lead'       => array( 'Contact form: text', 'Buying fruit, growing with us, or looking for work? Send us a note and the right person at Northern will get back to you.', 'textarea' ),
			),
		),
		'nf_contact'      => array(
			'title'  => 'Contact and directions pages',
			'page'   => 'contact',
			'fields' => array(
				'contact_title'    => array( 'Contact: title', 'Come see us.', 'text' ),
				'contact_lead'     => array( 'Contact: intro', 'Both warehouses are in East Wenatchee, Washington. Look for the bins with our number on them.', 'textarea' ),
				'contact_hero_img' => array( 'Contact: hero photo', 'bin.jpg', 'image' ),
				'place1_img'       => array( 'Northern warehouse photo', 'apples-red.jpg', 'image' ),
				'place2_img'       => array( 'Ice Lakes warehouse photo', 'granny.jpg', 'image' ),
				'directions_title' => array( 'Directions: title', 'Directions', 'text' ),
				'directions_lead'  => array( 'Directions: intro', 'Two warehouses, both in East Wenatchee, Washington.', 'textarea' ),
				'map_embed'        => array( 'Directions: Google My Maps embed link (optional)', 'https://www.google.com/maps/d/embed?mid=1k1K4w3tpS8zctsXrENqucdwmDFo', 'url' ),
			),
		),
	);

	return $schema;
}

/**
 * Field definition lookup.
 *
 * @return array{0: string, 1: string, 2: string}|null
 */
function nf_field( string $key ): ?array {
	foreach ( nf_content_schema() as $section ) {
		if ( isset( $section['fields'][ $key ] ) ) {
			return $section['fields'][ $key ];
		}
	}
	return null;
}

/** Raw value of a content field (theme mod, falling back to the launch copy). */
function nf_get( string $key ): string {
	$field = nf_field( $key );
	$value = get_theme_mod( $key, $field ? $field[1] : '' );
	return is_scalar( $value ) ? (string) $value : '';
}

/** Tags allowed in "html" fields. */
function nf_inline_tags(): array {
	return array(
		'b'      => array(),
		'strong' => array(),
		'em'     => array(),
		'i'      => array(),
		'br'     => array(),
		'a'      => array( 'href' => true, 'target' => true, 'rel' => true ),
	);
}

/** Echo a plain text field. */
function nf_t( string $key ): void {
	echo esc_html( nf_get( $key ) );
}

/** Echo a field that may contain bold and links. */
function nf_h( string $key ): void {
	echo wp_kses( nf_get( $key ), nf_inline_tags() );
}

/** Echo a multi-paragraph text field as <p> tags. */
function nf_paras( string $key ): void {
	$blocks = preg_split( "/\n\s*\n/", trim( nf_get( $key ) ) );
	foreach ( array_filter( (array) $blocks ) as $block ) {
		echo '<p>' . wp_kses( nl2br( trim( $block ) ), nf_inline_tags() ) . '</p>';
	}
}

/** URL of an image field: an uploaded attachment, or the bundled launch photo. */
function nf_img( string $key, string $size = 'large' ): string {
	$field = nf_field( $key );
	$value = get_theme_mod( $key, '' );
	if ( is_numeric( $value ) && (int) $value > 0 ) {
		$url = wp_get_attachment_image_url( (int) $value, $size );
		if ( $url ) {
			return $url;
		}
	}
	$file = $field ? $field[1] : '';
	return $file ? get_theme_file_uri( 'assets/img/' . $file ) : '';
}

/**
 * Alt text for an image field. An uploaded photo uses its own alt text from the media library
 * (empty if none was written); the fallback only describes the bundled launch photo.
 */
function nf_img_alt( string $key, string $fallback ): string {
	$value = get_theme_mod( $key, '' );
	if ( is_numeric( $value ) && (int) $value > 0 && wp_get_attachment_image_url( (int) $value ) ) {
		return trim( (string) get_post_meta( (int) $value, '_wp_attachment_image_alt', true ) );
	}
	return $fallback;
}
