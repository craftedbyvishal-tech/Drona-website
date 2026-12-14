"""
Site content that several templates share.

SAMPLE CONTENT: anything the wireframe marked [TBC] is filled here with
believable sample values so the site can be tested end to end. Every
sample is listed in SAMPLE-CONTENT.md at the repo root. Replace before launch.
"""

# ---------------------------------------------------------------------------
# Camps (DRONA Camps)
# ---------------------------------------------------------------------------
CAMPS = {
    "surf-camp-sri-lanka": {
        "name": "Surf camp, Sri Lanka",
        "title": "Surf &amp; Apnea Training",
        "sport": "Surf", "icon": "surf",
        "img": "/assets/img/coaches/appu/appu-surfing.jpg",
        "kicker": "DRONA Camp · Surf + apnea",
        "meta": "Sri Lanka · 12–21 Feb 2027 · 10 days · Beginner &amp; Beginner Advanced",
        "img_alt": "Appu, the camp's surf coach, carving a wave",
        "where": "Sri Lanka", "dates": "12–21 Feb 2027", "length": "10 days, 9 nights",
        "coach": "Coached by Appu", "group": "Group of 12",
        "from": "₹ 90,000",
        "rooms": [("shared", "Shared room", "₹ 90,000", 90000), ("ensuite", "Ensuite room", "₹ 1,05,000", 105000)],
        "requirement": "I can swim (basic swimming, needed for surf and apnea)",
        "lead_coach": "appu",
        "included": ["Head coach plus 2 assistant coaches, and a lifeguard every surf session",
                     "8 surf sessions of 3 hours, plus surf theory every day",
                     "4 apnea afternoons with a certificate",
                     "Video analysis and debrief every evening",
                     "9 nights in a private surf house with a pool",
                     "Brunch daily, snacks, and an open kitchen 7–9 PM",
                     "Colombo airport pickup and drop, plus every transfer",
                     "Welcome kit, opening dinner, a massage, awards and a closing dinner"],
    },
    "ski-camp-gudauri-georgia": {
        "name": "Ski camp, Gudauri",
        "title": "First turns to parallel.",
        "sport": "Ski", "icon": "ski",
        "img": "/assets/img/home/camp-ski.jpg",
        "kicker": "DRONA Camp · Ski · With Project Caucasus",
        "meta": "Gudauri, Georgia · Feb 2027 [TBC: dates] · 12 days · 1 coach to 4 skiers",
        "img_alt": "Coach leading two skiers down a groomed green run",
        "where": "Gudauri, Georgia", "dates": "8–19 Feb 2027", "length": "12 days, 11 nights",
        "coach": "BASI coaches from Project Caucasus", "group": "1 coach to 4 skiers",
        "from": "₹ 1,24,000",
        "rooms": [("standard-shared", "Standard · SKIO Hotel · shared room", "₹ 1,24,000", 124000),
                  ("standard-solo", "Standard · SKIO Hotel · solo room", "₹ 1,48,000", 148000),
                  ("premium-shared", "Premium · Marco Polo Hotel · shared room", "₹ 1,59,000", 159000),
                  ("premium-solo", "Premium · Marco Polo Hotel · solo room", "₹ 1,89,000", 189000)],
        "requirement": "I can handle two sessions a day on my legs",
        "lead_coach": "levan",
        "included": ["A BASI Level 2 coach for all 8 training days, 1 coach to 4 skiers",
                     "Video analysis every day",
                     "10-day lift pass and 10-day ski hire",
                     "Private return transfer, Tbilisi to Gudauri",
                     "11 nights with breakfast",
                     "Farewell dinner",
                     "Spa access every day (Premium only)"],
    },
}

