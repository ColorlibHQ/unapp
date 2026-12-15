import os, sys; sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from pgen import *

# ------------------------------------------------------------- contact split
body = section(
    columns([
        column(
            eyebrow(t("Contact", "Section eyebrow label"), align="left") + "\n" +
            heading(t("Tell us what you are building"), size="xx-large") + "\n" +
            para(t("Sales questions, security reviews or a bug you cannot shake — this reaches a person, not a queue."), color="muted", size="large") + "\n" +
            group(
                group(icon_badge("mail", bg="primary", pad=12) + "\n" +
                      group(para(t("Email"), weight="600", font="heading", size="small") + "\n" +
                            para('<a href="mailto:hello@example.com">hello@example.com</a>', color="muted", size="small"),
                            layout="default", gap="20"),
                      layout="flex", wrap="nowrap", gap="30", vertical_align="center") + "\n" +
                group(icon_badge("phone", bg="primary", pad=12) + "\n" +
                      group(para(t("Phone"), weight="600", font="heading", size="small") + "\n" +
                            para('<a href="tel:+1235235598">+1 235 2355 98</a>', color="muted", size="small"),
                            layout="default", gap="20"),
                      layout="flex", wrap="nowrap", gap="30", vertical_align="center") + "\n" +
                group(icon_badge("clock", bg="primary", pad=12) + "\n" +
                      group(para(t("Hours"), weight="600", font="heading", size="small") + "\n" +
                            para(t("Mon–Fri, 9:00–18:00 CET"), color="muted", size="small"),
                            layout="default", gap="20"),
                      layout="flex", wrap="nowrap", gap="30", vertical_align="center"),
                layout="default", gap="40"),
            width="45%", gap="30"),
        column(
            group(
                # The form slot, like every niche contact section: the active form
                # plugin's form when there is one, an email fallback when not. The
                # old instruction to "add your form plugin's block here" was shown
                # to visitors on every SaaS contact page.
                contact_form("Send a message", "hello@example.com"),
                style_variation="is-style-card", radius="20px", layout="default", gap="30",
                pad={"top": "50", "bottom": "50", "left": "50", "right": "50"}),
            width="55%"),
    ], align="wide", gap="60"),
    pad=("70", "70"), gap="0")
write_pattern("contact-split", title="Contact: details and form", cats="unapp, unapp_utility, contact",
              keywords="contact, form, details, email, phone, split",
              desc="Contact details on the left and your form plugin's form, or an email fallback, on the right.",
              body=body)

# ------------------------------------------------------------- feature checklist
body = section(
    columns([
        column(
            eyebrow(t("Why teams switch", "Section eyebrow label"), align="left") + "\n" +
            heading(t("Everything the old tool made hard"), size="xx-large") + "\n" +
            columns([
                column(lst([t("Unlimited projects"), t("Custom fields"), t("Offline mode"), t("Time tracking")])),
                column(lst([t("Guest access"), t("Automations"), t("Public roadmaps"), t("Audit logs")])),
            ], gap="40") + "\n" +
            buttons([{"text": t("Compare the plans"), "url": home_anchor("pricing"), "style": "is-style-outline"}], margin={"top": "30"}),
            width="55%", vertical_align="center", gap="30"),
        column(image(uri("assets/images/dashboard-3.avif"), tattr("Unapp project board"),
                     radius="20px", shadow="card"), width="45%", vertical_align="center"),
    ], align="wide", gap="60", vertical_align="center"),
    pad=("70", "70"), gap="0")
write_pattern("feature-checklist", title="Features: two-column checklist", cats="unapp, unapp_features, features",
              keywords="features, checklist, list, comparison, switch",
              desc="A double checklist of capabilities beside a product screenshot.",
              body=body)

# ------------------------------------------------------------- legal page body
prelude = """$unapp_sections = array(
	array(
		'title' => _x( 'Who we are', 'Legal section title', 'unapp' ),
		'text'  => _x( 'This policy explains what we collect, why we collect it and what you can ask us to do with it. Replace this placeholder with your own wording before you publish.', 'Legal section body', 'unapp' ),
	),
	array(
		'title' => _x( 'Information we collect', 'Legal section title', 'unapp' ),
		'text'  => _x( 'Account details you give us, usage data from the product itself, and the technical information your browser sends with every request.', 'Legal section body', 'unapp' ),
	),
	array(
		'title' => _x( 'How we use it', 'Legal section title', 'unapp' ),
		'text'  => _x( 'To run the service, to answer your questions and to work out which parts of the product deserve more attention. We do not sell it.', 'Legal section body', 'unapp' ),
	),
	array(
		'title' => _x( 'Your rights', 'Legal section title', 'unapp' ),
		'text'  => _x( 'You can ask for a copy of your data, ask us to correct it, or ask us to delete it. Write to the address at the bottom of this page and we will reply within 30 days.', 'Legal section body', 'unapp' ),
	),
);"""
sec = (heading("<?php echo esc_html( $unapp_section['title'] ); ?>", level=2, size="x-large") + "\n" +
       para("<?php echo esc_html( $unapp_section['text'] ); ?>", color="muted"))
