<?php
/**
 * Starter sites.
 *
 * Each starter site is a complete look for one kind of website: a colour
 * palette, a typography preset, a home page built from patterns, the supporting
 * pages and a matching menu. Applying one writes the style variation into
 * Global Styles, creates the pages and points Settings → Reading at them.
 *
 * No page, post or image is ever deleted: applying a second starter creates a
 * new home page and leaves the previous one in the Pages list. The Global
 * Styles, the header and footer template parts and the theme's own navigation
 * menu are replaced, always by updating the existing post, so what was there
 * before stays in its revision history.
 *
 * @package Unapp
 * @since   2.3.0
 */

defined( 'ABSPATH' ) || exit;

/** Option holding the slug of the starter site last applied. */
const UNAPP_STARTER_OPTION = 'unapp_active_starter';

/** Transient holding the result of the last apply ("done" | "error"). */
const UNAPP_STARTER_RESULT = 'unapp_starter_result';

/**
 * The starter site definitions.
 *
 * @return array[] Keyed by slug.
 */
function unapp_get_starter_sites() {
	$sites = array(
		'saas'      => array(
			'title'    => __( 'SaaS & app', 'unapp' ),
			'summary'  => __( 'The default: a product landing page with product illustrations, features, proof, pricing and clear calls to action.', 'unapp' ),
			'cta'      => _x( 'Explore plans', 'Header call-to-action button', 'unapp' ),
			'cta_page' => 'pricing',
			'style'    => 'indigo',
			'colors'   => 'colors-1-indigo',
			'type'     => 'typography-1-product',
			'swatches' => array( '#5468d8', '#4aca85' ),
			'home'     => 'unapp/demo-saas',
			'footer'   => 'unapp/footer',
			'thumb'    => 'saas',
			'pages'    => array(
				'features' => array(
					'title'    => __( 'Features', 'unapp' ),
					'patterns' => array( 'unapp/page-features' ),
				),
				'pricing'  => array(
					'title'    => __( 'Pricing', 'unapp' ),
					'patterns' => array( 'unapp/page-pricing-full' ),
				),
				'about'    => array(
					'title'    => __( 'About', 'unapp' ),
					'patterns' => array( 'unapp/page-about' ),
				),
				'contact'  => array(
					'title'    => __( 'Contact', 'unapp' ),
					'patterns' => array( 'unapp/page-contact' ),
				),
			),
		),
		'portfolio' => array(
			'title'    => __( 'Portfolio', 'unapp' ),
			'summary'  => __( 'Work first: a project grid, how you run a job, rates, a client quote and what you are booking.', 'unapp' ),
			'cta'      => __( 'Start a project', 'unapp' ),
			'cta_page' => 'contact',
			'style'    => 'mono',
			'colors'   => 'colors-10-mono',
			'type'     => 'typography-2-interface',
			'swatches' => array( '#111111', '#e8e6e1' ),
			'home'     => 'unapp/demo-portfolio',
			'thumb'    => 'portfolio',
			'footer'   => 'unapp/footer-portfolio',
			'pages'    => array(
				'work'    => array(
					'title'    => __( 'Work', 'unapp' ),
					'patterns' => array( 'unapp/portfolio-work-h1', 'unapp/portfolio-process', 'unapp/portfolio-testimonial', 'unapp/portfolio-contact' ),
				),
				'about'   => array(
					'title'    => __( 'About', 'unapp' ),
					'patterns' => array( 'unapp/portfolio-about-h1', 'unapp/portfolio-process', 'unapp/portfolio-services', 'unapp/portfolio-testimonial' ),
				),
				'contact' => array(
					'title'    => __( 'Contact', 'unapp' ),
					'patterns' => array( 'unapp/portfolio-contact-h1', 'unapp/portfolio-services' ),
				),
			),
		),
		'church'    => array(
			'title'    => __( 'Church', 'unapp' ),
			'summary'  => __( 'Service times, what to expect on a first visit, ministries, staff, events, giving and directions.', 'unapp' ),
			'cta'      => __( 'Plan your visit', 'unapp' ),
			'cta_page' => 'visit',
			'style'    => 'stone',
			'colors'   => 'colors-7-stone',
			'type'     => 'typography-3-editorial',
			'swatches' => array( '#7d5f38', '#5cb39a' ),
			'home'     => 'unapp/demo-church',
			'thumb'    => 'church',
			'footer'   => 'unapp/footer-church',
			'pages'    => array(
				'visit'   => array(
					'title'    => __( 'Plan your visit', 'unapp' ),
					'patterns' => array( 'unapp/church-visit-h1', 'unapp/church-times', 'unapp/church-story', 'unapp/church-faq', 'unapp/church-contact' ),
				),
				'about'   => array(
					'title'    => __( 'About us', 'unapp' ),
					'patterns' => array( 'unapp/church-story-h1', 'unapp/church-events', 'unapp/church-beliefs', 'unapp/church-staff', 'unapp/church-cta' ),
				),
				'give'    => array(
					'title'    => __( 'Give', 'unapp' ),
					'patterns' => array( 'unapp/church-giving-h1', 'unapp/church-faq', 'unapp/church-contact' ),
				),
				'contact' => array(
					'title'    => __( 'Contact', 'unapp' ),
					'patterns' => array( 'unapp/church-contact-h1', 'unapp/church-times', 'unapp/church-visit' ),
				),
			),
		),
		'blog'      => array(
			'title'    => __( 'Blog & magazine', 'unapp' ),
			'summary'  => __( 'A masthead, a featured post, category tiles that read your real categories, and a subscribe band.', 'unapp' ),
			'cta'      => __( 'Subscribe', 'unapp' ),
			'cta_page' => 'about',
			'style'    => 'sunset',
			'colors'   => 'colors-3-sunset',
			'type'     => 'typography-3-editorial',
			'swatches' => array( '#c9412c', '#f9a826' ),
			'home'     => 'unapp/demo-blog',
			'thumb'    => 'blog',
			'footer'   => 'unapp/footer-blog',
			'pages'    => array(
				'about'   => array(
					'title'    => __( 'About', 'unapp' ),
					'patterns' => array( 'unapp/blog-about-h1', 'unapp/blog-author-intro', 'unapp/blog-subscribe' ),
				),
				'contact' => array(
					'title'    => __( 'Contact', 'unapp' ),
					'patterns' => array( 'unapp/blog-contact-h1', 'unapp/blog-subscribe' ),
				),
			),
		),
		'fitness'   => array(
			'title'    => __( 'Fitness studio', 'unapp' ),
			'summary'  => __( 'A class timetable, coaches, membership prices, member stories and a free first session.', 'unapp' ),
			'cta'      => __( 'Book a class', 'unapp' ),
			'cta_page' => 'timetable',
			'style'    => 'ember',
			'colors'   => 'colors-8-ember',
			'type'     => 'typography-5-geometric',
			'swatches' => array( '#c23b26', '#f2b705' ),
			'home'     => 'unapp/demo-fitness',
			'thumb'    => 'fitness',
			'footer'   => 'unapp/footer-fitness',
			'pages'    => array(
				'timetable'   => array(
					'title'    => __( 'Timetable', 'unapp' ),
					'patterns' => array( 'unapp/fitness-schedule-h1', 'unapp/fitness-faq', 'unapp/fitness-cta' ),
				),
				'memberships' => array(
					'title'    => __( 'Memberships', 'unapp' ),
					'patterns' => array( 'unapp/fitness-memberships-h1', 'unapp/fitness-testimonials', 'unapp/fitness-location', 'unapp/fitness-faq', 'unapp/fitness-cta' ),
				),
				'contact'     => array(
					'title'    => __( 'Contact', 'unapp' ),
					'patterns' => array( 'unapp/fitness-location-h1', 'unapp/fitness-faq', 'unapp/fitness-cta' ),
				),
			),
		),
		'restaurant' => array(
			'title'    => __( 'Restaurant', 'unapp' ),
			'summary'  => __( 'A plated dish, the week’s menu, the kitchen, reviews, opening hours and a booking band.', 'unapp' ),
			'cta'      => __( 'Request a table', 'unapp' ),
			'cta_page' => 'contact',
			'style'    => 'harvest',
			'colors'   => 'colors-11-harvest',
			'type'     => 'typography-3-editorial',
			'swatches' => array( '#6b6122', '#e2a33c' ),
			'home'     => 'unapp/demo-restaurant',
			'thumb'    => 'restaurant',
			'footer'   => 'unapp/footer-restaurant',
			'pages'    => array(
				'menu'    => array(
					'title'    => __( 'Menu', 'unapp' ),
					'patterns' => array( 'unapp/restaurant-menu-h1', 'unapp/restaurant-kitchen', 'unapp/restaurant-cta' ),
				),
				'about'   => array(
					'title'    => __( 'The kitchen', 'unapp' ),
					'patterns' => array( 'unapp/restaurant-kitchen-h1', 'unapp/restaurant-reviews', 'unapp/restaurant-hours' ),
				),
				'contact' => array(
					'title'    => __( 'Book a table', 'unapp' ),
					'patterns' => array( 'unapp/restaurant-hours-h1', 'unapp/restaurant-booking', 'unapp/restaurant-cta' ),
				),
			),
		),
		'agency'    => array(
			'title'    => __( 'Agency', 'unapp' ),
			'summary'  => __( 'A service-business website with a featured project, capabilities, published rates, the team and an enquiry form.', 'unapp' ),
			'cta'      => __( 'Get an estimate', 'unapp' ),
			'cta_page' => 'contact',
			'style'    => 'slate',
			'colors'   => 'colors-12-slate',
			'type'     => 'typography-4-technical',
			'swatches' => array( '#1f4e56', '#57c2b4' ),
			'home'     => 'unapp/demo-agency',
			'thumb'    => 'agency',
			'footer'   => 'unapp/footer-agency',
			'pages'    => array(
				'work'    => array(
					'title'    => __( 'Work', 'unapp' ),
					'patterns' => array( 'unapp/agency-case-study-h1', 'unapp/agency-clients', 'unapp/agency-services', 'unapp/agency-contact' ),
				),
				'studio'  => array(
					'title'    => __( 'Studio', 'unapp' ),
					'patterns' => array( 'unapp/agency-team-h1', 'unapp/agency-services', 'unapp/agency-engagements' ),
				),
				'contact' => array(
					'title'    => __( 'Start a project', 'unapp' ),
					'patterns' => array( 'unapp/agency-contact-h1', 'unapp/agency-engagements' ),
				),
			),
		),
		'shop'      => array(
			'title'    => __( 'Shop', 'unapp' ),
			'summary'  => __( 'A storefront: hero, newest products, the promises that matter, how it is made and delivery answers. Needs WooCommerce.', 'unapp' ),
			'header'   => 'unapp/header-simple',
			'cta'      => __( 'Shop the collection', 'unapp' ),
			'cta_page' => 'shop',
			'style'    => 'emerald',
			'colors'   => 'colors-2-emerald',
			'type'     => 'typography-5-geometric',
			'swatches' => array( '#12805a', '#f7b32b' ),
			'home'     => 'unapp/demo-shop',
			'thumb'    => 'shop',
			'footer'   => 'unapp/footer-shop',
			'requires' => 'woocommerce/woocommerce.php',
			'pages'    => array(
				'about'    => array(
					'title'    => __( 'How it is made', 'unapp' ),
					'patterns' => array( 'unapp/shop-workshop-h1', 'unapp/shop-promise', 'unapp/shop-cta' ),
				),
				'help'     => array(
					'title'    => __( 'Delivery and returns', 'unapp' ),
					'patterns' => array( 'unapp/shop-faq-h1', 'unapp/shop-promise', 'unapp/shop-contact' ),
				),
				'products' => array(
					'title'    => __( 'New in', 'unapp' ),
					'patterns' => array( 'unapp/shop-featured-h1', 'unapp/shop-promise', 'unapp/shop-cta' ),
				),
			),
		),
		'realestate' => array(
			'title'    => __( 'Property', 'unapp' ),
			'summary'  => __( 'An estate agency: current listings with prices on them, published fees and a valuation enquiry.', 'unapp' ),
			'cta'      => __( 'Book a valuation', 'unapp' ),
			'cta_page' => 'contact',
			'style'    => 'graphite',
			'colors'   => 'colors-4-graphite',
			'type'     => 'typography-3-editorial',
			'swatches' => array( '#3d4351', '#22c8b4' ),
			'home'     => 'unapp/demo-realestate',
			'thumb'    => 'realestate',
			'footer'   => 'unapp/footer-realestate',
			'pages'    => array(
				'listings' => array(
					'title'    => __( 'For sale', 'unapp' ),
					'patterns' => array( 'unapp/realestate-listings-h1', 'unapp/realestate-fees', 'unapp/realestate-valuation' ),
				),
				'fees'     => array(
					'title'    => __( 'Our fees', 'unapp' ),
					'patterns' => array( 'unapp/realestate-fees-h1', 'unapp/realestate-faq', 'unapp/realestate-valuation' ),
				),
				'contact'  => array(
					'title'    => __( 'Book a valuation', 'unapp' ),
					'patterns' => array( 'unapp/realestate-valuation-h1', 'unapp/realestate-fees' ),
				),
			),
		),
		'medical'   => array(
			'title'    => __( 'Practice', 'unapp' ),
			'summary'  => __( 'A clinic or dental practice: treatments in plain English, clinicians with qualifications, patient questions and opening hours.', 'unapp' ),
			'cta'      => __( 'Book an appointment', 'unapp' ),
			'cta_page' => 'contact',
			'style'    => 'slate',
			'colors'   => 'colors-12-slate',
			'type'     => 'typography-2-interface',
			'swatches' => array( '#1f4e56', '#57c2b4' ),
			'home'     => 'unapp/demo-medical',
			'thumb'    => 'medical',
			'footer'   => 'unapp/footer-medical',
			'pages'    => array(
				'treatments' => array(
					'title'    => __( 'Treatments', 'unapp' ),
					'patterns' => array( 'unapp/medical-services-h1', 'unapp/medical-team', 'unapp/medical-faq' ),
				),
				'team'       => array(
					'title'    => __( 'The team', 'unapp' ),
					'patterns' => array( 'unapp/medical-team-h1', 'unapp/medical-services', 'unapp/medical-hours' ),
				),
				'contact'    => array(
					'title'    => __( 'Find us', 'unapp' ),
					'patterns' => array( 'unapp/medical-hours-h1', 'unapp/medical-contact', 'unapp/medical-faq' ),
				),
			),
		),
		'education' => array(
			'title'    => __( 'Courses', 'unapp' ),
			'summary'  => __( 'A course provider: the term’s timetable with prices, the tutors who teach it and how booking works.', 'unapp' ),
			'cta'      => __( 'See the courses', 'unapp' ),
			'cta_page' => 'courses',
			'style'    => 'violet',
			'colors'   => 'colors-5-violet',
			'type'     => 'typography-1-product',
			'swatches' => array( '#7c3aed', '#0ea5a5' ),
			'home'     => 'unapp/demo-education',
			'thumb'    => 'education',
			'footer'   => 'unapp/footer-education',
			'pages'    => array(
				'courses' => array(
					'title'    => __( 'Courses', 'unapp' ),
					'patterns' => array( 'unapp/education-courses-h1', 'unapp/education-tutors', 'unapp/education-faq', 'unapp/education-cta' ),
				),
				'tutors'  => array(
					'title'    => __( 'Tutors', 'unapp' ),
					'patterns' => array( 'unapp/education-tutors-h1', 'unapp/education-courses', 'unapp/education-cta' ),
				),
				'contact' => array(
					'title'    => __( 'Contact', 'unapp' ),
					'patterns' => array( 'unapp/education-contact-h1', 'unapp/education-faq' ),
				),
			),
		),
		'events'    => array(
			'title'    => __( 'Conference', 'unapp' ),
			'summary'  => __( 'A two-day event: the programme, announced speakers, three ticket tiers and the venue with its access provision.', 'unapp' ),
			'cta'      => __( 'Explore tickets', 'unapp' ),
			'cta_page' => 'tickets',
			'style'    => 'midnight',
			'colors'   => 'colors-6-midnight',
			'type'     => 'typography-4-technical',
			'swatches' => array( '#8b9df0', '#4fd391' ),
			'home'     => 'unapp/demo-events',
			'thumb'    => 'events',
			'footer'   => 'unapp/footer-events',
			'pages'    => array(
				'programme' => array(
					'title'    => __( 'Programme', 'unapp' ),
					'patterns' => array( 'unapp/events-programme-h1', 'unapp/events-speakers', 'unapp/events-tickets' ),
				),
				'tickets'   => array(
					'title'    => __( 'Tickets', 'unapp' ),
					'patterns' => array( 'unapp/events-tickets-h1', 'unapp/events-venue', 'unapp/events-programme' ),
				),
				'venue'     => array(
					'title'    => __( 'Venue and access', 'unapp' ),
					'patterns' => array( 'unapp/events-venue-h1', 'unapp/events-programme' ),
				),
			),
		),
		'coach' => array(
			'title' => __( 'Coach & Consultant', 'unapp' ),
			'summary' => __( 'Business coaching and consulting: ways to work together, the approach, a clear process and discovery-call requests.', 'unapp' ),
			'cta' => __( 'Request a discovery call', 'unapp' ),
			'cta_page' => 'contact',
			'style' => 'slate',
			'colors' => 'colors-12-slate',
			'type' => 'typography-2-interface',
			'swatches' => array( '#1f4e56', '#57c2b4' ),
			'home' => 'unapp/demo-coach',
			'thumb' => 'coach',
			'footer' => 'unapp/footer-coach',
			'pages' => array(
				'services' => array(
					'title' => __( 'Work together', 'unapp' ),
					'patterns' => array( 'unapp/coach-services-h1', 'unapp/coach-process', 'unapp/coach-cta' ),
				),
				'about' => array(
					'title' => __( 'The approach', 'unapp' ),
					'patterns' => array( 'unapp/coach-about-h1', 'unapp/coach-process', 'unapp/coach-cta' ),
				),
				'contact' => array(
					'title' => __( 'Start a conversation', 'unapp' ),
					'patterns' => array( 'unapp/coach-contact-h1', 'unapp/coach-cta' ),
				),
			),
		),
		'photographer' => array(
			'title' => __( 'Photographer', 'unapp' ),
			'summary' => __( 'An image-led portfolio with landscape, still-life and architecture studies, commissions, the approach and project enquiries.', 'unapp' ),
			'cta' => __( 'Discuss a project', 'unapp' ),
			'cta_page' => 'contact',
			'style' => 'mono',
			'colors' => 'colors-10-mono',
			'type' => 'typography-2-interface',
			'swatches' => array( '#111111', '#e8e6e1' ),
			'home' => 'unapp/demo-photographer',
			'thumb' => 'photographer',
			'footer' => 'unapp/footer-photographer',
			'pages' => array(
				'work' => array(
					'title' => __( 'Selected work', 'unapp' ),
					'patterns' => array( 'unapp/photographer-work-h1', 'unapp/photographer-services', 'unapp/photographer-cta' ),
				),
				'about' => array(
					'title' => __( 'The approach', 'unapp' ),
					'patterns' => array( 'unapp/photographer-about-h1', 'unapp/photographer-process', 'unapp/photographer-cta' ),
				),
				'contact' => array(
					'title' => __( 'Enquiries', 'unapp' ),
					'patterns' => array( 'unapp/photographer-contact-h1', 'unapp/photographer-cta' ),
				),
			),
		),
		'nonprofit' => array(
			'title' => __( 'Nonprofit', 'unapp' ),
			'summary' => __( 'Community programmes, volunteering, practical support and giving enquiries, with clear information about how to get involved.', 'unapp' ),
			'cta' => __( 'Ways to support', 'unapp' ),
			'cta_page' => 'support',
			'style' => 'stone',
			'colors' => 'colors-7-stone',
			'type' => 'typography-3-editorial',
			'swatches' => array( '#7d5f38', '#5cb39a' ),
			'home' => 'unapp/demo-nonprofit',
			'thumb' => 'nonprofit',
			'footer' => 'unapp/footer-nonprofit',
			'pages' => array(
				'programmes' => array(
					'title' => __( 'Programmes', 'unapp' ),
					'patterns' => array( 'unapp/nonprofit-programmes-h1', 'unapp/nonprofit-values', 'unapp/nonprofit-cta' ),
				),
				'about' => array(
					'title' => __( 'About our work', 'unapp' ),
					'patterns' => array( 'unapp/nonprofit-values-h1', 'unapp/nonprofit-accountability', 'unapp/nonprofit-cta' ),
				),
				'support' => array(
					'title' => __( 'Ways to support', 'unapp' ),
					'patterns' => array( 'unapp/nonprofit-support-h1', 'unapp/nonprofit-accountability', 'unapp/nonprofit-cta' ),
				),
				'contact' => array(
					'title' => __( 'Get involved', 'unapp' ),
					'patterns' => array( 'unapp/nonprofit-contact-h1', 'unapp/nonprofit-cta' ),
				),
			),
		),
		'home-services' => array(
			'title' => __( 'Home Services', 'unapp' ),
			'summary' => __( 'A local repair and maintenance business: practical services, how quotes work, service areas and clear phone/email enquiries. No required plugins.', 'unapp' ),
			'cta' => __( 'Request a quote', 'unapp' ),
			'cta_page' => 'contact',
			'style' => 'navy',
			'colors' => 'colors-9-navy',
			'type' => 'typography-3-editorial',
			'swatches' => array( '#1e4272', '#d1a33f' ),
			'home' => 'unapp/demo-home-services',
			'thumb' => 'home-services',
			'footer' => 'unapp/footer-home-services',
			'pages' => array(
				'services' => array(
					'title' => __( 'Services', 'unapp' ),
					'patterns' => array( 'unapp/home-services-services-h1', 'unapp/home-services-process', 'unapp/home-services-cta' ),
				),
				'area' => array(
					'title' => __( 'Where we work', 'unapp' ),
					'patterns' => array( 'unapp/home-services-location-h1', 'unapp/home-services-process', 'unapp/home-services-cta' ),
				),
				'contact' => array(
					'title' => __( 'Request a quote', 'unapp' ),
					'patterns' => array( 'unapp/home-services-contact-h1', 'unapp/home-services-cta' ),
				),
			),
		),
		'cleaning' => array(
			'title' => __( 'Cleaning', 'unapp' ),
			'summary' => __( 'Home and small workplace cleaning: service checklists, quote and visit arrangements, service areas and direct contact. No required plugins.', 'unapp' ),
			'cta' => __( 'Get a cleaning quote', 'unapp' ),
			'cta_page' => 'contact',
			'style' => 'emerald',
			'colors' => 'colors-2-emerald',
			'type' => 'typography-2-interface',
			'swatches' => array( '#008565', '#fcb323' ),
			'home' => 'unapp/demo-cleaning',
			'thumb' => 'cleaning',
			'footer' => 'unapp/footer-cleaning',
			'pages' => array(
				'services' => array(
					'title' => __( 'Cleaning services', 'unapp' ),
					'patterns' => array( 'unapp/cleaning-services-h1', 'unapp/cleaning-process', 'unapp/cleaning-cta' ),
				),
				'area' => array(
					'title' => __( 'Areas and visits', 'unapp' ),
					'patterns' => array( 'unapp/cleaning-location-h1', 'unapp/cleaning-process', 'unapp/cleaning-cta' ),
				),
				'contact' => array(
					'title' => __( 'Get a quote', 'unapp' ),
					'patterns' => array( 'unapp/cleaning-contact-h1', 'unapp/cleaning-cta' ),
				),
			),
		),
		'salon' => array(
			'title' => __( 'Salon & Barber', 'unapp' ),
			'summary' => __( 'An independent hair studio: cuts, styling, barbering and colour consultations, visit information and appointment requests. No required plugins.', 'unapp' ),
			'cta' => __( 'Request an appointment', 'unapp' ),
			'cta_page' => 'contact',
			'style' => 'harvest',
			'colors' => 'colors-11-harvest',
			'type' => 'typography-3-editorial',
			'swatches' => array( '#915b3c', '#c89f70' ),
			'home' => 'unapp/demo-salon',
			'thumb' => 'salon',
			'footer' => 'unapp/footer-salon',
			'pages' => array(
				'services' => array(
					'title' => __( 'Services', 'unapp' ),
					'patterns' => array( 'unapp/salon-services-h1', 'unapp/salon-process', 'unapp/salon-cta' ),
				),
				'visit' => array(
					'title' => __( 'Visit the studio', 'unapp' ),
					'patterns' => array( 'unapp/salon-location-h1', 'unapp/salon-process', 'unapp/salon-cta' ),
				),
				'contact' => array(
					'title' => __( 'Appointments', 'unapp' ),
					'patterns' => array( 'unapp/salon-contact-h1', 'unapp/salon-cta' ),
				),
			),
		),
		'finance'   => array(
			'title'    => __( 'Finance & advisory', 'unapp' ),
			'summary'  => __( 'Credentials, plain-English services, how advice works, fees, advisers and the risk warning.', 'unapp' ),
			'cta'      => __( 'Book a call', 'unapp' ),
			'cta_page' => 'contact',
			'style'    => 'navy',
			'colors'   => 'colors-9-navy',
			'type'     => 'typography-3-editorial',
			'swatches' => array( '#1e4272', '#d1a33f' ),
			'home'     => 'unapp/demo-finance',
			'thumb'    => 'finance',
			'footer'   => 'unapp/footer-finance',
			'pages'    => array(
				'services' => array(
					'title'    => __( 'Services', 'unapp' ),
					'patterns' => array( 'unapp/finance-services-h1', 'unapp/finance-process', 'unapp/finance-team', 'unapp/finance-fees', 'unapp/finance-faq', 'unapp/finance-disclaimer' ),
				),
				'about'    => array(
					'title'    => __( 'About', 'unapp' ),
					'patterns' => array( 'unapp/finance-team-h1', 'unapp/finance-credentials', 'unapp/finance-process', 'unapp/finance-disclaimer' ),
				),
				'contact'  => array(
					'title'    => __( 'Contact', 'unapp' ),
					'patterns' => array( 'unapp/finance-contact-h1', 'unapp/finance-process', 'unapp/finance-faq', 'unapp/finance-disclaimer' ),
				),
			),
		),
	);

	/**
	 * Filters the starter sites offered by the theme.
	 *
	 * @since 2.3.0
	 *
	 * @param array[] $sites Starter site definitions keyed by slug.
	 */
	return apply_filters( 'unapp_starter_sites', unapp_starter_metadata( $sites ) );
}