# ---------------------------------------------------------------------------
# Coaches
# Profile template (round 5, 9 Dec 2026): hero, big numbers + qualifications
# line, story with three photos, Train with [coach], Meet the other coaches.
# "photo"/"photos" are image paths once the real photos land; until then the
# slot shows its caption, which doubles as the shot list. Never a stock photo.
# Only facts Devanshi has confirmed go here; anything else is [TBC].
# ---------------------------------------------------------------------------
COACHES = [
    {
        "slug": "appu", "country": "India", "name": "Appu", "first": "Appu", "sport": "Surf", "role": "Surf coach",
        "photo": "/assets/img/coaches/appu/appu-portrait.jpg", "photo_cap": "Appu walking out of the surf with his board",
        "line": "Fisherman's son who learnt to read the ocean before he learnt to write. 14-time national champion himself. He trains India's top surfers.",
        "badge": "Founder, Appu Surf Academy",
        "hero": "A fisherman's son who learnt to read waves before he could read words.",
        "seo_title": "Appu, 14-Time National Surf Champion and Coach | DRONA",
        "desc": "Appu is a 14-time national surf champion and ISA certified coach and judge who has coached India's top female surfers. Read his story.",
        "stats": [("14x", "National surf champion"), ("ISA", "Level 1 & 2 coach and judge"), ("#3 #8", "India's top female surfers coached"), ("20", "Years of surfing"), ("∞", "Waves caught")],
        "quals": "ISA Certified Level 1 & 2 Coach · ISA Judge · 14-time national surf champion",
        "story_h": "A life spent in the water.",
        "story": ["Growing up in a fisherman's family, the ocean was always part of Appu's life. But it took one German surfer to introduce him to a whole new way of experiencing it and quite literally change his life.",
                  "What began as curiosity soon became a lifelong pursuit. He travelled wherever the waves took him, spending long stretches on beaches, pitching tents and following the surf across the world.",
                  "That journey made him a 14-time National Surf Champion and an ISA Certified Level 1 &amp; 2 Coach and Judge.",
                  "But his impact goes beyond his own achievements. Under his guidance, India's #3 and #8 ranked female surfers found their game, along with several male surfers who went on to compete internationally.",
                  "Today, he brings that same curiosity, experience, and deep understanding of the ocean to every surfer he coaches."],
        "photos": [("/assets/img/coaches/appu/appu-surfing.jpg", "Appu carving the lip of a wave"), ("/assets/img/coaches/appu/appu-board.jpg", "Appu walking out of the sea with his board"), ("/assets/img/coaches/appu/appu-laugh.jpg", "Appu laughing on the beach after a session")],
        # photos: Venkat Balaji (The Shutterbook), Appu Surf Academy 2022. Backup frame: appu-shaka.jpg,
        "camps": ["surf-camp-sri-lanka"],
        "learn": "",  # [TBC: client] what participants can learn or work towards with Appu
    },
    {
        "slug": "levan", "country": "Georgia", "name": "Levan Eristavi", "first": "Levan", "sport": "Ski", "role": "Ski coach",
        "photo": "/assets/img/coaches/levan/levan-portrait.jpg", "photo_cap": "Levan Eristavi in his ski jacket and goggles, smiling",
        "line": "On skis since the age of three. BASI Level 4, the highest there is. Coached the Tbilisi Ski Team to the Georgian Championship.",
        "badge": "BASI Level 4 ski coach",
        "hero": "On skis since the age of three. BASI Level 4, the highest there is.",
        "seo_title": "Levan Eristavi, BASI Level 4 Ski Coach | DRONA",
        "desc": "Levan Eristavi is a BASI Level 4 ski coach who coached the Tbilisi Ski Team to the Georgian Championship. Read his story.",
        "stats": [("BASI 4", "The highest BASI level there is"), ("3", "Age he started skiing"), ("1st", "Georgian Championship, as Tbilisi Ski Team coach")],
        "quals": "BASI Level 4 · Coach, Tbilisi Ski Team",
        "story_h": "[TBC: story heading]",
        "story": ["[TBC: Levan's story, from Devanshi.]"],
        "photos": [("/assets/img/coaches/levan/levan-skiing.jpg", "Levan carving through fresh snow"), (None, "Levan coaching a skier"), (None, "Video review on the mountain")],
        # photos: from Levan's coach profile PDF. More to come; the two empty slots show their shot list until then,
        "camps": [],  # placeholder until the client confirms (Gudauri ski camp is coming soon)
        "learn": "",  # [TBC: client] what participants can learn or work towards with Levan
    },
    {
        "slug": "varghese", "country": "India", "name": "Varghese", "first": "Varghese", "sport": "Freediving", "role": "Freediving coach",
        "photo": None, "photo_cap": "Portrait: Varghese in the water",
        "line": "Freediving and spearfishing coach from our very own Covelong. Holds his breath for 3 minutes 35 seconds.",
        "badge": "Freediving and spearfishing coach, Covelong",
        "hero": "Freediving and spearfishing coach from our very own Covelong.",
        "seo_title": "Varghese, Freediving Coach | DRONA",
        "desc": "Varghese is a freediving and spearfishing coach from Covelong, with a static breath hold of 3 minutes 35 seconds.",
        "stats": [("3:35", "Static breath hold, minutes"), ("4", "Apnea afternoons on the Sri Lanka camp")],
        "quals": "Freediving and spearfishing coach · [TBC: certifications]",
        "story_h": "[TBC: story heading]",
        "story": ["[TBC: Varghese's story, from Devanshi.]"],
        "photos": [(None, "Varghese coaching a breath-hold in the pool"), (None, "Varghese freediving"), (None, "Varghese spearfishing off Covelong")],
        "camps": [],  # placeholder until the client confirms
        "learn": "",  # [TBC: client] what participants can learn or work towards with Varghese
    },
]
# Snowboard and equestrian coaches go here once Devanshi sends name, photo and line.

