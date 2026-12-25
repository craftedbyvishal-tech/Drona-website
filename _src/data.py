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
    "ski-camp-gudauri-georgia": {
        # Client's Gudauri Ski Camp developer copy (16 Dec 2026)
        "name": "Gudauri Ski Camp",
        "title": "Gudauri Ski Camp",
        "sport": "Ski", "icon": "ski",
        "img": "/assets/img/camps/ski/gudauri-red-jacket.jpg",
        "kicker": "DRONA Camp · Ski · Waitlist open",
        "meta": "Gudauri, Georgia · February 2027 · 12 days · Beginner &amp; Beginner Advanced",
        "img_alt": "A skier in a red jacket carving a turn below the Gudauri lifts",
        "where": "Gudauri, Georgia", "dates": "February 2027", "length": "12 days, 11 nights",
        "coach": "Levan Eristavi and coaching team", "group": "Up to 1 coach to 4 skiers",
        "from": "₹ 3,85,000",
        "rooms": [("standard-shared", "Standard · SKIO Hotel · shared coaching", "₹ 3,85,000", 385000),
                  ("standard-private", "Standard · SKIO Hotel · private coaching", "₹ 4,64,000", 464000),
                  ("premium-shared", "Premium · Marco Polo Hotel · shared coaching", "₹ 4,92,000", 492000),
                  ("premium-private", "Premium · Marco Polo Hotel · private coaching", "₹ 6,62,000", 662000)],
        "requirement": "No previous skiing experience needed",
        "lead_coach": "levan",
        "included": ["9 days of structured ski coaching", "Coach-to-participant ratio of up to 1:4 for shared coaching",
                     "Daily video analysis and feedback", "10-day ski lift pass", "10-day ski equipment rental: skis, boots and poles",
                     "11 nights of hotel accommodation", "Daily breakfast", "Private return transfers between Tbilisi and Gudauri",
                     "Farewell dinner", "Professional photography and videography across 2 days"],
    },
}

# ---------------------------------------------------------------------------
# Sports in the Home hero, in this order. "key" matches the "sport" of a camp or
# coach. A tile opens the sport's open camp; else its coach; else WhatsApp.
# ---------------------------------------------------------------------------
SPORTS = [
    {"key": "Ski", "name": "Skiing", "img": "/assets/img/sports/ski.jpg"},
    {"key": "Surf", "name": "Surfing", "img": "/assets/img/sports/surf.jpg"},
    {"key": "Freediving", "name": "Freediving", "img": "/assets/img/sports/freediving.jpg"},
    {"key": "Sailing", "name": "Sailing", "img": "/assets/img/sports/sailing.jpg"},
    {"key": "Kitesurf", "name": "Kitesurfing", "img": "/assets/img/sports/kitesurf.jpg"},
    {"key": "Snowboard", "name": "Snowboarding", "img": "/assets/img/sports/snowboard.jpg"},
    {"key": "Bouldering", "name": "Bouldering", "img": "/assets/img/sports/bouldering.jpg"},
    {"key": "Equestrian", "name": "Equestrian", "img": "/assets/img/sports/equestrian.jpg"},
]