/**
 * The plugin a starter needs but the site does not have active, if any.
 *
 * @param array $site Starter site definition.
 * @return string Plugin file (e.g. woocommerce/woocommerce.php), or '' when nothing is missing.
 */
function unapp_starter_missing_requirement( $site ) {
	if ( empty( $site['requires'] ) ) {
		return '';
	}

	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	return is_plugin_active( $site['requires'] ) ? '' : $site['requires'];
}

/**
 * A readable name for a required plugin file.
 *
 * @param string $file Plugin file.
 * @return string
 */
function unapp_starter_requirement_label( $file ) {
	return 0 === strpos( $file, 'woocommerce/' ) ? 'WooCommerce' : dirname( $file );
}

/**
 * The message for a failed apply, from the code stored after the attempt.
 *
 * @param string $result Stored result: "error" or "error:<code>".
 * @return string
 */
function unapp_starter_error_message( $result ) {
	$messages = array(
		'error:unapp_undo_changed' => __( 'The site changed after setup. Undo was stopped to protect your edits. Use page and style revisions for individual changes.', 'unapp' ),
		'error:unapp_no_undo' => __( 'This setup is no longer available to undo. Refresh the starter screen.', 'unapp' ),
		'error:unapp_import_undone' => __( 'This setup was undone. Choose a starter again to create a new site.', 'unapp' ),
		'error:unapp_sample_unavailable' => __( 'Sample content is unavailable. Check your publishing and media permissions or build without examples.', 'unapp' ),
		'error:unapp_sample_image' => __( 'A demo photo could not be imported. Your website layout is unchanged. Check access to colorlibhub.com or build without examples. Completed downloads remain in Media.', 'unapp' ),
		'error:unapp_import_busy'     => __( 'Another starter is being built. Wait for it to finish before trying again.', 'unapp' ),
		'error:unapp_import_restored' => __( 'Setup could not finish. Your previous site settings and design were restored. New starter pages are in the Trash. Please try again.', 'unapp' ),
		'error:unapp_import_recovery' => __( 'Setup could not finish and some changes could not be restored. Check Pages, the Site Editor and Settings → Reading before trying again.', 'unapp' ),
		'error:unapp_missing_pattern' => __( 'A required starter section is missing. Reinstall the theme or starter pack, then try again.', 'unapp' ),
		'error:unapp_missing_template' => __( 'The starter page template is unavailable. Reinstall the theme, then try again.', 'unapp' ),
		'error:unapp_missing_style'   => __( 'The starter style is missing or invalid. Reinstall the theme, then try again.', 'unapp' ),
		'error:unapp_business_contact' => __( 'Check your public email address and phone number, then try setup again.', 'unapp' ),
		'error:unapp_sections_invalid' => __( 'Check the homepage section choices for this starter and try again.', 'unapp' ),
		'error:unapp_services_invalid' => __( 'Give each service card a name and description, or leave both fields blank, then try setup again.', 'unapp' ),
		'error:unapp_service_slots' => __( 'Use service cards offered by the selected starter, then try setup again.', 'unapp' ),
		'error:unapp_setup_logo' => __( 'Choose an image from your Media Library for the logo.', 'unapp' ),
		'error:unapp_action_invalid' => __( 'Choose an available main action in setup.', 'unapp' ),
		'error:unapp_action_missing' => __( 'Check the public contact details, booking URL or published Shop page for your main action.', 'unapp' ),
		'error:unapp_action_url' => __( 'Use a complete http or https URL for the main action.', 'unapp' ),
	);
	if ( isset( $messages[ $result ] ) ) {
		return $messages[ $result ];
	}
	if ( 0 === strpos( (string) $result, 'error:unapp_missing_requirement' ) ) {
		return __( 'This starter needs a plugin that is not active yet. Install and activate it, then build the site again.', 'unapp' );
	}

	return __( 'That starter site could not be applied. Please try again.', 'unapp' );
}