# Unpublished for now (9 Dec 2026): Toma, Mariam and Luka are off the site and
# their profiles aren't built. Their earlier copy is in git history (commit 3d6c732).
COACH = {c["slug"]: c for c in COACHES}

# ---------------------------------------------------------------------------
# Coach-run camps (SAMPLE camps for testing)
# ---------------------------------------------------------------------------
CRC = [
    {
        "slug": "point-break-week", "name": "Point Break Week", "coach": "appu", "by": "Appu · Appu Surf Academy",
        "sport": "Surf", "icon": "surf", "level": "Know the basics", "level_key": "basics",
        "where": "Mulki, Karnataka", "dates": "8–14 Mar 2027", "month": "2027-03", "length": "7 days", "group": "Group of 8",
        "price": "₹ 38,500", "img": "/assets/img/home/sport-surf.jpg",
        "why": "Appu is on the DRONA roster, and we've trained with him ourselves. He explains the ocean better than anyone we know, and this week is where he takes improvers out of the whitewater for good.",
        "overview": "A week for surfers who can already catch whitewater waves and want to start surfing green waves on their own. Small group, long sessions, and Appu in the water with you.",
        "skills": ["Paddling out and duck-diving through the impact zone", "Positioning and timing on green waves", "Angling your take-off down the line"],
        "days": [("Day 1", "Arrive and assess", "Check-in, a two-hour assessment session, then video so Appu knows exactly where you're starting."),
                 ("Day 2", "Getting out the back", "Paddling technique, duck-diving and reading the channel."),
                 ("Days 3–6", "Green waves", "Two sessions a day at the point break, with video review every evening."),
                 ("Day 7", "Last session and home", "A final dawn session, breakfast and check-out by noon.")],
        "inc": ["7 nights in a shared surf hostel", "12 coached surf sessions", "Boards and leashes", "Daily video review", "Breakfast and lunch"],
        "exc": ["Travel to Mangaluru", "Dinners"],
    },
    {
        "slug": "kazbegi-freeride-days", "name": "Kazbegi Freeride Days", "coach": "toma", "by": "Toma Imedashvili",
        "sport": "Ski", "icon": "ski", "level": "Getting serious", "level_key": "serious",
        "where": "Gudauri, Georgia", "dates": "1–6 Mar 2027", "month": "2027-03", "length": "6 days", "group": "Group of 6",
        "price": "₹ 92,000", "img": "/assets/img/home/sport-ski.jpg",
        "why": "Toma is on the DRONA roster and coaches on our Gudauri camp. Freeride is his world, and this is how he introduces confident piste skiers to it, safely.",
        "overview": "For strong intermediate skiers who are comfortable on red runs and ready for their first steps off the groomers, with avalanche awareness built into every day.",
        "skills": ["Skiing powder and variable snow", "Avalanche awareness and transceiver basics", "Choosing safe lines"],
        "days": [("Day 1", "Arrive and safety day", "Transfer from Tbilisi, kit check and an avalanche-safety afternoon."),
                 ("Day 2", "Off-piste fundamentals", "Technique for soft snow just off the groomers."),
                 ("Days 3–5", "Lines and terrain", "Freeride days across Gudauri and Kobi, conditions allowing."),
                 ("Day 6", "Home", "Transfer to Tbilisi.")],
        "inc": ["5 nights with breakfast", "4 coached freeride days", "Avalanche safety kit hire", "Lift pass", "Transfers from Tbilisi"],
        "exc": ["Flights", "Ski hire", "Lunch and dinner"],
    },
]
CRC_BY = {c["slug"]: c for c in CRC}

