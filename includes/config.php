<?php
/**
 * ============================================================================
 *  SITE CONFIGURATION
 * ============================================================================
 *
 *  ***  START HERE.  This is the file to edit when a link changes.  ***
 *
 *  Nothing here is secret, and nothing here needs to be secret — the site
 *  runs entirely off the club's PUBLIC Google Calendar, so there is no API
 *  key to leak. See README.md if you ever decide to add one.
 *
 *  Lists that grow and shrink live next door, one file each:
 *      data/people.csv       who exists
 *      data/roles.csv        what the jobs are
 *      data/assignments.csv  who is doing which job
 *      data/sponsors.php     who supports it
 *      data/gear.php         what the club lends
 * ============================================================================
 */

return array(

    /* ---------------------------------------------------------------- site */
    'site' => array(
        'name'        => 'Caltech Alpine Club',
        'short'       => 'Alpine Club',
        /* Used in ONE place: the browser tab and search result for the
           homepage, "Caltech Alpine Club — <tagline>". It was the slogan "Less
           lab. More mountains.", which came off the hero on 2026-08-31 and was
           not replaced. This is now the same sentence the homepage hero prints
           under the club's name, so the tab and the page agree. Do not put a
           slogan back here without putting one on the page; a title that
           promises something the page does not say is worse than a plain one.

           It makes a 95-character <title>, which search results will truncate.
           That is deliberate: the first 60 characters are still "Caltech
           Alpine Club — Outdoor adventures for Caltech, JPL", which is the part
           that has to survive. */
        'tagline'     => 'Outdoor adventures for Caltech, JPL, and the extended Caltech community.',
        /* The home page <title> after the name. Keep the whole title under 60
           characters, or Google truncates it. */
        'title_words' => 'Hiking, Climbing, and Skiing Trips',
        /* Search results and link previews only. Deliberately NOT the same as the
           hero line: this one has to carry the activity words somebody would
           actually type into a search box. */
        'description' => 'Hiking, backpacking, climbing, and skiing with the Caltech Alpine '
                       . 'Club: trips, shared gear, and people to go with, since 1987. '
                       . 'Anyone can join.',
        'url'         => 'https://alpine.caltech.edu',

        // THE LOGO, IN TWO FILES, ONE PER BACKGROUND. A sun behind a mountain
        // range and the club's name, which the mark did not carry until
        // 2026-08-31. Both are generated from art/logo.png by
        // tools/trace_logo.py, from the SAME trace with one token swapped, so
        // they cannot drift apart.
        //
        //   logo       dark type. For paper: print, a light page, anywhere
        //              this site does not currently put it.
        //   logo_dark  light type. The masthead and the footer, which are ink.
        //
        // BECAUSE THE NAME IS IN THE ARTWORK, nothing that shows one of these
        // may also print "Caltech Alpine Club" as text beside it.
        //
        // Leave logo_dark empty and the masthead falls back to setting the
        // name as text, which is what it did before the artwork had words.
        'logo'        => 'logo.svg',
        'logo_dark'   => 'logo-on-dark.svg',
        'logo_alt'    => 'Caltech Alpine Club',
    ),

    /* ------------------------------------------------------------ calendar */
    /*  To add an event to the website, add it to this Google Calendar.
        There is no second step, and there is no title convention: whatever you
        type is what the site prints, verbatim.

        THE CALENDAR MOVED ON 2026-09-16, from the old
        e13b4ff6...@group.calendar.google.com secondary calendar to the club
        account's own calendar, caltech.alpine@gmail.com. The account is the
        thing officers actually hand over, so the calendar now travels with it
        rather than being a share hanging off somebody's personal Google
        account. The id is the account address itself, which is why it carries
        no @group. suffix - the URL shapes are otherwise identical.

        Whichever id sits here, the calendar must be PUBLIC ("Make available to
        public" in Google's sharing settings). If it is not, the ICS feed 404s
        and the site shows an empty "Coming Up" with no other symptom.        */
    'calendar' => array(
        'calendar_id' => 'caltech.alpine@gmail.com',

        'ics_url'     => 'https://calendar.google.com/calendar/ical/'
                       . 'caltech.alpine%40gmail.com'
                       . '/public/basic.ics',

        'embed_url'   => 'https://calendar.google.com/calendar/embed?src='
                       . 'caltech.alpine%40gmail.com'
                       . '&ctz=America%2FLos_Angeles&mode=MONTH&showTitle=0&showPrint=0&showTabs=1&showCalendars=0',

        // "Subscribe" links members can add to their own calendar app.
        'subscribe_google' => 'https://calendar.google.com/calendar/render?cid='
                       . 'caltech.alpine%40gmail.com',
        'subscribe_ical'   => 'webcal://calendar.google.com/calendar/ical/'
                       . 'caltech.alpine%40gmail.com'
                       . '/public/basic.ics',

        'timezone'    => 'America/Los_Angeles',

        // How long a fetched copy is reused before we ask Google again.
        // 300 = 5 minutes, so an event added to the calendar is on the site
        // within five minutes - which is what an officer posting a trip the
        // night before expects (2026-08-19). Short is cheap here because the
        // club site is quiet: at this traffic almost every visit already falls
        // outside any TTL and pays the Google round trip anyway, so shortening
        // it buys freshness for almost nothing. Raise it if the host gets slow.
        'cache_ttl'   => 300,

        'cache_dir'   => dirname(__DIR__) . '/cache',

        // How many events each section shows.
        'home_limit'  => 4,
        'past_limit'  => 12,

        /* A repeating event (a standing weekly run, say) expands to dozens of
           occurrences. With this on, the site shows only the NEXT one, tagged
           "Weekly on Tuesdays", instead of burying everything else under
           eighty identical cards. Set false to list every occurrence. */
        'collapse_repeats' => true,

        /* --- testing -------------------------------------------------------
           preview.php renders any public Google Calendar using the real site's
           components, so you can test unusual events without putting them on
           the club calendar. Create a second, public calendar and paste its ID
           here. Instructions are at the top of preview.php.                  */
        'test_calendar_id' => '',

        /* Optional. Set this (ideally in includes/config.local.php, which is
           git-ignored) and preview.php returns 404 unless the URL carries
           ?key=<that value>. Leave empty and the page is simply unlisted:
           not linked, noindex, and disallowed in robots.txt.                 */
        'preview_key'      => '',

        // LEAVE EMPTY. Only set this if you have moved to the Google Calendar
        // API, and then set it from outside the repository — see README.md,
        // "If you ever add a Google API key". An empty value means the site
        // uses the public ICS feed, which needs no credentials at all.
        'api_key'     => '',
    ),

    /* --------------------------------------------------------------- links */
    /*  Check these once a year. A dead join link is the single most damaging
        thing that can quietly break on this site.                            */
    'links' => array(
        /* ---------------------------------------------------------------
           THREE DIFFERENT ADDRESSES. They are easy to mix up, and mixing
           them up is expensive, so they are named for what they DO:

             officers   a shared mailbox. Goes to the officers. Use this for
                        every "contact us" link on the site.
             list       the MAILING LIST. Anything sent here goes to all
                        ~200 members. Never wire a contact button to it.
                        Recorded here as a warning to whoever edits this file
                        next; it is deliberately not shown to visitors.
             secretary  membership questions, including join requests from
                        people with no Caltech or JPL affiliation.
           --------------------------------------------------------------- */
        /* officers is BLANK ON PURPOSE (2026-12-17). The shared mailbox
           alpine@caltech.edu stopped working, so until the club has a live
           one again a blank here means "the President's own address", taken
           from data/people.csv + data/assignments.csv by includes/bootstrap.php.
           An election then changes it with nobody editing this file. When a
           working shared mailbox exists, put it back here and that wins. */
        'officers'     => '',
        'list'         => 'alpineclub@caltech.edu',
        'secretary'    => 'alpine-secretary@caltech.edu',

        /* Where people subscribe to the list (not the list address itself). */
        'mailing_list' => 'https://lists.caltech.edu/listinfo/alpineclub',
        'mailing_list_note' => 'Needs a campus connection or the Caltech VPN.',

        // TODO: paste the Slack invite link. Until then the Join page tells
        // people to ask on the mailing list, which is honest and still works.
        'slack'        => '',


        /* General equipment: booked through the Caltech Y's own system. The
           booking site itself, not caltechy.org/rentals: that Wix page only
           describes the system and links here, and it was reported broken
           (2026-10-27). go.caltechy.org verified 200, "Rental Equipment". */
        'gear_rental'  => 'https://go.caltechy.org/',

        /* Specialist club gear (trad racks, ice tools, packrafts): the reservation
           form IS the booking route. The Google Form itself, not the page that
           links to it. Titled "Alpine club gear reservation"; asks for name,
           phone, affiliation, which gear and the dates. Verified 2026-08-14.

           There was an availability calendar here too. It was dropped on purpose
           (2026-08-14): it gave a second, weaker answer to "can I have this" and
           the form is the one that actually reserves anything. */
        'gear_form'     => 'https://forms.gle/fHShsL6i7F9rQMnx7',
        /* Caltech's giving form, pre-set to the Alpine Club's designated fund
           (dids=1069). Taken from the old site's /donate page, verified 200 on
           2026-08-14. Do not trim the query string: without it the form lands on
           a general Caltech fund and the money never reaches the club. */
        'donate'       => 'https://securelb.imodules.com/s/1709/devassoc/giving/'
                        . 'giving.aspx?sid=1709&gid=3&bledit=1&dids=1069&pgid=498&cid=1220',
        'caltech'      => 'https://www.caltech.edu',
        'accessibility'=> 'https://digitalaccessibility.caltech.edu/',
        'privacy'      => 'https://www.caltech.edu/privacy-notice',
    ),

    /* ----------------------------------------------------------- activity */
    /*  Usage counting. No cookies, no JavaScript, no third party, nothing that
        leaves this server. How it counts people without identifying them is
        explained at the top of includes/activity.php — read that before
        changing anything here.

        Reading the numbers: stats.php?key=<calendar.preview_key>. That page
        REQUIRES a key and 404s without one, so set calendar.preview_key in
        includes/config.local.php on the server.

        This does nothing on GitHub Pages. Pages serves files and runs no PHP,
        so there is no request for it to see.                                  */
    'activity' => array(
        'enabled'      => true,
        'dir'          => dirname(__DIR__) . '/logs',
        // Raw per-day files older than this are deleted. Long enough to see a
        // term start, short enough that nothing accumulates quietly.
        'retain_days'  => 60,
    ),

    /* ------------------------------------------------------------ the club */
    /*  Facts used on the homepage and About page. Update when they change —
        which is rarely, which is the point.                                  */
    'facts' => array(
        'founded'      => 1987,
        'founder'      => 'Fritz Nordby',

        /* Banff has run every year since 2001 except 2019/20, when campus
           closed three days before the event. Source: the old site's About and
           Film Festivals pages.

           A member count and a festival count used to live here too, printed as
           big numbers on About and Support. They were removed in August 2026:
           a number nobody recounts is a number that quietly goes wrong, and
           neither one was doing work the prose was not already doing. */
        'banff_since'  => 2001,

        'mission'      => 'To foster the Caltech outdoor community by encouraging '
                        . 'mentorship, responsibility, inclusivity, and radness.',
    ),
);