/**
 * Save an already validated starter. Called only by the import coordinator.
 *
 * @param string $slug     Starter slug.
 * @param array  $site     Starter definition.
 * @param array  $prepared Prepared page markup.
 * @return array|WP_Error Array of created page IDs, or WP_Error.
 */
function unapp_build_starter_site( $slug, $site, $prepared ) {
	$author_id = unapp_starter_author_id();
	$created   = array();
	$pages     = array( 'home' => array( 'title' => $site['title'] ) ) + $site['pages'];

	foreach ( $pages as $key => $page ) {
		$page_id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_title'     => $page['title'],
				'post_author'    => $author_id,
				'post_content'   => wp_slash( $prepared[ $key ] ),
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
				'page_template'  => 'page-no-title',
			),
			true
		);
		if ( is_wp_error( $page_id ) || ! $page_id ) {
			return is_wp_error( $page_id ) ? $page_id : new WP_Error( 'unapp_starter_save', __( 'A starter page could not be saved.', 'unapp' ) );
		}
		$created[ $key ] = $page_id;
	}

	$blog_id = ! empty( $site['one_page'] ) ? (int) get_option( 'page_for_posts' ) : unapp_starter_blog_page( $author_id );
	if ( ! $blog_id && empty( $site['one_page'] ) ) {
		return new WP_Error( 'unapp_starter_save', __( 'The blog page could not be saved.', 'unapp' ) );
	}
	if ( empty( $site['one_page'] ) ) {
		$created['blog'] = $blog_id;
	}

	foreach ( array( 'unapp_apply_starter_styles', 'unapp_build_starter_menu', 'unapp_apply_starter_header', 'unapp_apply_starter_footer' ) as $save ) {
		$result = call_user_func( $save, $site, $created );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
	}

	// Change the live front page only after all required content has been saved.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $created['home'] );
	update_option( 'page_for_posts', $blog_id );
	$active = array( 'slug' => $slug, 'journal' => true, 'pages' => $created, 'time' => time(), 'layout' => ! empty( $site['one_page'] ) ? 'one-page' : 'full', 'profile' => ! empty( $site['profile_enabled'] ) );
	$active['menu_hash'] = unapp_starter_post_fingerprint( (int) get_option( UNAPP_STARTER_NAV_OPTION ) );
	if ( isset( $site['main_action_choice'] ) ) { $active['main_action'] = $site['main_action_choice']; }
	update_option( UNAPP_STARTER_OPTION, $active );
	update_option( UNAPP_SETUP_OPTION, array( 'home' => $created['home'], 'blog' => $blog_id, 'version' => UNAPP_VERSION, 'time' => time() ) );
	delete_option( UNAPP_OFFER_OPTION );
	if ( 'page' !== get_option( 'show_on_front' ) || (int) get_option( 'page_on_front' ) !== $created['home']
		|| (int) get_option( 'page_for_posts' ) !== $blog_id || get_option( UNAPP_STARTER_OPTION ) !== $active ) {
		return new WP_Error( 'unapp_starter_save', __( 'The starter settings could not be saved.', 'unapp' ) );
	}

	return $created;
}

