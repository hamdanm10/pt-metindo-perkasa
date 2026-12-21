<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Landing Content the Admin Manages
|--------------------------------------------------------------------------
|
| One entry per admin page, one page for each page of the landing (home, about, contact, the three lists, and the footer with
| the search engine texts), and in it the fields of that page in the order the form shows them. Nothing outside this list is saved.
| Every field is required: the landing shows exactly what is stored, and shows nothing for a field that is empty. The first values
| come from database/seeders/LandingContentSeeder.php. A field has:
|
|   type         text, textarea, email, or image (a photo the admin uploads)
|   translatable true for one value per landing language, false for one value in all of them
|   max          the longest text, in characters (0 for a photo)
|   label        the translation key of the field label (default: landing_content.fields.<key with dots as underscores>)
|   section      the heading the form groups the field under (landing_content.sections.<section>)
|   item         true for one of several repeated items; the label then names the item
|
| `lists` are the other admin pages (offices, logos, stores...) that feed the same landing page, shown as links under the form.
|
*/

return [

    'pages' => [

        'home' => [
            'fields' => [
                'intro.video_id' => ['type' => 'text', 'translatable' => false, 'max' => 40],
                'home.hero.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'label' => 'landing_content.labels.heading', 'section' => 'hero'],
                'home.hero.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 300, 'label' => 'landing_content.labels.paragraph', 'section' => 'hero'],
                'home.hero.bubble.0' => ['type' => 'text', 'translatable' => true, 'max' => 90, 'label' => 'landing_content.labels.bubble1', 'section' => 'hero'],
                'home.hero.bubble.1' => ['type' => 'text', 'translatable' => true, 'max' => 90, 'label' => 'landing_content.labels.bubble2', 'section' => 'hero'],
                'home.hero.bubble.2' => ['type' => 'text', 'translatable' => true, 'max' => 90, 'label' => 'landing_content.labels.bubble3', 'section' => 'hero'],
                'home.ecommerce.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'label' => 'landing_content.labels.heading', 'section' => 'ecommerce'],
                'home.ecommerce.hint' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'label' => 'landing_content.labels.paragraph', 'section' => 'ecommerce'],
                'home.video.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'label' => 'landing_content.labels.heading', 'section' => 'video'],
                'home.video.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'label' => 'landing_content.labels.paragraph', 'section' => 'video'],
                'home.catalog.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'label' => 'landing_content.labels.heading', 'section' => 'catalog'],
                'home.catalog.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'label' => 'landing_content.labels.paragraph', 'section' => 'catalog'],
                'home.services.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'label' => 'landing_content.labels.small_heading', 'section' => 'services'],
                'home.services.intro' => ['type' => 'text', 'translatable' => true, 'max' => 100, 'label' => 'landing_content.labels.heading', 'section' => 'services'],
                'home.clients.eyebrow' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'label' => 'landing_content.labels.small_heading', 'section' => 'clients'],
                'home.gallery.label' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'label' => 'landing_content.labels.small_heading', 'section' => 'gallery'],
                'home.gallery.slides.celebration.label' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'label' => 'landing_content.labels.photo_label_celebration', 'section' => 'gallery'],
                'home.gallery.slides.celebration.caption' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'label' => 'landing_content.labels.photo_caption_celebration', 'section' => 'gallery'],
                'home.gallery.slides.teamwork.label' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'label' => 'landing_content.labels.photo_label_teamwork', 'section' => 'gallery'],
                'home.gallery.slides.teamwork.caption' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'label' => 'landing_content.labels.photo_caption_teamwork', 'section' => 'gallery'],
                'home.gallery.slides.togetherness.label' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'label' => 'landing_content.labels.photo_label_togetherness', 'section' => 'gallery'],
                'home.gallery.slides.togetherness.caption' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'label' => 'landing_content.labels.photo_caption_togetherness', 'section' => 'gallery'],
                'home.articles.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'label' => 'landing_content.labels.heading', 'section' => 'articles'],
                'home.articles.intro' => ['type' => 'text', 'translatable' => true, 'max' => 200, 'label' => 'landing_content.labels.paragraph', 'section' => 'articles'],
                'home.about.label' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'label' => 'landing_content.labels.small_heading', 'section' => 'about'],
                'home.about.lines.0' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'label' => 'landing_content.labels.line1', 'section' => 'about'],
                'home.about.lines.1' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'label' => 'landing_content.labels.line2', 'section' => 'about'],
                'home.about.lines.2' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'label' => 'landing_content.labels.line3', 'section' => 'about'],
                'home.about.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'label' => 'landing_content.labels.paragraph', 'section' => 'about'],
                'photo.gallery-celebration' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_celebration'],
                'photo.gallery-teamwork' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_teamwork'],
                'photo.gallery-togetherness' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_togetherness'],
                'photo.video-thumbnail' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_video'],
            ],
            'lists' => [
                'app.landing-clients.index' => 'dashboard.nav.landing_clients',
                'app.landing-partners.index' => 'dashboard.nav.landing_partners',
                'app.landing-testimonials.index' => 'dashboard.nav.landing_testimonials',
                'app.landing-marketplaces.index' => 'dashboard.nav.landing_marketplaces',
            ],
        ],

        'about' => [
            'fields' => [
                'photo.about-company' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_about_company'],
                'photo.about-facilities' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_about_facilities'],
                'pages.about.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'section' => 'about_top'],
                'pages.about.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 300, 'section' => 'about_top'],
                'pages.about.approach.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'section' => 'about_approach'],
                'pages.about.approach.first' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'section' => 'about_approach'],
                'pages.about.approach.second' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'section' => 'about_approach'],
                'pages.about.vision.title' => ['type' => 'text', 'translatable' => true, 'max' => 50, 'section' => 'about_vision'],
                'pages.about.vision.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'section' => 'about_vision'],
                'pages.about.mission.title' => ['type' => 'text', 'translatable' => true, 'max' => 50, 'section' => 'about_mission'],
                'pages.about.mission.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'section' => 'about_mission'],
                'pages.about.facilities.title' => ['type' => 'text', 'translatable' => true, 'max' => 50, 'section' => 'about_facilities'],
                'pages.about.facilities.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'section' => 'about_facilities'],
                'pages.about.principles.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'about_principles'],
                'pages.about.principles.items.document.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.document.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.repeat.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.repeat.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.verify.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.verify.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'about_principles', 'item' => true],
                'pages.about.subsidiaries.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'about_subsidiaries'],
                'pages.about.subsidiaries.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 300, 'section' => 'about_subsidiaries'],
            ],
            'lists' => [
                'app.landing-offices.index' => 'dashboard.nav.landing_offices',
            ],
        ],

        'contact' => [
            'fields' => [
                'contact.email' => ['type' => 'email', 'translatable' => false, 'max' => 150, 'section' => 'contact_details'],
                'contact.address' => ['type' => 'textarea', 'translatable' => true, 'max' => 300, 'section' => 'contact_details'],
                'contact.hours' => ['type' => 'text', 'translatable' => true, 'max' => 150, 'section' => 'contact_details'],
                'pages.contact.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'contact'],
                'pages.contact.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'section' => 'contact'],
                'pages.contact.choose' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'section' => 'contact'],
                'pages.contact.choose_hint' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'section' => 'contact'],
                'pages.contact.direct' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'contact'],
                'pages.contact.find' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'contact'],
                'pages.contact.empty' => ['type' => 'text', 'translatable' => true, 'max' => 150, 'section' => 'contact'],
                'pages.contact.steps.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'contact_steps'],
                'pages.contact.steps.choose.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.choose.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.write.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.write.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.reply.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.reply.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.form.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'contact_form'],
                'pages.contact.form.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 350, 'section' => 'contact_form'],
            ],
            'lists' => [
                'app.landing-offices.index' => 'dashboard.nav.landing_offices',
                'app.whatsapp.index' => 'dashboard.nav.whatsapp',
            ],
        ],

        'listings' => [
            'fields' => [
                'pages.processes.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'processes'],
                'pages.processes.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'section' => 'processes'],
                'pages.processes.organised.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'section' => 'processes_organised'],
                'pages.processes.organised.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'section' => 'processes_organised'],
                'pages.processes.organised.steps.category.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.category.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.process.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.process.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.diagram.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.diagram.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.materials.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.materials.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'processes_organised', 'item' => true],
                'pages.services.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'services'],
                'pages.services.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'section' => 'services'],
                'pages.services.how.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'services_how'],
                'pages.services.how.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'section' => 'services_how'],
                'pages.services.how.steps.enquiry.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.enquiry.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.spec_review.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.spec_review.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.process_supply.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.process_supply.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.delivery.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.delivery.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'section' => 'services_how', 'item' => true],
                'pages.articles.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'section' => 'articles'],
                'pages.articles.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'section' => 'articles'],
            ],
        ],

        'footer' => [
            'fields' => [
                'landing.cta.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'label' => 'landing_content.labels.heading', 'section' => 'cta'],
                'landing.cta.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'label' => 'landing_content.labels.paragraph', 'section' => 'cta'],
                'landing.footer.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'label' => 'landing_content.labels.paragraph', 'section' => 'footer'],
                'landing.footer.tagline' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'label' => 'landing_content.labels.tagline', 'section' => 'footer'],
                'seo.home.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_home'],
                'seo.home.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_home'],
                'seo.about.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_about'],
                'seo.about.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_about'],
                'seo.processes.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_processes'],
                'seo.processes.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_processes'],
                'seo.services.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_services'],
                'seo.services.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_services'],
                'seo.articles.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_articles'],
                'seo.articles.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_articles'],
                'seo.contact.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_contact'],
                'seo.contact.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_contact'],
            ],
        ],

    ],

];
