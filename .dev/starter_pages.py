"""Page-specific compositions made from the same editable source sections."""
import json
from pgen import group, image, label, lst, para, split, t, tattr, uri

# Text stays in the source section. Replace only the introduction, preserving
# the service grid's position, its field markers, anchors and translated CTA.
ART = {
    "church-visit": ("church-welcome.webp", "The church ready for a Sunday gathering", "arch"),
    "fitness-memberships": ("fitness-community.webp", "A group training together under the brick arches", "slice"),
    "restaurant-menu": ("restaurant-seasonal.webp", "Roasted fish with spring greens and herbs", "plate"),
    "shop-faq": ("shop-workbench.webp", "Stitching canvas and leather at the workbench", "inset"),
    "realestate-fees": ("property-terrace.webp", "A row of terraced homes", "landscape"),
    "medical-services": ("practice-room.webp", "The treatment room and dental chair", "arch"),
    "education-courses": ("course-workshop.webp", "A hand plane and stool on a workshop bench", "print"),
    "events-programme": ("conference-poster.svg", "Longform conference poster", "poster"),
    "agency-team": ("agency-launch.svg", "The studio’s interiors identity and website project", "inset"),
    "finance-services": ("financial-plan.svg", "An illustrated financial plan", "inset"),
    "coach-about": ("niche-coach.webp", "Two chairs and a notebook in the coaching room", "portrait"),
    "photographer-about": ("niche-photographer-architecture.webp", "Light falling on a curved staircase", "portrait"),
    "nonprofit-programmes": ("niche-nonprofit.webp", "Fresh produce and supplies ready for distribution", "landscape"),
    "home-services-services": ("niche-home-services.webp", "Hand tools and a drill on an oak workbench", "slice"),
    "cleaning-services": ("niche-cleaning.webp", "Cleaning supplies and folded cloths", "inset"),
    "salon-services": ("niche-salon.webp", "Styling chair and mirror in the studio", "arch"),
}

# Short native lists answer a specific question before a visitor gets in touch.
NOTES = {
    "coach-services": ("Bring a decision to your first call", ["What needs to change?", "Who will be affected?", "When do you need to decide?"]),
    "coach-contact": ("A short introduction is enough", ["Your role and team", "One challenge you want to explore", "A good time to talk"]),
    "photographer-contact": ("Include in your brief", ["Location and shoot dates", "Where the images will appear", "Delivery format and deadline"]),
    "nonprofit-support": ("Before bringing supplies", ["Check what is needed this week", "Describe the items and quantities", "Arrange a drop-off time"]),
    "nonprofit-contact": ("Choose a starting point", ["Ask about a community meal", "Offer a skill or a few hours", "Check which supplies are needed"]),
    "home-services-location": ("Planning the visit", ["Send your postcode", "Mention parking or access limits", "Include any building rules"]),
    "home-services-contact": ("For a more accurate quote", ["A photo of the whole area", "A close-up of the repair", "Approximate measurements"]),
    "cleaning-location": ("Before a first visit", ["Confirm the postcode and access", "Agree which rooms take priority", "Point out delicate surfaces"]),
    "cleaning-contact": ("Your cleaning brief", ["Rooms and bathrooms", "One visit or a regular slot", "Pets and product preferences"]),
    "salon-location": ("Getting ready", ["Bring a reference photo", "Tell us about recent colour treatments", "Ask about access or a quiet appointment"]),
    "salon-contact": ("Request an appointment", ["Cut, colour or consultation", "Hair length and texture", "Two dates that work for you"]),
    "events-tickets": ("Before you book", ["Choose a ticket tier", "Check the venue and travel details", "Tell us about any access needs"]),
    "finance-team": ("Getting to know your adviser", ["Who will I meet?", "What will advice cost?", "How often will we review my plan?"]),
}