/**
 * Merge two style-variation arrays.
 *
 * Associative arrays merge key by key; lists are replaced outright, because a
 * palette is a list and merging two palettes item by item would interleave
 * them.
 *
 * @param array $base  Base array.
 * @param array $added Array to merge in.
 * @return array
 */
function unapp_merge_variation( $base, $added ) {
	foreach ( $added as $key => $value ) {
		if ( is_array( $value ) && isset( $base[ $key ] ) && is_array( $base[ $key ] )
			&& ! wp_is_numeric_array( $value ) && ! wp_is_numeric_array( $base[ $key ] ) ) {
			$base[ $key ] = unapp_merge_variation( $base[ $key ], $value );
			continue;
		}

		$base[ $key ] = $value;
	}

	return $base;
}

/**
 * Compose a style variation from a colour partial and a typography partial.
 *
 * @param string $colors Colour variation slug, e.g. colors-7-stone.
 * @param string $type   Typography variation slug, e.g. typography-3-editorial.
 * @return array|null Composed variation, or null when either part is missing.
 */
function unapp_compose_variation( $colors, $type ) {
	if ( ! $colors || ! $type ) {
		return null;
	}

	$out = array();

	foreach ( array( 'colors/' . $colors, 'typography/' . $type ) as $relative ) {
		$path = get_theme_file_path( 'styles/' . $relative . '.json' );

		if ( ! file_exists( $path ) ) {
			return null;
		}

		$part = wp_json_file_decode( $path, array( 'associative' => true ) );

		if ( ! is_array( $part ) ) {
			return null;
		}

		unset( $part['$schema'], $part['title'], $part['slug'], $part['version'] );
		$out = unapp_merge_variation( $out, $part );
	}

	return $out;
}

/**
 * Build the content of one starter page.
 *
 * A page is defined either as a single 'pattern' or as a 'patterns' list of
 * section slugs, which are concatenated in order. Missing patterns are skipped
 * so a page still renders on WordPress versions where one of its blocks is
 * unavailable.
 *
 * @param array $page Page definition from the starter registry.
 * @return string Block markup, or an empty string when nothing resolved.
 */
function unapp_get_starter_page_markup( $page ) {
	$slugs = array();

	if ( ! empty( $page['patterns'] ) && is_array( $page['patterns'] ) ) {
		$slugs = $page['patterns'];
	} elseif ( ! empty( $page['pattern'] ) ) {
		$slugs = array( $page['pattern'] );
	}

	$parts = array();

	foreach ( $slugs as $slug ) {
		$markup = unapp_get_pattern_markup( $slug );
		if ( '' !== $markup ) {
			$parts[] = $markup;
		}
	}

	return unapp_lock_starter_sections( implode( "\n\n", $parts ) );
}

/**
 * Lock the structure of a starter page, leaving its text and images editable.
 *
 * A starter page is a stack of finished sections. Without this, opening one in
 * the editor exposes every group, column and spacer, and the usual result is a
 * layout pulled apart by accident. Marking each top-level section
 * 'contentOnly' turns the page into fields to fill in: headings, paragraphs,
 * images and buttons stay editable, the scaffolding does not move.
 *
 * A user who wants the structure back can unlock a section from the block
 * toolbar, so this is a default rather than a restriction.
 *
 * Note: core/cover accepts the attribute but does not pass it to its inner
 * blocks, so a Cover hero stays fully editable. Its children are a heading, a
 * paragraph and buttons — content rather than scaffolding — so little is lost.
 *
 * @param string $markup Serialized block markup.
 * @return string Markup with top-level sections locked.
 */
function unapp_lock_starter_sections( $markup ) {
	$blocks = parse_blocks( $markup );
	$locked = array();

	foreach ( $blocks as $block ) {
		if ( in_array( $block['blockName'], array( 'core/group', 'core/cover', 'core/columns' ), true ) ) {
			$block['attrs']['templateLock'] = 'contentOnly';
		}
		$locked[] = $block;
	}

	return serialize_blocks( $locked );
}

/**
 * Author for starter content: the current user, or the first administrator.
 *
 * @return int User ID, or 0.
 */
