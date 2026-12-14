<?php

/*
|--------------------------------------------------------------------------
| Go Aussie Tours: brand-level configuration
|--------------------------------------------------------------------------
| Anything an editor should change lives in the `settings` table (Admin >
| Site settings). The values below are the defaults used until it is set.
| Values written as [CONFIRM: ...] are placeholders listed in
| docs/reference/CONTENT_TO_CONFIRM.md. Never invent business facts here.
*/

return [

    // Bump when the consent wording or Terms/Privacy change materially.
    'terms_version' => '2026-12-draft-1',

    // Stored with every enquiry as evidence. {company} is replaced by the
    // legal company name. DO NOT edit the wording without legal sign-off.
    'consent_text' => 'I agree to the Terms and Conditions and Privacy Policy provided by {company}. '
        .'By providing my phone number, I consent to receive SMS messages from {company} regarding my enquiry, '
        .'booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. '
        .'Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.',

    // First-touch tracking cookie lifetime in days.
    'tracking_days' => 30,
    'tracking_keys' => ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'utm_device', 'utm_adcreative', 'utm_adposition'],

    // Enquiries allowed per IP per minute / per hour.
    'rate_limit_per_minute' => 3,
    'rate_limit_per_hour' => 10,

    'form_names' => [
        'hero_quiz' => 'Hero quiz',
        'header_modal' => 'Header modal',
        'package_quote' => 'Package quote',
        'package_question' => 'Ask a question',
        'contact' => 'Contact page',
    ],

    'statuses' => ['new' => 'New', 'contacted' => 'Contacted', 'quoted' => 'Quoted', 'won' => 'Won', 'lost' => 'Lost'],

    // Default site settings (override in admin).
    'defaults' => [
        'brand_name' => 'Go Aussie Tours',
        'company_name' => 'Go Aussie Tours',   // [CONFIRM: legal company name] (Admin > Site settings)
        'tagline' => 'Experience Australia, tailored to you',
        'phone' => '+19789512191',          // from goaussietours.com
        'phone_display' => '+1 978-951-2191',
        'email' => 'marketing@goaussietours.com',
        'address' => 'Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW',
        'facebook_url' => '',
        'instagram_url' => '',
        'youtube_url' => '',
        'notification_emails' => '',

        // Admin brute-force protection (Admin > Login security).
        'lockout_max_attempts' => '3',
        'lockout_minutes' => '30',
        'lockout_alert_emails' => '',
        'gtm_id' => '',
        'google_rating_enabled' => '1',   // the figures goaussietours.com shows (copied 2026-12-14, owner asked for all content): [CONFIRM] against the real Google profile
        'google_rating' => '4.9',
        'google_reviews_count' => '207',
        'google_reviews_url' => '',
        'recaptcha_site_key' => '',
        'recaptcha_secret_key' => '',
        'modal_discount_percent' => '',
        'footer_text' => 'Our insider knowledge of Australia ensures you get the best and most authentic experience possible. The Travel Butler service is personalized and tailored to each traveler and their chosen tour.',
        'default_meta_title' => 'Go Aussie Tours | Self Drive, Chauffeur and Coach Tours of Australia',
        'default_meta_description' => 'Craft your perfect Australian adventure: self drive, private chauffeur or guided coach tours, tailored to you. Request a free quote.',
        'default_og_image' => '',
        'logo' => '',
        'favicon' => '',
    ],
];
