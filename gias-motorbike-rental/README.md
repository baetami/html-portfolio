# Gia's Motorbike Rental: draft WordPress theme

A one-page WordPress **block theme** for a scooter rental business in Palawan. Every call to action opens **WhatsApp** with a booking message already filled in.

![Desktop preview](screenshots/desktop.png)

## What's on the page
- **Sticky header** with the logo, menu (Scooters · How it works · FAQ · Contact) and a "WhatsApp us" button.
- **Hero**: "Explore Palawan on two wheels". Shows the 5.0 ★ Google rating (58 reviews) and has a *Book on WhatsApp* button.
- **Trust strip**: 5.0 rating · open 24/7 · book in a minute · local service.
- **Scooters**: cards for the Honda Click 125, Honda BeAT and "something else / long stays". Each card has its own WhatsApp button that names the bike in the message.
- **How it works**: three steps: message us, confirm, ride.
- **Reviews**: placeholder cards plus a link to all reviews on Google.
- **FAQ**: questions that open and close (license, delivery, helmets, fuel, night pickup).
- **Contact**: a large WhatsApp button, the Calls/SMS number, hours and a Google Maps link.
- **Floating WhatsApp button** in the corner of every page.

## Install
1. In WordPress go to **Appearance → Themes → Add New → Upload Theme**.
2. Upload `gias-motorbike.zip` and click **Activate**.
3. Visit the home page. The layout works without creating any pages.

Requires WordPress 6.6 or newer. Tested on WordPress 7.2.

## Change phone numbers / links
All numbers are set in one place, at the top of `gias-motorbike/functions.php`:

| Constant | Current value |
|---|---|
| `GIAS_WA_NUMBER` | `639385554049` (digits only, used for wa.me links) |
| `GIAS_WA_DISPLAY` | `+63 938 555 4049` |
| `GIAS_CALL_NUMBER` / `GIAS_CALL_DISPLAY` | `+63 998 296 4296` |
| `GIAS_MAPS_URL` | a Google Maps search link. Swap in the listing's own **Share** link |

## To finish before going live
Text in **[square brackets]** is placeholder text:
- [ ] **Prices**: replace `[₱000]` for each scooter. Edit them in `patterns/home.php` (the `$bikes` list).
- [ ] **Bike models**: check the Click 125 and BeAT are right, and add or remove models.
- [ ] **FAQ answers**: confirm the rental requirements (license, ID, deposit), delivery, helmets and fuel policy.
- [ ] **Reviews**: paste 2–3 real Google reviews, with the reviewers' permission, or remove the cards.
- [ ] **Photos**: replace the scooter illustrations in `assets/images/` with real photos of the bikes.
- [ ] **Google Maps link**: use the business listing's exact share URL.

You can also change the text in **Appearance → Editor**. The home page content opens there as normal editable blocks.