# ---------------------------------------------------------------------------
# Journal (SAMPLE authors, dates and all posts except the wireframe's one)
# ---------------------------------------------------------------------------
POSTS = [
    {"slug": "gulmarg-or-gudauri-where-to-learn-to-ski", "cat": "Ski", "title": "Gulmarg or Gudauri: where should you learn to ski?",
     "dek": "Two mountains, one honest comparison. Snow, slopes, coaching and getting there from India.",
     "img": "/assets/img/home/journal-gulmarg.jpg", "img_alt": "Gondola cabins above a snowy ski area", "author": "DRONA", "date": "28 Nov 2026", "mins": 6, "featured": True,
     "link": ("/camps/ski-camp-gudauri-georgia/", "See the Gudauri ski camp", "Ski · Gudauri, Georgia · 12 days · BASI coaches")},
    {"slug": "why-a-one-hour-lesson-wont-teach-you-to-surf", "cat": "Surf", "title": "Why a one-hour lesson won't teach you to surf",
     "dek": "You've been pushed onto a wave. You stood up. There's a photo. So why can't you surf?",
     "img": "/assets/img/home/journal-surf.jpg", "img_alt": "A coach beside a student in the whitewater", "author": "Appu", "date": "2 Dec 2026", "mins": 5,
     "link": ("/camps/surf-camp-sri-lanka/", "See the Sri Lanka camp", "Surf + apnea training, Sri Lanka · 10 days · Coached by Appu")},
    {"slug": "your-first-week-of-surfing", "cat": "Surf", "title": "What your first week of surfing actually looks like",
     "dek": "Day by day, from sore shoulders to your first green wave. No filters.",
     "img": "/assets/img/home/sport-surf.jpg", "img_alt": "Surfer's feet on the board as the wave breaks", "author": "Appu", "date": "18 Nov 2026", "mins": 5,
     "link": ("/camps/surf-camp-sri-lanka/", "See the Sri Lanka camp", "Surf + apnea training, Sri Lanka · 10 days · Coached by Appu")},
    {"slug": "what-basi-certification-means", "cat": "Ski", "title": "What BASI certification means, and why your coach should have it",
     "dek": "Four levels, hundreds of hours, and one teaching system. Here's what the letters after a ski coach's name tell you.",
     "img": "/assets/img/home/sport-ski.jpg", "img_alt": "Skier in the air over a snowy slope", "author": "Levan Eristavi", "date": "10 Nov 2026", "mins": 5,
     "link": ("/camps/ski-camp-gudauri-georgia/", "See the Gudauri ski camp", "Ski · Gudauri, Georgia · 12 days · BASI coaches")},
    {"slug": "apnea-training-for-beginners", "cat": "Breath and apnea", "title": "Apnea training for beginners: your first four days",
     "dek": "Calm under water, calmer on a wave. What happens in the pool, and why surfers bother.",
     "img": "/assets/img/diver.jpg", "img_alt": "Freediver under water", "author": "DRONA", "date": "3 Nov 2026", "mins": 5,
     "link": ("/camps/surf-camp-sri-lanka/", "See the Sri Lanka camp", "Four apnea afternoons, built into ten days of surf")},
    {"slug": "strength-work-first-ski-season", "cat": "Training", "title": "Strength work for your first season on skis",
     "dek": "Six weeks, three sessions a week, no fancy gym. Your quads will thank you on day two.",
     "img": "/assets/img/home/journal-strength.jpg", "img_alt": "Athlete doing a kettlebell get-up in a gym", "author": "Mariam Tatrishvili", "date": "27 Oct 2026", "mins": 6,
     "link": ("/camps/ski-camp-gudauri-georgia/", "See the Gudauri ski camp", "Put the plan to work: 8 training days in Gudauri")},
    {"slug": "first-ski-camp-kit-list", "cat": "Ski", "title": "The only kit list you need for your first ski camp",
     "dek": "What to buy, what to borrow, and what to leave at home.",
     "img": "/assets/img/home/camp-ski.jpg", "img_alt": "Coach leading two skiers down a groomed run", "author": "Toma Imedashvili", "date": "20 Oct 2026", "mins": 4,
     "link": ("/camps/ski-camp-gudauri-georgia/", "See the Gudauri ski camp", "Skis, boots, poles and lift pass are included")},
]
POST = {p["slug"]: p for p in POSTS}