# ---------------------------------------------------------------------------
# Coaches
# "quals" and "stats" show as one list of facts. Keep the same labels for every coach:
# Qualifications (from "quals"), Experience, Achievements, Has coached.
# Profile template (round 5, 9 Dec 2026): hero, big numbers + qualifications
# line, story with three photos, Train with [coach], Meet the other coaches.
# "photo"/"photos" are image paths once the real photos land; until then the
# slot shows its caption, which doubles as the shot list. Never a stock photo.
# Only facts Devanshi has confirmed go here; anything else is [TBC].
# ---------------------------------------------------------------------------
COACHES = [
    {
        "slug": "appu", "country": "India", "name": "Appu", "first": "Appu", "sport": "Surf", "role": "Surf coach",
        "photo": "/assets/img/coaches/appu/appu-portrait-bw.jpg", "photo_cap": "Appu walking out of the surf with his board",
        "line": "Fisherman's son who learnt to read the ocean before he learnt to write. 14-time national champion himself. He trains India's top surfers.",
        "badge": "Founder, Appu Surf Academy",
        "hero": "A fisherman's son who learnt to read waves before he could read words.",
        "seo_title": "Appu, 14-Time National Surf Champion and Coach | DRONA",
        "desc": "Appu is a 14-time national surf champion and ISA certified coach and judge who has coached India's top female surfers. Read his story.",
        "stats": [("20 years of surfing", "Experience"), ("14-time national surf champion", "Achievements"), ("India's #3 and #8 ranked female surfers", "Has coached")],
        "quals": ["ISA Certified Level 1 &amp; 2 Coach", "ISA Judge"],
        "story_h": "A life spent in the water.",
        "story": ["Growing up in a fisherman's family, the ocean was always part of Appu's life. But it took one German surfer to introduce him to a whole new way of experiencing it and quite literally change his life.",
                  "What began as curiosity soon became a lifelong pursuit. He travelled wherever the waves took him, spending long stretches on beaches, pitching tents and following the surf across the world.",
                  "That journey made him a 14-time National Surf Champion and an ISA Certified Level 1 &amp; 2 Coach and Judge.",
                  "But his impact goes beyond his own achievements. Under his guidance, India's #3 and #8 ranked female surfers found their game, along with several male surfers who went on to compete internationally.",
                  "Today, he brings that same curiosity, experience, and deep understanding of the ocean to every surfer he coaches."],
        "photos": [("/assets/img/coaches/appu/appu-surfing.jpg", "Appu carving the lip of a wave"), ("/assets/img/coaches/appu/appu-board.jpg", "Appu walking out of the sea with his board"), ("/assets/img/coaches/appu/appu-laugh.jpg", "Appu laughing on the beach after a session")],
        # photos: Venkat Balaji (The Shutterbook), Appu Surf Academy 2022. Backup frame: appu-shaka.jpg,
        "camps": [],  # surf camp moved to Sri Lanka, coming soon (Dec 2026)
        "learn": "",  # [TBC: client] what participants can learn or work towards with Appu
    },
    {
        "slug": "varghese", "country": "India", "name": "Varghese", "first": "Varghese", "sport": "Freediving", "role": "Freediving coach",
        "photo": "/assets/img/coaches/varghese/varghese-portrait.jpg", "photo_cap": "Varghese, freediving coach, on a boat at sea",
        "line": "Freediving and spearfishing coach from our very own Covelong. Holds his breath for 3 minutes 35 seconds.",
        "badge": "Freediving and spearfishing coach, Covelong",
        "hero": "Freediving and spearfishing coach from our very own Covelong.",
        "seo_title": "Varghese, Freediving Coach | DRONA",
        "desc": "Varghese is a freediving and spearfishing coach from Covelong, with a static breath hold of 3 minutes 35 seconds.",
        "stats": [("Static breath hold of 3 minutes 35 seconds", "Achievements"), ("Covelong, Tamil Nadu", "Home water")],
        "quals": [],  # [TBC: certifications]
        "story_h": "[TBC: story heading]",
        "story": ["[TBC: Varghese's story, from Devanshi.]"],
        "photos": [("/assets/img/coaches/varghese/varghese-coaching.jpg", "Varghese in the water beside a freediving buoy"), ("/assets/img/coaches/varghese/varghese-freediving.jpg", "Freedivers in long fins below the surface"), ("/assets/img/coaches/varghese/varghese-spearfishing.jpg", "A freediver spearfishing over a reef")],
        "camps": [],  # placeholder until the client confirms
        "learn": "",  # [TBC: client] what participants can learn or work towards with Varghese
    },
    {
        # Levan: client's Gudauri camp copy + his Project Caucasus profile PDF (Dec 2026)
        "slug": "levan", "country": "Georgia", "name": "Levan Eristavi", "first": "Levan", "sport": "Ski", "role": "Ski coach",
        "photo": "/assets/img/coaches/levan/levan-portrait.jpg", "photo_cap": "Levan Eristavi in his ski jacket and goggles, smiling",
        "line": "On skis since the age of three. BASI Level 4, the highest there is. Coached the Tbilisi Ski Team to the Georgian Championship.",
        "badge": "Co-founder, Project Caucasus",
        "hero": "On skis since the age of three. Over 10 years coaching across Japan, Switzerland and Georgia.",
        "seo_title": "Levan Eristavi, BASI Level 4 Ski Coach | DRONA",
        "desc": "Levan Eristavi is a BASI Level 4 ski coach who coached the Tbilisi Ski Team to the 2021–22 Georgian Championship. He leads the coaching team on DRONA's Gudauri Ski Camp.",
        "stats": [("10+ years in Japan, Switzerland and Georgia", "Experience"), ("Georgian Championship 2021–22, as Tbilisi Ski Team coach", "Achievements"), ("Tbilisi Ski Team, 2019 to 2022", "Has coached")],
        "quals": ["BASI Level 4 Teach &amp; Technical", "CSIA Level 2", "CSCF Level 1", "USSA Level 2", "UKSS Level 2"],
        "story_h": "Ten years of coaching, three countries.",
        "story": ["Levan started skiing at the age of three and has been coaching for over 10 years across Japan, Switzerland and Georgia.",
                  "From 2019 to 2022 he coached the Tbilisi Ski Team, which won the 2021–2022 Georgian Championship, and helped team members earn places on the national team.",
                  "He currently works as a part-time coach for Leah McKennell, British U12 champion. At Project Caucasus he manages the ski school and leads the pre-exam training programme for BASI courses."],
        "photos": [("/assets/img/coaches/levan/levan-skiing.jpg", "Levan carving through fresh snow")],
        "camps": ["ski-camp-gudauri-georgia"],
        "learn": "",
    },
    {
        "slug": "mariam", "country": "Georgia", "name": "Mariam Tatrishvili", "first": "Mariam", "sport": "Ski", "role": "Ski coach",
        "photo": "/assets/img/coaches/mariam/mariam-portrait.jpg", "photo_cap": "Mariam Tatrishvili on the snow",
        "line": "Full coaching seasons in South Korea and Japan. Runs pre-exam training for BASI Level 1 courses.",
        "badge": "Ski coach, Project Caucasus",
        "hero": "Full coaching seasons in South Korea and Japan, and three years teaching skiers of every level.",
        "seo_title": "Mariam Tatrishvili, BASI Level 2 Ski Coach | DRONA",
        "desc": "Mariam Tatrishvili is a BASI Level 2 ski coach who has coached full seasons in South Korea and Japan. She coaches on DRONA's Gudauri Ski Camp.",
        "stats": [("3 years at Project Caucasus, plus full seasons in South Korea and Japan", "Experience"), ("Skiers of all levels, and BASI Level 1 candidates", "Has coached")],
        "quals": ["BASI Level 2", "BASI Coaching Module", "Adaptive Level 1"],
        "story_label": "Her story",
        "story_h": "Seasons in Korea and Japan.",
        "story": ["Mariam has worked full seasons as a coach in South Korea and Japan.",
                  "She has been coaching at Project Caucasus for three years, where she teaches skiers of all levels and runs the pre-exam training for BASI Level 1 courses."],
        "photos": [("/assets/img/coaches/mariam/mariam-skiing.jpg", "Mariam carving a turn")],
        "camps": ["ski-camp-gudauri-georgia"],
        "learn": "",
    },
    {
        "slug": "toma", "country": "Georgia", "name": "Toma Imedashvili", "first": "Toma", "sport": "Ski", "role": "Ski coach",
        "photo": "/assets/img/coaches/toma/toma-portrait.jpg", "photo_cap": "Toma Imedashvili in his goggles",
        "line": "Raced for the Tbilisi Ski Team at the Georgian nationals. Now competes in Freeride World Tour qualifiers.",
        "badge": "Ski coach, Project Caucasus",
        "hero": "An alpine racer who took his skiing off-piste, and coaches skiers from beginner to advanced.",
        "seo_title": "Toma Imedashvili, BASI Level 2 Ski Coach | DRONA",
        "desc": "Toma Imedashvili is a BASI Level 2 ski coach and former Tbilisi Ski Team racer who competes in Freeride World Tour qualifiers. He coaches on DRONA's Gudauri Ski Camp.",
        "stats": [("5+ years of coaching", "Experience"), ("Competes in Freeride World Tour qualifiers", "Achievements"), ("Beginner to advanced skiers, and BASI candidates", "Has coached")],
        "quals": ["BASI Level 2", "UKSS Level 1"],
        "story_h": "From racing gates to freeride.",
        "story": ["Toma comes from an alpine racing background, competing for the Tbilisi Ski Team at the Georgian National Championships from 2018 to 2021.",
                  "Today he has taken his skiing off-piste and competes in Freeride World Tour qualifiers.",
                  "With over five years of coaching experience, Toma works with skiers of every level at Project Caucasus, from beginners to advanced, and runs the pre-exam training for BASI courses, preparing candidates for their assessments."],
        "photos": [("/assets/img/coaches/toma/toma-skiing.jpg", "Toma carving above Gudauri")],
        "camps": ["ski-camp-gudauri-georgia"],
        "learn": "",
    },
    {
        "slug": "luka", "country": "Georgia", "name": "Luka Dulati", "first": "Luka", "sport": "Ski", "role": "Ski coach",
        "photo": "/assets/img/coaches/luka/luka-portrait.jpg", "photo_cap": "Luka Dulati on the mountain",
        "line": "Former U16 Georgian national team racer. Coaches the Tbilisi Ski Team's U14 and U16 squads.",
        "badge": "Ski coach, Project Caucasus",
        "hero": "A Georgian Cup winner at U14 and U16 who now coaches the next generation of racers.",
        "seo_title": "Luka Dulati, BASI Level 1 Ski Coach | DRONA",
        "desc": "Luka Dulati is a BASI Level 1 ski coach, former U16 Georgian National Team racer and coach of the Tbilisi Ski Team's U14 and U16 squads. He coaches on DRONA's Gudauri Ski Camp.",
        "stats": [("5+ years of coaching", "Experience"), ("Georgian Cup winner at U14 and U16; U16 Georgian National Team", "Achievements"), ("Tbilisi Ski Team, U14 and U16", "Has coached")],
        "quals": ["BASI Level 1", "UKSS Level 1"],
        "story_h": "A racer who now coaches racers.",
        "story": ["Luka comes from an alpine racing background. He was a member of the U16 Georgian National Team and won the Georgian Cup at both U14 and U16 level.",
                  "Today he has taken his skiing off-piste and competes in Freeride World Tour qualifiers.",
                  "He has been coaching for over five years. Alongside his work at Project Caucasus, he currently coaches the Tbilisi Ski Team's U14 and U16 teams."],
        "photos": [("/assets/img/coaches/luka/luka-skiing.jpg", "Luka racing through the gates")],
        "camps": ["ski-camp-gudauri-georgia"],
        "learn": "",
    },
]
# Snowboard and equestrian coaches go here once Devanshi sends name, photo and line.