function unapp_starter_author_id() {
	$author_id = get_current_user_id();

	if ( ! $author_id ) {
		$admins    = get_users(
			array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'order' => 'ASC', 'fields' => 'ID' )
		);
		$author_id = $admins ? (int) $admins[0] : 0;
	}

	return $author_id;
}

/**
 * Find or create the posts page.
 *
 * @param int $author_id Author for a newly created page.
 * @return int Page ID, or 0.
 */
function unapp_starter_blog_page( $author_id ) {
	$blog_id = absint( get_option( 'page_for_posts' ) );
	if ( $blog_id && 'publish' === get_post_status( $blog_id ) ) {
		return $blog_id;
	}

	$existing = get_page_by_path( 'blog' );
	if ( $existing instanceof WP_Post && 'publish' === $existing->post_status ) {
		return $existing->ID;
	}

	$blog_id = wp_insert_post(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => _x( 'Blog', 'Title of the posts page created on activation', 'unapp' ),
			'post_name'      => 'blog',
			'post_author'    => $author_id,
			'post_content'   => '',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		),
		true
	);

	return is_wp_error( $blog_id ) ? 0 : $blog_id;
}

/**
 * Write the starter's palette and typography into Global Styles.
 *
 * The theme's own style variation is merged into the user's global styles post,
 * which is exactly what choosing it in Appearance → Editor → Styles would do.
 *
 * @param array $site Starter site definition.
 */
function unapp_apply_starter_styles( $site ) {
	// A starter names both a palette and a typeface. Composing the variation
	// from those two partials — rather than loading the curated look that pairs
	// them — is what lets the setup wizard swap either one independently. The
	// curated file remains the fallback for a starter that names only a look.
	$variation = unapp_starter_variation( $site );
	if ( ! is_array( $variation ) ) {
		return new WP_Error( 'unapp_starter_save', __( 'The starter styles could not be saved.', 'unapp' ) );
	}

	unset( $variation['$schema'], $variation['title'], $variation['slug'] );
	$variation                                = unapp_key_presets_by_origin( $variation );
	$variation['version']                     = WP_Theme_JSON::LATEST_SCHEMA;
	$variation['isGlobalStylesUserThemeJSON'] = true;

	$user_cpt = WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles( wp_get_theme(), true );

	if ( empty( $user_cpt['ID'] ) ) {
		return new WP_Error( 'unapp_starter_save', __( 'The starter styles could not be saved.', 'unapp' ) );
	}

	// Core finds the global styles post through the `wp_theme` taxonomy, and
	// creates it with `tax_input` — which wp_insert_post() silently discards
	// when there is no logged-in user with permission to assign terms. Under
	// WP-CLI there is no such user, so the term never lands, the next lookup
	// finds nothing and creates *another* post, and the variation is written to
	// one the site never reads. Attaching the term ourselves is idempotent in
	// the browser and is what makes headless provisioning work at all.
	$terms = wp_set_object_terms( $user_cpt['ID'], wp_get_theme()->get_stylesheet(), 'wp_theme' );
	if ( is_wp_error( $terms ) ) {
		return $terms;
	}

	// Keep the styles the site had, so Styles → Revisions can bring them back.
	unapp_keep_revision( $user_cpt['ID'] );

	$result = wp_update_post(
		array(
			'ID'           => $user_cpt['ID'],
			'post_content' => wp_slash( wp_json_encode( $variation ) ),
		),
		true
	);

	// The resolver caches user data per request; a starter applied and then read
	// back in the same run would otherwise see the old styles.
	WP_Theme_JSON_Resolver::clean_cached_data();
	return is_wp_error( $result ) ? $result : ( $result ? true : new WP_Error( 'unapp_starter_save', __( 'The starter styles could not be saved.', 'unapp' ) ) );
}

/**
 * Store preset lists the way the Site Editor stores a chosen style variation.
 *
 * A variation file writes a palette as a plain list. Saved into the user's
 * Global Styles as-is, WordPress files that list under the "custom" origin, so
 * the Site Editor showed the theme's default palette and the starter's colours
 * side by side, listed every font twice and marked no variation as active.
 * Keying each list by "theme" is exactly what the editor saves when a user
 * picks the variation themselves.
 *
 * @param array $variation Decoded variation.
 * @return array
 */
function unapp_key_presets_by_origin( $variation ) {
	if ( empty( $variation['settings'] ) || ! is_array( $variation['settings'] ) ) {
		return $variation;
	}

	$paths = array();
	foreach ( WP_Theme_JSON::PRESETS_METADATA as $meta ) {
		$paths[] = $meta['path'];
	}

	$wrap = static function ( $settings ) use ( $paths ) {
		foreach ( $paths as $path ) {
			$value = _wp_array_get( $settings, $path, null );
			if ( is_array( $value ) && ( array() === $value || wp_is_numeric_array( $value ) ) ) {
				_wp_array_set( $settings, $path, array( 'theme' => $value ) );
			}
		}
		return $settings;
	};

	$variation['settings'] = $wrap( $variation['settings'] );

	if ( ! empty( $variation['settings']['blocks'] ) && is_array( $variation['settings']['blocks'] ) ) {
		foreach ( $variation['settings']['blocks'] as $block => $block_settings ) {
			if ( is_array( $block_settings ) ) {
				$variation['settings']['blocks'][ $block ] = $wrap( $block_settings );
			}
		}
	}

	return $variation;
}

/** Option holding the ID of the navigation menu the starters build and maintain. */
const UNAPP_STARTER_NAV_OPTION = 'unapp_starter_navigation';

/**
 * Build a navigation menu for the starter's pages and make it the site menu.
 *
 * @param array $site    Starter site definition.
 * @param array $created Created page IDs keyed by page key.
 */
function unapp_build_starter_menu( $site, $created ) {
	$items = '';
	if ( ! empty( $site['one_page'] ) ) {
		foreach ( array_slice( $site['section_links'], 0, 4, true ) as $anchor => $label ) {
			$items .= '<!-- wp:navigation-link ' . serialize_block_attributes( array( 'label' => $label, 'url' => home_url( '/#' . $anchor ) ) ) . ' /-->';
		}
		if ( isset( $site['section_links']['business-details'] ) && false === strpos( $items, '#business-details' ) ) {
			$items .= '<!-- wp:navigation-link ' . serialize_block_attributes( array( 'label' => __( 'Contact', 'unapp' ), 'url' => home_url( '/#business-details' ) ) ) . ' /-->';
		}
	}

	foreach ( $site['pages'] as $key => $page ) {
		if ( empty( $created[ $key ] ) ) {
			continue;
		}
		$items .= sprintf(
			'<!-- wp:navigation-link {"label":"%1$s","url":"%2$s","kind":"post-type","type":"page","id":%3$d} /-->' . "\n",
			esc_attr( $page['title'] ),
			esc_url( get_permalink( $created[ $key ] ) ),
			absint( $created[ $key ] )
		);
	}

	if ( ! empty( $created['blog'] ) ) {
		$items .= sprintf(
			'<!-- wp:navigation-link {"label":"%1$s","url":"%2$s","kind":"post-type","type":"page","id":%3$d} /-->' . "\n",
			esc_attr__( 'Blog', 'unapp' ),
			esc_url( get_permalink( $created['blog'] ) ),
			absint( $created['blog'] )
		);
	}

	if ( '' === $items ) {
		return new WP_Error( 'unapp_starter_save', __( 'The starter menu is empty.', 'unapp' ) );
	}

	$kses_active = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses_active ) {
		kses_remove_filters();
	}

	// Only ever update the menu the starters made themselves. Taking the newest
	// wp_navigation post instead renamed and emptied whatever menu the site had
	// created last (a "Top Socials" menu, in testing).
	$own = absint( get_option( UNAPP_STARTER_NAV_OPTION ) );
	if ( $own && 'wp_navigation' !== get_post_type( $own ) ) {
		$own = 0;
	}

	$args = array(
		'post_type'    => 'wp_navigation',
		'post_status'  => 'publish',
		'post_title'   => __( 'Starter site menu', 'unapp' ),
		'post_content' => wp_slash( trim( $items ) ),
	);

	if ( $own ) {
		unapp_keep_revision( $own );
		// The header's Navigation block has no fixed ref and shows the most recently
		// published menu, so bring this one back to the front of that queue.
		$args['ID']            = $own;
		$args['post_date']     = current_time( 'mysql' );
		$args['post_date_gmt'] = current_time( 'mysql', true );
		$saved = wp_update_post( $args, true );
	} else {
		$saved = wp_insert_post( $args, true );
		$own   = $saved;
		if ( $own && ! is_wp_error( $own ) ) {
			update_option( UNAPP_STARTER_NAV_OPTION, $own, false );
		}
	}

	if ( $kses_active ) {
		kses_init_filters();
	}
	return is_wp_error( $saved ) ? $saved : ( $saved ? true : new WP_Error( 'unapp_starter_save', __( 'The starter menu could not be saved.', 'unapp' ) ) );
}

/**
 * A template part saved into the database by a starter site, if any.
 *
 * @param string $name Part slug: 'header' or 'footer'.
 * @return WP_Post|null
 */
function unapp_get_customised_part( $name ) {
	$parts = get_posts(
		array(
			'post_type'      => 'wp_template_part',
			'post_status'    => 'publish',
			'name'           => $name,
			'posts_per_page' => 1,
			'tax_query'      => array(
				array(
					'taxonomy' => 'wp_theme',
					'field'    => 'name',
					'terms'    => get_stylesheet(),
				),
			),
		)
	);

	return $parts ? $parts[0] : null;
}