# Detail beside an existing two-column form, directions or opening hours.
DETAILS = {
    "portfolio-contact": ("Project outline", "Share a launch date, the deliverables and a working budget range."),
    "agency-contact": ("A useful brief", "Who do you need to reach? What should they do differently after the launch?"),
    "church-contact": ("First visit", "Ask about step-free access, children’s groups or meeting someone at the door."),
    "blog-contact": ("Pitch an essay", "Send the idea in a sentence and a link to one piece you enjoyed writing."),
    "fitness-location": ("First session", "Bring a water bottle and indoor trainers. Allow time to meet your coach before the warm-up."),
    "restaurant-hours": ("Booking a table", "Include your party size, preferred time and any dietary requirements."),
    "realestate-valuation": ("For your valuation", "Tell us the property type, number of bedrooms and any recent improvements."),
    "medical-hours": ("Appointments", "For privacy, keep medical details out of your initial email."),
    "education-contact": ("Finding your course", "Mention your experience, what you would like to make and which days suit you."),
    "events-venue": ("On arrival", "Have your booking confirmation ready and collect your badge before the opening session."),
    "finance-contact": ("Before we speak", "A short outline of your goals is enough. Leave account numbers and documents out of email."),
    "contact-split": ("Product support", "Include your browser and the step where you got stuck. Keep passwords out of your message."),
}

# Page starters used by the software site do not carry the industry prefix.
SOFTWARE = {"contact-split", "collaborate", "pricing", "features-offset"}


def page_opening(slug, markup):
    niche = "saas" if slug in SOFTWARE else "home-services" if slug.startswith("home-services-") else slug.split("-")[0]
    if "-" not in slug and slug not in SOFTWARE:
        return markup
    # Keep one root for content-only editing, section swaps and the guide.
    start, body = markup.split("\n", 1)
    if not start.startswith("<!-- wp:group "):
        raise ValueError(f"{slug}: expected a group")
    attrs = json.loads(start[len("<!-- wp:group "):-4])
    classes = "unapp-opening unapp-page-" + niche
    if slug in ("portfolio-work", "photographer-work", "agency-case-study", "realestate-listings",
                "fitness-schedule", "events-tickets", "nonprofit-support", "shop-featured"):
        classes += " unapp-index-" + slug
    attrs["className"] = (attrs.get("className", "") + " " + classes).strip()
    body = body.replace('class="wp-block-group alignfull', 'class="wp-block-group alignfull ' + classes, 1)
    if slug in ART or slug in NOTES:
        first = body.index("<!-- wp:group ")
        last = body.index("<!-- /wp:group -->", first) + len("<!-- /wp:group -->")
        intro = body[first:last]
        assert "<h1 " in intro and intro.count("<!-- wp:group ") == 1, slug
        if slug in ART:
            file, alt, layout = ART[slug]
            ratio = {"plate": "1", "portrait": "4/5", "landscape": "2/1"}.get(layout, "4/3")
            art = image(uri("assets/images/showcase/" + file), tattr(alt), class_name="unapp-art-" + layout,
                        aspect=None if file.endswith(".svg") else ratio, scale=None if file.endswith(".svg") else "cover")
            width = {"plate": 32, "portrait": 42, "landscape": 54, "poster": 36}.get(layout, 40)
            if layout in ("portrait", "poster", "print", "plate"):
                intro = split(art, intro, left_width=f"{width}%", right_width=f"{100-width}%")
            else:
                intro = split(intro, art, left_width=f"{100-width}%", right_width=f"{width}%")
        else:
            title, items = NOTES[slug]
            checklist = group(label(t(title)) + "\n" + lst([t(i) for i in items],
                              style="steps" if niche in ("home-services", "events", "nonprofit") else "checklist"),
                              bg="base" if "is-style-section-soft" in start else "surface",
                              pad={edge: "50" for edge in ("top", "bottom", "left", "right")}, gap="30",
                              class_name="unapp-brief")
            intro = split(intro, checklist, left_width="55%", right_width="45%")
        body = body[:first] + intro + body[last:]
    if slug in DETAILS:
        title, note = DETAILS[slug]
        aside = group(label(t(title)) + "\n" + para(t(note)), gap="20", class_name="unapp-aside")
        end = body.index("<!-- /wp:column -->", body.index("</h1>"))
        end = body.rindex("</div>", 0, end)
        body = body[:end] + aside + "\n" + body[end:]
    return "<!-- wp:group " + json.dumps(attrs, separators=(",", ":")) + " -->\n" + body
