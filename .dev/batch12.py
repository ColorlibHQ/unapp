import os, sys; sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from pgen import *

DEMOS = [
 ("demo-saas", "Starter site: SaaS & app", "starter site, saas, app, software, landing",
  "The home page for the SaaS starter site: product showcase, logo cloud, features, steps, proof, pricing and a closing call to action.",
  ["hero-split","logo-cloud","features-zigzag","how-it-works","screens","testimonials","pricing","faq-accordion","cta-band"]),
 ("demo-portfolio", "Starter site: Portfolio", "starter site, portfolio, designer, freelance, creative",
  "The home page for the Portfolio starter site: introduction, selected work, about, process, rates, a client quote and current availability.",
  ["portfolio-hero","portfolio-work","portfolio-about","portfolio-process","portfolio-services","portfolio-testimonial","portfolio-contact"]),
 ("demo-church", "Starter site: Church", "starter site, church, faith, community, worship",
  "The home page for the Church starter site: welcome, service times, what to expect, ministries, staff, events, giving and an invitation.",
  ["church-hero","church-times","church-visit","church-events","church-staff","church-ministries","church-giving"]),
 ("demo-blog", "Starter site: Blog & magazine", "starter site, blog, magazine, writer, publication",
  "The home page for the Blog starter site: masthead, featured post, category tiles, author introduction and a subscribe band.",
  ["blog-masthead","blog-featured","blog-categories","blog-author-intro","blog-subscribe"]),
 ("demo-fitness", "Starter site: Fitness studio", "starter site, fitness, gym, studio, training",
  "The home page for the Fitness starter site: hero, timetable, the studio, coaches, numbers, member stories, memberships and a join band.",
  ["fitness-hero","fitness-schedule","fitness-intro","fitness-coaches","fitness-results","fitness-testimonials","fitness-memberships","fitness-cta"]),
 ("demo-restaurant", "Starter site: Restaurant", "starter site, restaurant, cafe, bistro, food, menu",
  "The home page for the Restaurant starter site: plated dish, the week's menu, the kitchen, reviews, hours and a booking band.",
  ["restaurant-hero","restaurant-menu","restaurant-kitchen","restaurant-reviews","restaurant-hours","restaurant-cta"]),
 ("demo-agency", "Starter site: Agency", "starter site, agency, studio, creative, design, freelance",
  "The home page for the Agency starter site: introduction, clients, a featured project, capabilities, engagements, the studio and an enquiry form.",
  ["agency-hero","agency-clients","agency-case-study","agency-services","agency-engagements","agency-team","agency-contact"]),
 ("demo-shop", "Starter site: Shop", "starter site, shop, store, ecommerce, woocommerce, products",
  "The home page for the Shop starter site: storefront hero, newest products, promises, the workshop, delivery answers and a closing band.",
  ["shop-hero","shop-featured","shop-promise","shop-workshop","shop-faq","shop-cta"]),
 ("demo-realestate", "Starter site: Property", "starter site, real estate, property, estate agent, homes",
  "The home page for the Property starter site: introduction, current listings, published fees and a valuation enquiry.",
  ["realestate-hero","realestate-listings","realestate-fees","realestate-valuation"]),
 ("demo-medical", "Starter site: Practice", "starter site, medical, dental, clinic, practice, health",
  "The home page for the Practice starter site: introduction, treatments, clinicians, patient questions and opening hours.",
  ["medical-hero","medical-services","medical-team","medical-faq","medical-hours"]),
 ("demo-education", "Starter site: Courses", "starter site, education, courses, school, workshop, learning",
  "The home page for the Courses starter site: introduction, the term's courses, tutors, questions and a booking band.",
  ["education-hero","education-courses","education-tutors","education-faq","education-cta"]),
 ("demo-events", "Starter site: Conference", "starter site, events, conference, tickets, speakers",
  "The home page for the Conference starter site: event poster, programme, speakers, tickets and the venue.",
  ["events-hero","events-programme","events-speakers","events-tickets","events-venue"]),
 ("demo-finance", "Starter site: Finance & advisory", "starter site, finance, advisor, consulting, professional",
  "The home page for the Finance starter site: trust-led hero, credentials, services, process, fees, advisers, questions, contact and the risk warning.",
  ["finance-hero","finance-credentials","finance-services","finance-process","finance-fees","finance-team","finance-faq","finance-contact","finance-disclaimer"]),
]
for slug, title, keywords, desc, refs in DEMOS:
    body = "\n".join(pattern_ref("unapp/" + r) for r in refs)
    write_pattern(slug, title=title, cats="unapp_page", keywords=keywords, desc=desc,
                  body=body, block_types="core/post-content", post_types="page, wp_template")
print("batch 12 written:", len(DEMOS))