/**
 * The customised header template part saved by a starter site, if any.
 *
 * @return WP_Post|null
 */
function unapp_get_customised_header() {
	return unapp_get_customised_part( 'header' );
}

/**
 * Save a template part, always as an update when one already exists.
 *
 * Force-deleting a customised part (as 2.5.4 did when a starter used the theme's
 * own header or footer) also destroyed its revisions, so a header the user had
 * edited in the Site Editor was gone for good. Updating instead keeps the
 * previous version one click away under Revisions.
 *
 * @param string $name    Part slug: 'header' or 'footer'.
 * @param string $title   Part title.
 * @param string $content Block markup.
 */
function unapp_save_part( $name, $title, $content ) {
	$existing = unapp_get_customised_part( $name );

	$args = array(
		'post_type'    => 'wp_template_part',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $name,
		'post_content' => wp_slash( $content ),
	);

	// The markup is the theme's own; kses would mangle block attributes when this
	// runs without a logged-in user (WP-CLI).
	$kses_active = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses_active ) {
		kses_remove_filters();
	}

	if ( $existing ) {
		if ( $existing->post_content === $content ) {
			if ( $kses_active ) {
				kses_init_filters();
			}
			return $existing->ID;
		}
		unapp_keep_revision( $existing->ID );
		$args['ID'] = $existing->ID;
		$part_id    = wp_update_post( $args, true );
	} else {
		$part_id = wp_insert_post( $args, true );
	}

	if ( $kses_active ) {
		kses_init_filters();
	}

	if ( $part_id && ! is_wp_error( $part_id ) ) {
		foreach ( array( 'wp_theme' => get_stylesheet(), 'wp_template_part_area' => $name ) as $taxonomy => $term ) {
			$result = wp_set_object_terms( $part_id, $term, $taxonomy );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
		}
	}
	return is_wp_error( $part_id ) ? $part_id : ( $part_id ? $part_id : new WP_Error( 'unapp_starter_save', __( 'A template part could not be saved.', 'unapp' ) ) );
}

/**
 * Make sure a post's current content exists as a revision before replacing it.
 *
 * WordPress stores a revision when a post is updated, of the new content. A
 * header saved once in the Site Editor was inserted, never updated, so it had
 * no revision at all, and overwriting it would have lost it. This records the
 * current state first (wp_save_post_revision() skips it when the latest
 * revision already matches).
 *
 * @param int $post_id Post ID.
 */
function unapp_keep_revision( $post_id ) {
	if ( wp_revisions_enabled( get_post( $post_id ) ) ) {
		wp_save_post_revision( $post_id );
	}
}

/**
 * The theme file's own markup for a template part.
 *
 * @param string $name Part slug.
 * @return string
 */
function unapp_part_file_content( $name ) {
	$file = get_theme_file_path( 'parts/' . $name . '.html' );
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	return file_exists( $file ) ? (string) file_get_contents( $file ) : '';
}

/**
 * Point a template part at one of the theme's own patterns.
 *
 * Starters swap the footer this way: the saved part is a single pattern
 * reference, exactly what parts/footer.html contains, so the wording stays
 * translatable and the user can still edit it in the Site Editor afterwards.
 *
 * @param string $name    Part slug: 'header' or 'footer'.
 * @param string $title   Part title.
 * @param string $pattern Pattern slug to reference, or '' to restore the theme file.
 */
function unapp_set_part_to_pattern( $name, $title, $pattern ) {
	$existing = unapp_get_customised_part( $name );

	if ( '' === $pattern ) {
		// Back to the theme's own part. With nothing saved there is nothing to do;
		// with a saved part, write the file's markup over it rather than deleting.
		if ( $existing ) {
			$file = unapp_part_file_content( $name );
			if ( '' !== $file ) {
				return unapp_save_part( $name, $title, $file );
			}
		}
		return true;
	}

	if ( ! WP_Block_Patterns_Registry::get_instance()->is_registered( $pattern ) ) {
		return new WP_Error( 'unapp_missing_pattern', __( 'A template part pattern could not be loaded.', 'unapp' ) );
	}

	return unapp_save_part( $name, $title, '<!-- wp:pattern {"slug":"' . $pattern . '"} /-->' );
}

/**
 * Give the footer the starter's own wording, links and contact details.
 *
 * @param array $site Starter site definition.
 */
function unapp_apply_starter_footer( $site ) {
	if ( ! empty( $site['profile_enabled'] ) || ! empty( $site['business']['email'] ) || ! empty( $site['business']['phone'] ) ) {
		return unapp_save_part( 'footer', __( 'Footer', 'unapp' ), unapp_starter_footer_markup( $site ) );
	}
	return unapp_set_part_to_pattern( 'footer', __( 'Footer', 'unapp' ), $site['footer'] ?? '' );
}

/** Pure footer generation shared by preview and import. */
function unapp_starter_footer_markup( $site ) {
	$pattern = isset( $site['footer'] ) ? $site['footer'] : '';
	if ( ! empty( $site['profile_enabled'] ) ) {
		$content = unapp_business_prepare_markup( unapp_personalize_starter( unapp_get_pattern_markup( $pattern ?: 'unapp/footer' ), $site['business'] ), $site['business'] );
		return unapp_business_footer( $content, $site['business'] );
	}
	if ( ! empty( $site['business']['email'] ) || ! empty( $site['business']['phone'] ) ) {
		$pattern = $pattern ? $pattern : 'unapp/footer';
		return unapp_personalize_starter( unapp_get_pattern_markup( $pattern ), $site['business'] );
	}
	return unapp_get_pattern_markup( $pattern ?: 'unapp/footer' );
}

/**
 * Where a starter's header button should point.
 *
 * A definition names one of the pages it creates in 'cta_page'; the Shop
 * starter names 'shop', which is WooCommerce's own shop page.
 *
 * @param array $site    Starter site definition.
 * @param array $created Created page IDs keyed by page key.
 * @return string URL, or '' when the starter names none.
 */
function unapp_starter_cta_url( $site, $created ) {
	$key = isset( $site['cta_page'] ) ? $site['cta_page'] : '';
	if ( ! empty( $site['one_page'] ) && 'shop' !== $key ) {
		$pages = $site['supporting_pages'] ?? array();
		if ( isset( $pages[ $key ] ) ) {
			foreach ( unapp_one_page_links( unapp_get_starter_page_markup( $pages[ $key ] ) ) as $anchor => $unused ) {
				if ( isset( $site['section_links'][ $anchor ] ) ) {
					return home_url( '/#' . $anchor );
				}
			}
		}
		return home_url( '/#business-details' );
	}

	if ( 'shop' === $key && function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}

	if ( '' !== $key && ! empty( $created[ $key ] ) ) {
		return get_permalink( $created[ $key ] );
	}

	return '';
}

/**
 * Give the header the starter's own call-to-action label and link.
 *
 * The header pattern ships with a SaaS label and an href of "#", which reads
 * oddly on a church or a gym and goes nowhere on all of them. This saves a
 * customised copy of the header template part with the starter's wording and a
 * link to the page it names — the same thing the user would get by editing the
 * header in the Site Editor.
 *
 * @param array $site    Starter site definition.
 * @param array $created Created page IDs keyed by page key.
 */
function unapp_apply_starter_header( $site, $created = array() ) {
	$markup = unapp_starter_header_markup( $site, $created );
	if ( is_wp_error( $markup ) ) { return $markup; }
	return '' === $markup ? unapp_set_part_to_pattern( 'header', __( 'Header', 'unapp' ), '' ) : unapp_save_part( 'header', __( 'Header', 'unapp' ), $markup );
}

/**
 * Keep the same native logo, navigation and main action across the finder,
 * personalized preview and import. Only the initial row arrangement varies.
 */
function unapp_starter_header_pattern( $site ) {
	if ( 'unapp/header-simple' === ( $site['header'] ?? '' ) ) {
		$markup = unapp_get_pattern_markup( $site['header'] );
		if ( 'shop' !== ( $site['thumb'] ?? '' ) ) {
			return $markup;
		}

		// WooCommerce's automatic placement depends on when the store was
		// installed. Fill any missing slots once, including in private previews.
		$controls = '';
		if ( ! has_block( 'woocommerce/customer-account', $markup ) ) {
			$controls .= '<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon","style":{"typography":{"fontSize":"0.8125rem"}}} /-->';
		}
		if ( ! has_block( 'woocommerce/mini-cart', $markup ) ) {
			$controls .= '<!-- wp:woocommerce/mini-cart {"style":{"typography":{"fontSize":"0.8125rem"}}} /-->';
		}
		return preg_replace( '~<!-- wp:navigation(?: \{.*?\})? /-->~', '$0' . $controls, $markup, 1 );
	}
	$markup = unapp_get_pattern_markup( 'unapp/header' );
	$slug   = $site['thumb'] ?? '';
	$rows   = array(
		'masthead' => array( 'blog', 'salon', 'restaurant', 'church' ),
		'studio'   => array( 'portfolio', 'photographer', 'agency' ),
		'store'    => array( 'fitness', 'home-services' ),
		'panel'    => array( 'cleaning', 'medical', 'coach' ),
		'rule'     => array( 'finance', 'realestate', 'nonprofit' ),
		'ticket'   => array( 'events', 'education' ),
	);
	foreach ( $rows as $layout => $starters ) {
		if ( in_array( $slug, $starters, true ) ) {
			// Update both the block delimiter and the saved class attribute.
			return str_replace( 'unapp-header-row"', 'unapp-header-row unapp-header-' . $layout . '"', $markup );
		}
	}
	return $markup;
}

