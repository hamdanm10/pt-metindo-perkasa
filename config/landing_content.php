<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Landing Texts the Admin Can Change
|--------------------------------------------------------------------------
|
| One entry per admin page, and in it the fields of that page in the order the form shows them. Nothing outside this
| list is saved. A field has:
|
|   type         text, textarea, email, url, or image (a photo the admin uploads; the site's own file is used until then)
|   translatable true for one value per landing language, false for one value in all of them
|   max          the longest text, in characters
|   default      the config key read when the admin has set nothing (the text the site had before this list existed)
|   lang         true when the default is the text of the same key in lang/<locale>
|   label        the translation key of the field label (default: landing_content.fields.<key with dots as underscores>)
|   section      the heading the form groups the field under (landing_content.sections.<section>)
|   item         true for one of several repeated items; the label then names the item
|
| For a field with a default in lang/, a language the admin leaves empty shows the default of that language. For the others it
| shows the English value, and then the default. See docs/landing/content/overview.md.
|
*/

return [

    'pages' => [

        'company' => [
            'fields' => [
                'contact.email' => ['type' => 'email', 'translatable' => false, 'max' => 150, 'default' => 'landing.contact.email'],
                'contact.address' => ['type' => 'textarea', 'translatable' => true, 'max' => 300, 'default' => 'landing.contact.address'],
                'contact.hours' => ['type' => 'text', 'translatable' => true, 'max' => 150, 'default' => 'landing.contact.hours'],
                'intro.video_id' => ['type' => 'text', 'translatable' => false, 'max' => 40, 'default' => 'landing.intro_video_id'],
            ],
        ],

        'home' => [
            'fields' => [
                'home.hero.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'label' => 'landing_content.labels.heading', 'section' => 'hero'],
                'home.hero.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 300, 'lang' => true, 'label' => 'landing_content.labels.paragraph', 'section' => 'hero'],
                'home.hero.bubble.0' => ['type' => 'text', 'translatable' => true, 'max' => 90, 'lang' => true, 'label' => 'landing_content.labels.bubble1', 'section' => 'hero'],
                'home.hero.bubble.1' => ['type' => 'text', 'translatable' => true, 'max' => 90, 'lang' => true, 'label' => 'landing_content.labels.bubble2', 'section' => 'hero'],
                'home.hero.bubble.2' => ['type' => 'text', 'translatable' => true, 'max' => 90, 'lang' => true, 'label' => 'landing_content.labels.bubble3', 'section' => 'hero'],
                'home.ecommerce.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'label' => 'landing_content.labels.heading', 'section' => 'ecommerce'],
                'home.ecommerce.hint' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'label' => 'landing_content.labels.paragraph', 'section' => 'ecommerce'],
                'home.video.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'label' => 'landing_content.labels.heading', 'section' => 'video'],
                'home.video.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'lang' => true, 'label' => 'landing_content.labels.paragraph', 'section' => 'video'],
                'home.catalog.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'lang' => true, 'label' => 'landing_content.labels.heading', 'section' => 'catalog'],
                'home.catalog.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'lang' => true, 'label' => 'landing_content.labels.paragraph', 'section' => 'catalog'],
                'home.services.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'label' => 'landing_content.labels.small_heading', 'section' => 'services'],
                'home.services.intro' => ['type' => 'text', 'translatable' => true, 'max' => 100, 'lang' => true, 'label' => 'landing_content.labels.heading', 'section' => 'services'],
                'home.clients.eyebrow' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'label' => 'landing_content.labels.small_heading', 'section' => 'clients'],
                'home.gallery.label' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'label' => 'landing_content.labels.small_heading', 'section' => 'gallery'],
                'home.gallery.slides.celebration.label' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'lang' => true, 'label' => 'landing_content.labels.photo_label_celebration', 'section' => 'gallery'],
                'home.gallery.slides.celebration.caption' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'lang' => true, 'label' => 'landing_content.labels.photo_caption_celebration', 'section' => 'gallery'],
                'home.gallery.slides.teamwork.label' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'lang' => true, 'label' => 'landing_content.labels.photo_label_teamwork', 'section' => 'gallery'],
                'home.gallery.slides.teamwork.caption' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'lang' => true, 'label' => 'landing_content.labels.photo_caption_teamwork', 'section' => 'gallery'],
                'home.gallery.slides.togetherness.label' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'lang' => true, 'label' => 'landing_content.labels.photo_label_togetherness', 'section' => 'gallery'],
                'home.gallery.slides.togetherness.caption' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'lang' => true, 'label' => 'landing_content.labels.photo_caption_togetherness', 'section' => 'gallery'],
                'home.articles.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'label' => 'landing_content.labels.heading', 'section' => 'articles'],
                'home.articles.intro' => ['type' => 'text', 'translatable' => true, 'max' => 200, 'lang' => true, 'label' => 'landing_content.labels.paragraph', 'section' => 'articles'],
                'home.about.label' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'lang' => true, 'label' => 'landing_content.labels.small_heading', 'section' => 'about'],
                'home.about.lines.0' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'lang' => true, 'label' => 'landing_content.labels.line1', 'section' => 'about'],
                'home.about.lines.1' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'lang' => true, 'label' => 'landing_content.labels.line2', 'section' => 'about'],
                'home.about.lines.2' => ['type' => 'text', 'translatable' => true, 'max' => 30, 'lang' => true, 'label' => 'landing_content.labels.line3', 'section' => 'about'],
                'home.about.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'lang' => true, 'label' => 'landing_content.labels.paragraph', 'section' => 'about'],
                'landing.cta.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'lang' => true, 'label' => 'landing_content.labels.heading', 'section' => 'cta'],
                'landing.cta.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'label' => 'landing_content.labels.paragraph', 'section' => 'cta'],
            ],
        ],

        'photos' => [
            'fields' => [
                'photo.gallery-celebration' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_celebration'],
                'photo.gallery-teamwork' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_teamwork'],
                'photo.gallery-togetherness' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_togetherness'],
                'photo.video-thumbnail' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_video'],
                'photo.about-company' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_about_company'],
                'photo.about-facilities' => ['type' => 'image', 'translatable' => false, 'max' => 0, 'label' => 'landing_content.labels.photo_about_facilities'],
            ],
        ],

        'pages' => [
            'fields' => [
                'pages.about.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'lang' => true, 'section' => 'about_top'],
                'pages.about.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 300, 'lang' => true, 'section' => 'about_top'],
                'pages.about.approach.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'lang' => true, 'section' => 'about_approach'],
                'pages.about.approach.first' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'lang' => true, 'section' => 'about_approach'],
                'pages.about.approach.second' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'lang' => true, 'section' => 'about_approach'],
                'pages.about.vision.title' => ['type' => 'text', 'translatable' => true, 'max' => 50, 'lang' => true, 'section' => 'about_vision'],
                'pages.about.vision.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'lang' => true, 'section' => 'about_vision'],
                'pages.about.mission.title' => ['type' => 'text', 'translatable' => true, 'max' => 50, 'lang' => true, 'section' => 'about_mission'],
                'pages.about.mission.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'lang' => true, 'section' => 'about_mission'],
                'pages.about.facilities.title' => ['type' => 'text', 'translatable' => true, 'max' => 50, 'lang' => true, 'section' => 'about_facilities'],
                'pages.about.facilities.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 400, 'lang' => true, 'section' => 'about_facilities'],
                'pages.about.principles.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'about_principles'],
                'pages.about.principles.items.document.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.document.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.repeat.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.repeat.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.verify.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'about_principles', 'item' => true],
                'pages.about.principles.items.verify.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'about_principles', 'item' => true],
                'pages.about.subsidiaries.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'about_subsidiaries'],
                'pages.about.subsidiaries.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 300, 'lang' => true, 'section' => 'about_subsidiaries'],
                'pages.processes.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'processes'],
                'pages.processes.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'lang' => true, 'section' => 'processes'],
                'pages.processes.organised.title' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'lang' => true, 'section' => 'processes_organised'],
                'pages.processes.organised.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'lang' => true, 'section' => 'processes_organised'],
                'pages.processes.organised.steps.category.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.category.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.process.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.process.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.diagram.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.diagram.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.materials.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'processes_organised', 'item' => true],
                'pages.processes.organised.steps.materials.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'processes_organised', 'item' => true],
                'pages.services.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'services'],
                'pages.services.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'lang' => true, 'section' => 'services'],
                'pages.services.how.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'services_how'],
                'pages.services.how.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'lang' => true, 'section' => 'services_how'],
                'pages.services.how.steps.enquiry.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.enquiry.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.spec_review.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.spec_review.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.process_supply.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.process_supply.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.delivery.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'services_how', 'item' => true],
                'pages.services.how.steps.delivery.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'services_how', 'item' => true],
                'pages.articles.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'articles'],
                'pages.articles.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'lang' => true, 'section' => 'articles'],
                'pages.contact.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'contact'],
                'pages.contact.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'lang' => true, 'section' => 'contact'],
                'pages.contact.choose' => ['type' => 'text', 'translatable' => true, 'max' => 80, 'lang' => true, 'section' => 'contact'],
                'pages.contact.choose_hint' => ['type' => 'textarea', 'translatable' => true, 'max' => 250, 'lang' => true, 'section' => 'contact'],
                'pages.contact.direct' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'contact'],
                'pages.contact.find' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'contact'],
                'pages.contact.empty' => ['type' => 'text', 'translatable' => true, 'max' => 150, 'lang' => true, 'section' => 'contact'],
                'pages.contact.steps.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'contact_steps'],
                'pages.contact.steps.choose.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.choose.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.write.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.write.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.reply.title' => ['type' => 'text', 'translatable' => true, 'max' => 40, 'lang' => true, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.steps.reply.text' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'section' => 'contact_steps', 'item' => true],
                'pages.contact.form.title' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'section' => 'contact_form'],
                'pages.contact.form.intro' => ['type' => 'textarea', 'translatable' => true, 'max' => 350, 'lang' => true, 'section' => 'contact_form'],
            ],
        ],

        'footer' => [
            'fields' => [
                'landing.footer.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 200, 'lang' => true, 'label' => 'landing_content.labels.paragraph'],
                'landing.footer.tagline' => ['type' => 'text', 'translatable' => true, 'max' => 60, 'lang' => true, 'label' => 'landing_content.labels.tagline'],
            ],
        ],

        'seo' => [
            'fields' => [
                'seo.home.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'lang' => true, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_home'],
                'seo.home.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'lang' => true, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_home'],
                'seo.about.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'lang' => true, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_about'],
                'seo.about.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'lang' => true, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_about'],
                'seo.processes.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'lang' => true, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_processes'],
                'seo.processes.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'lang' => true, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_processes'],
                'seo.services.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'lang' => true, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_services'],
                'seo.services.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'lang' => true, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_services'],
                'seo.articles.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'lang' => true, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_articles'],
                'seo.articles.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'lang' => true, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_articles'],
                'seo.contact.title' => ['type' => 'text', 'translatable' => true, 'max' => 70, 'lang' => true, 'label' => 'landing_content.labels.seo_title', 'section' => 'seo_contact'],
                'seo.contact.description' => ['type' => 'textarea', 'translatable' => true, 'max' => 160, 'lang' => true, 'label' => 'landing_content.labels.seo_description', 'section' => 'seo_contact'],
            ],
        ],
    ],

];
