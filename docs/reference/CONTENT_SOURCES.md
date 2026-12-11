# Content sources

All content was copied on 2026-12-11 from https://goaussietours.com/ (the owner confirms the right to reuse the text and images).
How: `scripts/source-import/extract.py` reads a download of the pages and writes `database/seeders/data/source/*`; `scripts/source-import/seed-images.php` downloads the design photos; `php artisan source:import` loads tours, landing pages, team and photos.
What each page became: [SOURCE_MAPPING.md](SOURCE_MAPPING.md). Old addresses 301 to the new ones (`routes/web.php`).

Also read: the WordPress REST API (`/wp-json/wp/v2/package`, `posts`, `types`, `taxonomies`), `robots.txt` and the Yoast sitemaps.

Hand-written from the page wording (not by the extractor): the home page, header, footer, shared sections and the files `landings/{self-drive,chauffeur-driven,coach-tours,about,why-us}.php`.

## Pages and posts

- https://goaussietours.com/the-ultimate-australian-road-trip-checklist-how-to-plan-your-first-self-drive-adventure/
- https://goaussietours.com/why-hiring-a-private-driver-is-the-ultimate-way-to-experience-australia-stress-free/
- https://goaussietours.com/the-solo-travelers-guide-to-exploring-australias-coastlines-on-a-guided-coach-tour/
- https://goaussietours.com/
- https://goaussietours.com/privacy-policies/
- https://goaussietours.com/faq/
- https://goaussietours.com/shiela-lo/
- https://goaussietours.com/why-us/
- https://goaussietours.com/testimonials/
- https://goaussietours.com/blog/
- https://goaussietours.com/privacy-policy/
- https://goaussietours.com/frequently-asked-questions/
- https://goaussietours.com/contact-us/
- https://goaussietours.com/terms-and-conditions/
- https://goaussietours.com/test/
- https://goaussietours.com/thank-you/
- https://goaussietours.com/about-us/
- https://goaussietours.com/meet-our-team/
- https://goaussietours.com/luxury-tours/
- https://goaussietours.com/escorted-tours/
- https://goaussietours.com/group-tours/
- https://goaussietours.com/honeymoon/
- https://goaussietours.com/private-tours/
- https://goaussietours.com/senior-tours/
- https://goaussietours.com/small-group-tours/
- https://goaussietours.com/women-tours/
- https://goaussietours.com/home/
- https://goaussietours.com/self-drive/
- https://goaussietours.com/chauffeur-driven/
- https://goaussietours.com/coach-tours/

## Packages

- https://goaussietours.com/packages/
- https://goaussietours.com/package/
- https://goaussietours.com/package/10-day-ultimate-south-island/
- https://goaussietours.com/package/12-day-north-south-island-highlights/
- https://goaussietours.com/package/classic-north-island-explorer-7-days-1/
- https://goaussietours.com/package/classic-north-island-explorer-2-7-days/
- https://goaussietours.com/package/red-centre-icons-self-drive-adventure/
- https://goaussietours.com/package/northern-territory-top-end-discovery/
- https://goaussietours.com/package/tropical-north-queensland-coastal-rainforest-journey/
- https://goaussietours.com/package/hobart-to-cradle-mountain-west-coast-discovery/
- https://goaussietours.com/package/from-the-pinnacles-to-broome-western-australias-great-wilderness-journey/
- https://goaussietours.com/package/tasmania-chauffeur-driven-journey/
- https://goaussietours.com/package/the-great-ocean-road-to-barossa-valley-chauffeur-driven-journey/
- https://goaussietours.com/package/the-coral-coast-wildflower-discovery/
- https://goaussietours.com/package/northern-territory-wilderness-explorer/
- https://goaussietours.com/package/red-centre-adventure-drive/
- https://goaussietours.com/package/south-australia-wine-trail/
- https://goaussietours.com/package/discover-tropical-north-queensland/
- https://goaussietours.com/package/sydney-to-melbourne-coastal-explorer-2/
- https://goaussietours.com/package/south-west-gourmet-getaway/
- https://goaussietours.com/package/perth-to-broome-coastal-adventure/
- https://goaussietours.com/package/cairns-to-gulf-savannah-outback-rail-wilderness-journey/
- https://goaussietours.com/package/south-australias-red-centre-wine-country-expedition/
- https://goaussietours.com/package/from-laneways-to-coral-reefs-harbour-views/
- https://goaussietours.com/package/kimberley-wilderness-escape/
- https://goaussietours.com/package/best-of-the-northern-territory-2/
- https://goaussietours.com/package/southern-australia-epicurean-adventure/
- https://goaussietours.com/package/discover-tasmania-flinders-island/
- https://goaussietours.com/package/northern-territory-to-western-australia-the-kimberley-route/
- https://goaussietours.com/package/new-zealand-kangaroo-island-coastal-discovery/
- https://goaussietours.com/package/new-zealand-australia-grand-discovery/
- https://goaussietours.com/package/new-zealand-north-island-victoria-coastal-explorer/
- https://goaussietours.com/package/southern-treasures-new-zealand-victoria/
- https://goaussietours.com/package/new-zealand-tasmania-wilderness-discovery/
- https://goaussietours.com/package/new-zealand-queensland-coastal-discovery/
- https://goaussietours.com/package/southern-splendour-new-zealand-australia-alpine-self-drive/
- https://goaussietours.com/package/southern-splendour-new-zealand-victoria-self-drive-adventure/
- https://goaussietours.com/package/new-zealand-australia-scenic-contrasts-self-drive/
- https://goaussietours.com/package/luxury-wine-regions-of-south-australia/
- https://goaussietours.com/package/tasmania-grand-wilderness-coastal-escape/
- https://goaussietours.com/package/sydney-to-melbourne-self-drive-escape/
- https://goaussietours.com/package/coasts-caves-kangaroos-of-southern-australia/
- https://goaussietours.com/package/essential-top-end/
- https://goaussietours.com/package/australian-outback-explorer-2/
- https://goaussietours.com/package/best-of-the-northern-territory/
- https://goaussietours.com/package/the-ultimate-tasmania-experience/
- https://goaussietours.com/package/tasmania-self-drive-journey/
- https://goaussietours.com/package/14-day-tasmania-scenic-drive-coastline-wild-national-parks/
- https://goaussietours.com/package/the-great-ocean-road-to-barossa-valley-journey/
- https://goaussietours.com/package/an-8-day-self-drive-itinerary-through-western-australias-coral-coast/
- https://goaussietours.com/package/south-west-wine-trails-wilderness-escape/
- https://goaussietours.com/package/tasmanias-wild-coast-heritage-journey/
- https://goaussietours.com/package/essential-australia-cities-outback-and-reef/

## Team

- https://goaussietours.com/team/micheal/
- https://goaussietours.com/team/shaun-liszek/
- https://goaussietours.com/team/roman-shepley/
- https://goaussietours.com/team/maria-oconnor/
- https://goaussietours.com/team/brian-reidy/
- https://goaussietours.com/team/mike-connolly/
- https://goaussietours.com/team/adam-smith/
- https://goaussietours.com/team/shiela-lo/

## Blog categories (redirected only)

- https://goaussietours.com/category/chauffeur-driven/
- https://goaussietours.com/category/coach-tours/
- https://goaussietours.com/category/self-drive/