/** Pure header generation, retaining the original action for reset. */
function unapp_starter_header_markup( $site, $created = array() ) {
	// Simple navigation keeps the main actions in the page.
	if ( 'unapp/header-simple' === ( $site['header'] ?? '' ) ) {
		$markup = unapp_starter_header_pattern( $site );
		if ( ! unapp_design_find_block( parse_blocks( $markup ), 'core/navigation' ) ) {
			return new WP_Error( 'unapp_missing_pattern', __( 'The starter header could not be prepared.', 'unapp' ) );
		}
		return $markup;
	}
	$default = _x( 'Get Premium', 'Header call-to-action button', 'unapp' );
	$label   = empty( $site['cta'] ) ? $default : $site['cta'];
	$url     = unapp_starter_cta_url( $site, $created );

	// Nothing to customise: the header file takes over again.
	if ( $label === $default && '' === $url ) {
		return '';
	}

	$markup = unapp_starter_header_pattern( $site );

	// The pattern prints the label through esc_html_x(), so compare against the
	// escaped form: a translation containing an apostrophe or an ampersand never
	// matched the raw string, and the swap was silently skipped.
	$pattern = '#(<a class="wp-block-button__link[^"]*"[^>]*?href=")\\#("[^>]*>)' . preg_quote( esc_html( $default ), '#' ) . '(</a>)#';

	if ( '' === $markup || ! preg_match( $pattern, $markup ) ) {
		return new WP_Error( 'unapp_missing_pattern', __( 'The starter header could not be prepared.', 'unapp' ) );
	}

	$markup = preg_replace_callback(
		$pattern,
		static function ( $m ) use ( $label, $url ) {
			return $m[1] . ( '' === $url ? '#' : esc_url( $url ) ) . $m[2] . esc_html( $label ) . $m[3];
		},
		$markup,
		1
	);
	$markup = unapp_main_action_mark( $markup, true );

	if ( isset( $site['main_action'] ) && 'starter' !== $site['main_action']['type'] ) {
		$changed = 0; $kept = 0;
		$markup = unapp_main_action_update( $markup, $site['main_action'], $changed, $kept );
	}
	return $markup;
}

/**
 * Register the starter sites screen under Appearance.
 */
function unapp_starter_menu() {
	add_theme_page(
		__( 'Starter Sites', 'unapp' ),
		__( 'Starter Sites', 'unapp' ),
		'edit_theme_options',
		'unapp-starter-sites',
		'unapp_render_starter_screen'
	);
}
add_action( 'admin_menu', 'unapp_starter_menu' );

/**
 * Handle the apply request.
 */
function unapp_handle_starter_request() {
	check_admin_referer( 'unapp_apply_starter' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change the site design.', 'unapp' ), 403 );
	}

	$slug   = isset( $_POST['starter'] ) ? sanitize_key( wp_unslash( $_POST['starter'] ) ) : '';
	$request_id = isset( $_POST['request_id'] ) ? sanitize_key( wp_unslash( $_POST['request_id'] ) ) : '';
	$samples = '1' === unapp_design_field( $_POST, 'include_samples' );
	$result  = unapp_apply_starter_site( $slug, $samples ? array( 'include_samples' => true ) : array(), $request_id );

	set_transient( UNAPP_STARTER_RESULT, is_wp_error( $result ) ? 'error:' . $result->get_error_code() : 'done', HOUR_IN_SECONDS );
	wp_safe_redirect( admin_url( 'themes.php?page=unapp-starter-sites' ) );
	exit;
}
add_action( 'admin_post_unapp_apply_starter', 'unapp_handle_starter_request' );

/**
 * Render the starter sites screen.
 */