# Mariam, Toma and Luka added 16 Dec 2026 from their Project Caucasus profile PDFs.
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
     "img": "/assets/img/camps/ski/gudauri-gondola.jpg", "img_alt": "Gondola cabins climbing past snowy peaks in Gudauri", "author": "DRONA", "date": "28 Nov 2026", "mins": 6, "featured": True,
     "link": ("/camps/ski-camp-gudauri-georgia/", "See the Gudauri ski camp", "Ski · Gudauri, Georgia · 12 days · BASI coaches")},
    {"slug": "why-a-one-hour-lesson-wont-teach-you-to-surf", "cat": "Surf", "title": "Why a one-hour lesson won't teach you to surf",
     "dek": "You've been pushed onto a wave. You stood up. There's a photo. So why can't you surf?",
     "img": "/assets/img/home/journal-surf.jpg", "img_alt": "A coach beside a student in the whitewater", "author": "Appu", "date": "2 Dec 2026", "mins": 5,
     "link": ("/camps/", "See the DRONA Camps", "Surf &amp; freediving, Sri Lanka · Coming soon")},
    {"slug": "your-first-week-of-surfing", "cat": "Surf", "title": "What your first week of surfing actually looks like",
     "dek": "Day by day, from sore shoulders to your first green wave. No filters.",
     "img": "/assets/img/home/sport-surf.jpg", "img_alt": "Surfer's feet on the board as the wave breaks", "author": "Appu", "date": "18 Nov 2026", "mins": 5,
     "link": ("/camps/", "See the DRONA Camps", "Surf &amp; freediving, Sri Lanka · Coming soon")},
    {"slug": "what-basi-certification-means", "cat": "Ski", "title": "What BASI certification means, and why your coach should have it",
     "dek": "Four levels, hundreds of hours, and one teaching system. Here's what the letters after a ski coach's name tell you.",
     "img": "/assets/img/camps/ski/gudauri-powder.jpg", "img_alt": "A skier carving down a steep snowy slope", "author": "Levan Eristavi", "date": "10 Nov 2026", "mins": 5,
     "link": ("/camps/ski-camp-gudauri-georgia/", "See the Gudauri ski camp", "Ski · Gudauri, Georgia · 12 days · BASI coaches")},
    {"slug": "apnea-training-for-beginners", "cat": "Breath and apnea", "title": "Apnea training for beginners: your first four days",
     "dek": "Calm under water, calmer on a wave. What happens in the pool, and why surfers bother.",
     "img": "/assets/img/diver.jpg", "img_alt": "Freediver under water", "author": "DRONA", "date": "3 Nov 2026", "mins": 5,
     "link": ("/camps/", "See the DRONA Camps", "Freediving, Lakshadweep · Coming soon")},
    {"slug": "strength-work-first-ski-season", "cat": "Training", "title": "Strength work for your first season on skis",
     "dek": "Six weeks, three sessions a week, no fancy gym. Your quads will thank you on day two.",
     "img": "/assets/img/home/journal-strength.jpg", "img_alt": "Athlete doing a kettlebell get-up in a gym", "author": "Mariam Tatrishvili", "date": "27 Oct 2026", "mins": 6,
     "link": ("/camps/ski-camp-gudauri-georgia/", "See the Gudauri ski camp", "Put the plan to work: 8 training days in Gudauri")},
    {"slug": "first-ski-camp-kit-list", "cat": "Ski", "title": "The only kit list you need for your first ski camp",
     "dek": "What to buy, what to borrow, and what to leave at home.",
     "img": "/assets/img/camps/ski/gudauri-quiet-slope.jpg", "img_alt": "A skier crossing a quiet, snow-covered slope in Gudauri", "author": "Toma Imedashvili", "date": "20 Oct 2026", "mins": 4,
     "link": ("/camps/ski-camp-gudauri-georgia/", "See the Gudauri ski camp", "Skis, boots, poles and lift pass are included")},
]
POST = {p["slug"]: p for p in POSTS}