body = section(
    group(
        para(t("Last updated: 12 August 2026"), color="muted", size="small", font="heading",
             letter="0.06em", transform="uppercase") + "\n" +
        heading(t("Privacy policy"), level=1, size="xxx-large") + "\n" +
        para(t("A plain-language summary of how this site handles your information."), color="muted", size="large"),
        layout="default", gap="20") + "\n" +
    separator(style="wide", color="border") + "\n" +
    group('<?php foreach ( $unapp_sections as $unapp_section ) : ?>\n' +
          group(sec, layout="default", gap="20") + '\n<?php endforeach; ?>',
          layout="default", gap="50"),
    pad=("60", "70"), gap="50", content_size="720px")
write_pattern("legal", title="Legal document", cats="unapp, unapp_utility, text",
              keywords="legal, privacy, terms, policy, document",
              desc="A readable legal page: title, last-updated line and numbered sections.",
              body=body, php_prelude=prelude, viewport=900)

# ------------------------------------------------------------- alternative header
body = group(
    group(
        '<!-- wp:site-logo {"width":40} /-->\n<!-- wp:site-title {"level":0,"textAlign":"center"} /-->',
        layout="flex", justify="center", wrap="nowrap", gap="20") + "\n" +
    '<!-- wp:navigation {"ariaLabel":"' + tattr_x("Main menu", "Navigation landmark label") + '","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} /-->',
    align="full", bg="base", pad={"top": "40", "bottom": "40"}, gap="30", layout="constrained")
write_pattern("header-centered", title="Header: centred", cats="unapp, header",
              keywords="header, centered, logo, navigation, template part",
              desc="Centred site title above a centred menu — an alternative header template part.",
              body=body, block_types="core/template-part/header")

# ------------------------------------------------------------- slim footer
body = group(
    group(
        '<!-- wp:site-title {"level":0,"style":{"elements":{"link":{"color":{"text":"#ffffff"}}}}} /-->\n' +
        '<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"' + tattr_x("Footer menu", "Navigation landmark label") + '","layout":{"type":"flex"},"style":{"typography":{"textTransform":"none","letterSpacing":"0","fontWeight":"400"}},"fontFamily":"body","fontSize":"small"} -->\n'
        '<!-- wp:navigation-link {"label":"' + t("Home", ctx="Footer menu link").replace('"', "'") + '","url":"' + "<?php echo esc_url( home_url( '/' ) ); ?>" + '"} /-->\n'
        '<!-- wp:navigation-link {"label":"' + t("Blog", ctx="Footer menu link").replace('"', "'") + '","url":"' + BLOG_URL + '"} /-->\n'
        '<!-- wp:navigation-link {"label":"' + t("Privacy", ctx="Footer menu link").replace('"', "'") + '","url":"' + "<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/' ) ); ?>" + '"} /-->\n'
        '<!-- /wp:navigation -->',
        layout="flex", wrap="wrap", justify="space-between", gap="40", align="wide") + "\n" +
    group(
        para("<?php\nprintf(\n\t/* translators: 1: current year, 2: site name. */\n\tesc_html__( '© %1$s %2$s', 'unapp' ),\n\tesc_html( date_i18n( 'Y' ) ),\n\tesc_html( get_bloginfo( 'name' ) )\n);\n?>",
             size="small", custom_color="rgba(255,255,255,0.75)") + "\n" +
        social([("x", "https://x.com"), ("linkedin", "https://linkedin.com"), ("github", "https://github.com")],
               size="has-small-icon-size", color=None, value="#ffffff"),
        layout="flex", wrap="wrap", justify="space-between", gap="30", align="wide"),
    align="full", bg="dark", custom_text="#ffffff", pad={"top": "60", "bottom": "50"}, gap="40",
    layout="constrained",
    # White, not base: base is near-black in the Midnight palette.
    elements={"link": {"color": {"text": "#ffffff"}, ":hover": {"color": {"text": "var:preset|color|secondary"}}}})
write_pattern("footer-slim", title="Footer: slim", cats="unapp, footer",
              keywords="footer, slim, simple, minimal, template part",
              desc="A one-row footer with the site title, a short menu, copyright and social links.",
              body=body, block_types="core/template-part/footer")
print("batch 7 written")

# ------------------------------------------------------------- native design presets
# These contain site-owned branding and menus, with no sample contact details.
main_menu = '<!-- wp:navigation {"ariaLabel":"' + tattr_x("Main menu", "Navigation landmark label") + '","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} /-->'
brand = group('<!-- wp:site-logo {"width":40} /-->\n<!-- wp:site-title {"level":0} /-->',
              layout="flex", wrap="nowrap", gap="20")
body = group(group(brand + "\n" + group(main_menu, layout="flex", wrap="nowrap"),
                   align="wide", class_name="unapp-header-row", layout="flex", wrap="nowrap", justify="space-between"),
             align="full", bg="base", pad={"top":"30", "bottom":"30"}, layout="constrained")