function unapp_render_starter_screen() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only navigation between wizard steps.
	$step    = isset( $_GET['step'] ) ? sanitize_key( wp_unslash( $_GET['step'] ) ) : '';
	$starter = isset( $_GET['starter'] ) ? sanitize_key( wp_unslash( $_GET['starter'] ) ) : '';
	$sites   = unapp_get_starter_sites();

	if ( 'preview' === $step && isset( $sites[ $starter ] ) ) {
		echo '<div class="wrap unapp-starters">';
		unapp_render_starter_preview( $starter );
		echo '</div>';
		return;
	}

	if ( 'done' === $step ) {
		echo '<div class="wrap unapp-starters">';
		unapp_wizard_render_done();
		unapp_starter_styles();
		echo '</div>';
		return;
	}

	if ( isset( $sites[ $starter ] ) && in_array( $step, array( 'brand', 'plugins' ), true ) ) {
		echo '<div class="wrap unapp-starters">';
		echo '<h1>' . esc_html__( 'Set up your site', 'unapp' ) . '</h1>';
		unapp_wizard_steps( $step );

		if ( 'brand' === $step ) {
			unapp_wizard_render_brand( $starter );
		} else {
			unapp_wizard_render_plugins( $starter, unapp_wizard_brand_from( unapp_wizard_choice_source() ) );
		}

		unapp_starter_styles();
		echo '</div>';
		return;
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	$sites  = unapp_get_starter_sites();
	$active = get_option( UNAPP_STARTER_OPTION, array() );
	$result = get_transient( UNAPP_STARTER_RESULT );
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only finder.
	$query = sanitize_text_field( unapp_design_field( $_GET, 'starter_search' ) );
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only finder.
	$category = sanitize_key( unapp_design_field( $_GET, 'starter_category' ) );
	if ( ! isset( unapp_starter_categories()[ $category ] ) ) { $category = ''; }

	if ( $result ) {
		delete_transient( UNAPP_STARTER_RESULT );
	}
	?>
	<div class="wrap unapp-starters">
		<h1><?php esc_html_e( 'Unapp starter sites', 'unapp' ); ?></h1>
		<p class="unapp-starters__intro">
			<?php esc_html_e( 'Each starter builds a complete site for one kind of business: a colour palette, a typeface, a home page and its supporting pages, and a matching menu. Setting one up takes three short steps — the starter, your name and look, then anything it needs installing. No page, post or image is ever deleted. The starter replaces the site\'s styles, header and footer, and the previous versions stay in their revision history.', 'unapp' ); ?>
		</p>

		<?php if ( 'done' === $result ) : ?>
			<div class="notice notice-success"><p>
				<?php
				printf(
					/* translators: %s: link to the site front page. */
					wp_kses_post( __( 'Starter site applied. <a href="%s">Finish your website</a>.', 'unapp' ) ),
					esc_url( unapp_finish_url() )
				);
				?>
			</p></div>
		<?php elseif ( 'undone' === $result ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Setup undone. Your previous design and front-page settings are restored.', 'unapp' ); ?></p></div>
		<?php elseif ( $result && 0 === strpos( $result, 'error' ) ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( unapp_starter_error_message( $result ) ); ?></p></div>
		<?php endif; ?>

		<?php unapp_render_launch_summary(); ?>
		<?php unapp_render_starter_undo(); ?>
		<?php unapp_render_starter_finder( $sites, $query, $category ); ?>
		<div class="unapp-starters__grid" id="unapp-starter-results">
			<?php foreach ( $sites as $slug => $site ) : ?>
				<?php
				$is_active     = isset( $active['slug'] ) && $active['slug'] === $slug;
				$unapp_missing = unapp_starter_missing_requirement( $site );
				?>
				<div class="unapp-starter<?php echo $is_active ? ' is-active' : ''; ?>" data-starter="<?php echo esc_attr( $slug ); ?>" data-starter-search="<?php echo esc_attr( unapp_starter_search_text( $slug, $site ) ); ?>" data-starter-categories="<?php echo esc_attr( implode( ' ', $site['categories'] ?? array() ) ); ?>" <?php if ( ! unapp_starter_matches( $slug, $site, $query, $category ) ) : ?>hidden<?php endif; ?>>
					<div class="unapp-starter__preview"
						style="background:linear-gradient(135deg, <?php echo esc_attr( $site['swatches'][0] ); ?> 0%, <?php echo esc_attr( $site['swatches'][1] ); ?> 100%)">
						<?php
						// A starter added by a plugin carries its own thumbnail URL;
						// the theme's own starters name a bundled file.
						$unapp_thumb = '';
						if ( ! empty( $site['thumb_url'] ) ) {
							$unapp_thumb = $site['thumb_url'];
						} elseif ( ! empty( $site['thumb'] ) && file_exists( get_theme_file_path( 'assets/images/starters/' . $site['thumb'] . '.webp' ) ) ) {
							$unapp_thumb = get_theme_file_uri( 'assets/images/starters/' . $site['thumb'] . '.webp' );
						}
						?>
						<?php if ( $unapp_thumb ) : ?>
							<img src="<?php echo esc_url( $unapp_thumb ); ?>"
								alt="<?php
								/* translators: %s: starter site name. */
								echo esc_attr( sprintf( __( 'The home page the %s starter builds', 'unapp' ), $site['title'] ) );
								?>" loading="lazy" decoding="async" width="640" height="480">
						<?php else : ?>
							<span class="unapp-starter__preview-card" aria-hidden="true"></span>
						<?php endif; ?>
					</div>
					<div class="unapp-starter__body">
						<h2><?php echo esc_html( $site['title'] ); ?><?php echo $is_active ? ' <span class="unapp-starter__badge">' . esc_html__( 'Applied', 'unapp' ) . '</span>' : ''; ?></h2>
						<p class="unapp-starter__swatches" aria-hidden="true">
							<?php foreach ( $site['swatches'] as $unapp_swatch ) : ?>
								<span style="background:<?php echo esc_attr( $unapp_swatch ); ?>"></span>
							<?php endforeach; ?>
						</p>
						<p><?php echo esc_html( $site['summary'] ); ?></p>
						<p class="unapp-starter__requirements"><?php echo esc_html( empty( $site['requires'] ) ? __( 'Free · Native blocks · No required plugins', 'unapp' ) : sprintf( /* translators: %s: plugin name. */ __( 'Free · Requires %s', 'unapp' ), unapp_starter_requirement_label( $site['requires'] ) ) ); ?></p>
						<?php $unapp_page_count = count( $site['pages'] ); ?>
						<p class="unapp-starter__meta">
							<?php
							printf(
								/* translators: %d: supporting pages available with the full website option. */
								esc_html( _n( 'One-page or full site · %d supporting page', 'One-page or full site · %d supporting pages', $unapp_page_count, 'unapp' ) ),
								absint( $unapp_page_count )
							);
							?>
						</p>
						<div class="unapp-starter__buttons">
							<a class="button" href="<?php echo esc_url( add_query_arg( array( 'page' => 'unapp-starter-sites', 'step' => 'preview', 'starter' => $slug ), admin_url( 'themes.php' ) ) ); ?>"><?php esc_html_e( 'Preview', 'unapp' ); ?></a>
							<a class="button button-primary" href="<?php echo esc_url( add_query_arg( array( 'page' => 'unapp-starter-sites', 'step' => 'brand', 'starter' => $slug ), admin_url( 'themes.php' ) ) ); ?>">
								<?php echo $is_active ? esc_html__( 'Set up again', 'unapp' ) : esc_html__( 'Set up this starter', 'unapp' ); ?>
							</a>
							<?php if ( $unapp_missing ) : ?>
								<span class="unapp-starter__skip">
									<?php
									/* translators: %s: plugin name, e.g. WooCommerce. */
									printf( esc_html__( 'Needs %s, which the setup offers to install', 'unapp' ), esc_html( unapp_starter_requirement_label( $unapp_missing ) ) );
									?>
								</span>
							<?php else : ?>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
									<?php wp_nonce_field( 'unapp_apply_starter' ); ?>
									<input type="hidden" name="action" value="unapp_apply_starter">
									<input type="hidden" name="request_id" value="<?php echo esc_attr( wp_generate_uuid4() ); ?>">
									<input type="hidden" name="starter" value="<?php echo esc_attr( $slug ); ?>">
									<details>
										<summary class="unapp-starter__skip"><?php esc_html_e( 'Quick setup', 'unapp' ); ?></summary>
										<p><?php esc_html_e( 'Publish the full site using this design and your existing site name. This replaces your homepage, menu, styles, header and footer.', 'unapp' ); ?></p>
										<?php unapp_sample_choice( $slug ); ?>
										<button type="submit" class="button"><?php esc_html_e( 'Publish starter site', 'unapp' ); ?></button>
									</details>
								</form>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
		/**
		 * Fires at the bottom of the Starter Sites screen, inside its .wrap.
		 *
		 * @since 2.5.5
		 */
		do_action( 'unapp_starter_screen_footer' );
		?>
	</div>
	<?php
	unapp_starter_styles();
}

/**
 * The step indicator shown above every wizard step.
 *
 * @param string $current Current step key.
 */
function unapp_wizard_steps( $current ) {
	$steps = array(
		'choose'  => __( 'Choose a starter', 'unapp' ),
		'brand'   => __( 'Name and look', 'unapp' ),
		'plugins' => __( 'Finish', 'unapp' ),
	);
	$keys  = array_keys( $steps );
	$at    = array_search( $current, $keys, true );
	$at    = false === $at ? 0 : $at;
	$n     = 0;

	echo '<ol class="unapp-steps">';
	foreach ( $steps as $key => $label ) {
		$state = $n === $at ? ' is-current' : ( $n < $at ? ' is-done' : '' );
		printf(
			'<li class="unapp-step%s"><span class="unapp-step__n">%d</span>%s</li>',
			esc_attr( $state ),
			absint( $n + 1 ),
			esc_html( $label )
		);
		++$n;
	}
	echo '</ol>';
}

/**
 * Styles for the starter screen and the wizard.
 */
function unapp_starter_styles() {
	?>
	<style>
		.unapp-starters__intro { max-width: 70ch; }
		.unapp-starters__grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr)); gap: 20px; margin-top: 24px; }
		.unapp-starter { background: #fff; border: 1px solid #dcdcde; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; }
		.unapp-starter.is-active { border-color: #2271b1; box-shadow: 0 0 0 1px #2271b1; }
		.unapp-starter__preview { height: 190px; display: flex; align-items: flex-end; justify-content: center; padding: 0 24px; overflow: hidden; }
		.unapp-starter__preview img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: top center; padding: 0; }
		.unapp-starter__swatches { display: flex; gap: 4px; margin: 0 0 2px !important; }
		.unapp-starter__swatches span { width: 13px; height: 13px; border-radius: 50%; box-shadow: inset 0 0 0 1px rgba(0,0,0,.12); }
		.unapp-starter__preview-card { display: block; width: 100%; height: 62px; background: #fff; border-radius: 8px 8px 0 0; box-shadow: 0 -6px 18px rgba(0,0,0,.12); }
		.unapp-starter__body { padding: 16px 20px 20px; display: flex; flex-direction: column; gap: 8px; flex: 1; }
		.unapp-starter__body h2 { font-size: 15px; margin: 0; }
		.unapp-starter__badge { display: inline-block; margin-inline-start: 6px; padding: 1px 8px; border-radius: 999px; background: #2271b1; color: #fff; font-size: 11px; vertical-align: middle; }
		.unapp-starter__body p { margin: 0; color: #50575e; font-size: 13px; }
		.unapp-starter__meta { color: #787c82 !important; font-size: 12px !important; }
		.unapp-starter form { margin-top: 0; padding-top: 0; }
		.unapp-starter__buttons { margin-top: auto; padding-top: 10px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
		.unapp-starter summary.unapp-starter__skip { cursor: pointer; }
		.unapp-starter details > p { margin-block: 10px; }
		.unapp-starter__skip { color: #50575e !important; font-size: 12px; text-decoration: underline; }
		.unapp-steps { display: flex; flex-wrap: wrap; gap: 8px 28px; list-style: none; margin: 20px 0 26px; padding: 0; }
		.unapp-step { display: flex; align-items: center; gap: 8px; color: #787c82; font-size: 13px; }
		.unapp-step__n { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: #dcdcde; color: #50575e; font-size: 12px; font-weight: 600; }
		.unapp-step.is-current { color: #1d2327; font-weight: 600; }
		.unapp-step.is-current .unapp-step__n { background: #2271b1; color: #fff; }
		.unapp-step.is-done .unapp-step__n { background: #00a32a; color: #fff; }
		.unapp-wizard { max-width: 820px; }
		.unapp-wizard h2 { margin-top: 0; font-size: 1.5rem; }
		.unapp-wizard__lede { max-width: 68ch; color: #50575e; font-size: 14px; }
		.unapp-wizard__hint { color: #787c82; font-size: 13px; margin-top: -6px; }
		.unapp-wizard__panel { background: #fff; border: 1px solid #dcdcde; border-radius: 8px; padding: 18px 20px; margin: 18px 0; }
		.unapp-wizard__panel h3 { margin-top: 0; font-size: 14px; }
		.unapp-field { display: block; margin-bottom: 14px; }
		.unapp-field label, .unapp-field__label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 4px; }
		.unapp-field input[type="text"] { width: 100%; max-width: 420px; }
		.unapp-logo { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
		.unapp-logo__preview { max-width: 140px; max-height: 60px; border: 1px solid #dcdcde; border-radius: 6px; padding: 4px; background: #fff; }
		.unapp-swatches { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 10px; }
		.unapp-swatches--type { grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); }
		.unapp-swatch { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border: 1px solid #dcdcde; border-radius: 8px; cursor: pointer; font-size: 13px; background: #fff; }
		.unapp-swatch:has(input:checked) { border-color: #2271b1; box-shadow: 0 0 0 1px #2271b1; }
		.unapp-swatch input { margin: 0; }
		.unapp-swatch__dots { display: inline-flex; }
		.unapp-swatch__dots span { width: 15px; height: 15px; border-radius: 50%; box-shadow: inset 0 0 0 1px rgba(0,0,0,.12); }
		.unapp-swatch__dots span + span { margin-left: -5px; }
		.unapp-plugin { display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 12px 0; border-bottom: 1px solid #f0f0f1; }
		.unapp-plugin:last-child { border-bottom: 0; }
		.unapp-plugin p { margin: 4px 0 0; color: #50575e; font-size: 13px; max-width: 60ch; }
		.unapp-wizard__summary { background: #fff; border: 1px solid #dcdcde; border-radius: 8px; padding: 18px 20px; margin: 18px 0; }
		.unapp-wizard__summary h3 { margin-top: 0; font-size: 14px; }
		.unapp-wizard__summary ul { margin: 10px 0 0 18px; color: #50575e; font-size: 13px; list-style: disc; }
		.unapp-wizard__actions { display: flex; align-items: center; gap: 10px; margin-top: 22px; }
		.unapp-wizard--done { text-align: left; }
	</style>
	<?php
}