write_pattern("header-simple", title="Header: simple", cats="unapp, header", keywords="header, simple, menu, branding",
              desc="Site branding and the primary menu, without a call-to-action button.",
              body=body, block_types="core/template-part/header")

footer_menu = '<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"' + tattr_x("Footer menu", "Navigation landmark label") + '","layout":{"type":"flex","flexWrap":"wrap"},"fontSize":"small"} /-->'
footer_brand = '<!-- wp:site-title {"level":0} /-->\n<!-- wp:site-tagline {"fontSize":"small"} /-->'
# Conditional policy link points only at the site's actual privacy-policy page.
policy = '<?php if ( get_privacy_policy_url() ) : ?>\n' + para('<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">' + t("Privacy policy") + '</a>', size="small") + '\n<?php endif; ?>'
copyright = para(php_format("get_bloginfo( 'name' )", "© %s", "Copyright with site name", "%s: site name."), size="small")
legal = group(copyright + "\n" + policy, layout="flex", justify="space-between", wrap="wrap", gap="30", align="wide")
for slug, title, inside, desc in (
    ("footer-columns", "Footer: brand and menu", split(group(footer_brand, class_name="unapp-footer-brand", gap="20"), footer_menu, left_width="45%", right_width="55%", align="top") + "\n" + legal,
     "Site name, tagline and a footer menu in two columns, followed by copyright and the site's privacy-policy link."),
    ("footer-bar", "Footer: compact bar", group(footer_brand + "\n" + footer_menu, align="wide", layout="flex", justify="space-between", wrap="wrap", gap="40") + "\n" + legal,
     "A compact row of site branding and navigation, with copyright and the site's privacy-policy link."),
    ("footer-minimal", "Footer: minimal", group(footer_brand, align="wide", gap="20") + "\n" + legal,
     "Site branding, copyright and the site's privacy-policy link, without a menu."),
):
    body = section_std(inside, bg="surface", pad=("60", "50"), gap="40", class_name="unapp-preset-footer")
    write_pattern(slug, title=title, cats="unapp, footer", keywords="footer, branding, navigation, template part",
                  desc=desc, body=body, block_types="core/template-part/footer")
print("native header and footer presets written")

# An older SaaS import could inherit parts/footer.html without a saved part.
# Resolve that case without writing to the database or changing the bar preset.
write_pattern("hidden-default-footer", title="Footer", cats="footer", keywords="footer", inserter=False,
              desc="Site footer.", php_prelude="""$unapp_setup         = get_option( 'unapp_front_page_setup', array() );
$unapp_site          = get_option( 'unapp_active_starter', array() );
$unapp_legacy_footer = ! empty( $unapp_setup['home'] )
	&& 'saas' === ( $unapp_site['slug'] ?? 'saas' )
	&& version_compare( $unapp_setup['version'] ?? '0', '2.6.1-rc.1', '<' );""",
              body="<?php if ( $unapp_legacy_footer ) : ?>\n" + pattern_ref("unapp/footer")
                   + "\n<?php else : ?>\n" + pattern_ref("unapp/footer-bar") + "\n<?php endif; ?>")

# Six intentionally different endings. The marked brand group is where the
# business profile inserts site-owned contact details, including after edits.
def signature(text):
    return group(footer_brand + "\n" + para(t(text), color="muted"),
                 class_name="unapp-footer-brand", gap="20")


def footer_row(inside):
    return group(inside, align="wide", layout="flex", justify="space-between", wrap="wrap", gap="40")


rule = separator(color="primary")
for niche, title, bg, content in (
    ("coach", "Coaching", "surface",
     split(signature("Individual coaching and team workshops."), footer_menu, left_width="60%", right_width="40%")),
    ("photographer", "Photography", "base",
     rule + "\n" + footer_row(signature("Available for editorial and private commissions.") + "\n" + footer_menu)),
    ("nonprofit", "Community", "surface",
     group(signature("Volunteer, offer supplies or ask for support."), align="wide", bg="base",
           pad={edge: "50" for edge in ("top", "bottom", "left", "right")}, radius="16px")
     + "\n" + footer_menu),
    ("home-services", "Property maintenance", "base",
     rule + "\n" + split(footer_menu, signature("Include a postcode and a short job description with your enquiry."),
                           left_width="55%", right_width="45%", align="top")),
    ("cleaning", "Cleaning", "surface",
     footer_row(signature("Home and workplace visits by arrangement.") + "\n" + footer_menu) + "\n" + separator()),
    ("salon", "Hair studio", "base",
     group(signature("Cuts, styling and colour by appointment.") + "\n" + footer_menu, align="wide", layout="flex",
           orientation="vertical", justify="center", gap="30", class_name="unapp-salon-signature") + "\n" + rule),
):
    write_pattern("footer-" + niche, title="Footer: " + title, cats="unapp, footer", keywords="footer, " + niche,
                  desc="Branding, navigation and site information.", block_types="core/template-part/footer",
                  body=section_std(content + "\n" + legal, bg=bg, gap="40", pad=("60", "40")))
