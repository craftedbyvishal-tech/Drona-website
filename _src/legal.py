"""Legal pages. DRAFT FOR DEVELOPMENT ONLY: the privacy intro and contents come
from the wireframe; all section text is SAMPLE drafting so the template can be
tested. A lawyer's wording replaces every word before launch."""

CO = "Drona Sports Coaching Pvt. Ltd."
EMAIL = "privacy@drona.example"

LEGAL = {
"privacy": {
 "short": "Privacy", "title": "Privacy policy",
 "intro": "The short version: we collect what we need to run your camp and keep you safe, we don't sell it, and you can ask us to delete it.",
 "sections": [
  ("Who we are", f"<p>DRONA is run by {CO}, registered at 2nd Floor, 14 Hauz Khas Village, New Delhi 110016, India (\"DRONA\", \"we\", \"us\"). For anything about your data, email <a href=\"mailto:{EMAIL}\">{EMAIL}</a>.</p>"),
  ("What we collect", "<ul><li><b>When you enquire:</b> name, phone or WhatsApp number, email, the sport and camp you're interested in, and anything you tell us.</li><li><b>When you book:</b> full name, date of birth, nationality, passport details where a camp needs them for travel or hotels, emergency contact, dietary needs, and payment confirmation. We never see or store your full card details; our payment provider, Razorpay, handles them.</li><li><b>Health and fitness:</b> medical conditions, injuries, swimming ability and fitness level, only so coaches can keep you safe. You choose what to share; some camps can't take you without it.</li><li><b>At camp:</b> photos and video of you training, used for your video analysis.</li><li><b>On the website:</b> device, browser, pages visited and cookies (see section 8).</li></ul>"),
  ("Why we use it", "<ul><li>To answer your enquiry and book your place.</li><li>To plan your camp: coaching groups, rooms, transport, food.</li><li>To keep you safe on and off the water or snow.</li><li>To send you your video analysis and camp content.</li><li>To tell you about new camps, only if you've asked us to.</li></ul>"),
  ("Our legal basis", "<p>We process your data with your consent, to perform our contract with you, and to meet our legal obligations, in line with India's Digital Personal Data Protection Act, 2023. You can withdraw consent at any time.</p>"),
  ("Who we share it with", "<p>Only the people who need it to run your camp: your coaches, our camp partners (such as hotels and transfer companies), our payment provider and our email and messaging tools. We never sell your data.</p>"),
  ("Photos and video", "<p>Footage of you is used for your coaching first. We only use it on our website or social media with your permission, which you can withdraw at any time.</p>"),
  ("International transfers", "<p>For camps outside India (for example, Georgia), we share the details our partners there need to host you. Some of our tools store data outside India, with appropriate safeguards.</p>"),
  ("Cookies", "<p>Essential cookies keep the site working. Analytics and marketing cookies only run if you accept them in the cookie banner, and your choice is stored for six months.</p>"),
  ("How long we keep it", "<p>Booking records: 8 years, for tax and accounting. Health information: deleted 90 days after your camp ends. Enquiries that don't turn into bookings: 12 months.</p>"),
  ("Your rights", f"<p>You can ask to see, correct or delete your data, or withdraw consent, by emailing <a href=\"mailto:{EMAIL}\">{EMAIL}</a>. We reply within 30 days.</p>"),
  ("Keeping it safe", "<p>Access is limited to the people who need it, our tools use encryption, and we review who has access every season.</p>"),
  ("Children", "<p>Our camps are for adults (18+). We don't knowingly collect data from anyone under 18.</p>"),
  ("Grievance officer", f"<p>Our grievance officer is Devanshi, reachable at <a href=\"mailto:{EMAIL}\">{EMAIL}</a>. We acknowledge complaints within 48 hours.</p>"),
  ("Changes", "<p>If we change this policy, we'll update the date at the top, and email you if the change is significant.</p>"),
 ]},
"terms": {
 "short": "Terms", "title": "Terms and conditions",
 "intro": "The rules of the road for booking and joining a DRONA camp, in plain words.",
 "sections": [
  ("About these terms", f"<p>These terms apply when you book a DRONA Camp with {CO}. By booking, you agree to them.</p>"),
  ("Booking", "<p>Your place is confirmed once we receive payment and send you a confirmation by email and WhatsApp.</p>"),
  ("Prices and payment", "<p>Prices are per person, in Indian rupees, and include GST unless stated. Some camps take a deposit, with the balance due 45 days before the start date.</p>"),
  ("Eligibility", "<p>You must be 18 or over and meet the camp's stated requirements (for example, being able to swim for surf camps).</p>"),
  ("Health and fitness", "<p>You confirm you're fit and well enough to train, and you'll tell us about any condition that could affect your safety.</p>"),
  ("At camp", "<p>Follow your coach's safety instructions. Coaches can pause or stop your participation if they believe you're at risk.</p>"),
  ("Conditions and changes", "<p>Sessions can change with the weather, waves or snow. We'll always adapt the plan rather than cancel where we safely can.</p>"),
  ("Cancellations", "<p>See our <a href=\"/refunds/\">refunds and cancellations policy</a>.</p>"),
  ("Travel and insurance", "<p>You're responsible for getting to the meeting point, for visas, and for travel insurance that covers the sport you're doing.</p>"),
  ("Photos and video", "<p>We film sessions for your video analysis. See our <a href=\"/privacy/\">privacy policy</a> for how footage is used.</p>"),
  ("Liability", "<p>Adventure sports carry risk. You'll sign our <a href=\"/waiver/\">liability waiver</a> before your camp.</p>"),
  ("Coach-run camps", "<p>Coach-run camps are booked with, and run by, the coach. DRONA lists them but isn't the organiser.</p>"),
  ("Governing law", "<p>These terms are governed by the laws of India, with courts in New Delhi having jurisdiction.</p>"),
 ]},
"refunds": {
 "short": "Refunds", "title": "Refunds and cancellations",
 "intro": "Plans change. Here's exactly what happens if yours do.",
 "sections": [
  ("If you cancel", """<p>Tell us by email or WhatsApp. The refund depends on how close to the start date you cancel:</p>
<table class="legal-table"><thead><tr><th scope="col">When you cancel</th><th scope="col">Refund</th></tr></thead><tbody>
<tr><td>60 days or more before the camp</td><td>90% of what you've paid</td></tr>
<tr><td>30 to 59 days before</td><td>50%</td></tr>
<tr><td>15 to 29 days before</td><td>25%</td></tr>
<tr><td>Less than 15 days before</td><td>No refund</td></tr></tbody></table>"""),
  ("Moving to another date", "<p>You can move to another DRONA Camp or date once, free of charge, up to 30 days before your camp, if there's space.</p>"),
  ("Send a friend", "<p>Can't make it? Someone else can take your place for free if they meet the camp's requirements. Just tell us their details.</p>"),
  ("If we cancel", "<p>If we have to cancel a camp, you get a full refund or a free move to another date, whichever you prefer.</p>"),
  ("Weather and conditions", "<p>Flat days, storms or poor snow aren't grounds for a refund; your coach adapts the plan instead. If the whole camp becomes unsafe, see \"If we cancel\".</p>"),
  ("How refunds are paid", "<p>Refunds go back to the original payment method within 10 working days.</p>"),
 ]},
"waiver": {
 "short": "Waiver", "title": "Liability waiver",
 "intro": "Surfing, skiing and freediving are brilliant, and they carry real risk. This is where we say so clearly. You'll e-sign this after booking.",
 "sections": [
  ("The risks", "<p>Adventure sports involve risks including, but not limited to, drowning, collisions, falls, injuries from equipment, cold, altitude and changing weather. Coaching reduces these risks; it can't remove them.</p>"),
  ("Your health", "<p>You confirm you have no medical condition that makes the activity unsafe for you, or that you've told us about it and taken medical advice.</p>"),
  ("Following instructions", "<p>You agree to follow your coaches' safety instructions at all times, and to tell them if you feel unwell or unsafe.</p>"),
  ("Assumption of risk", "<p>You take part voluntarily and accept the risks described above.</p>"),
  ("Release", f"<p>To the extent the law allows, you release {CO}, its coaches and partners from liability for injury or loss, except where caused by our negligence.</p>"),
  ("Signing", "<p>After booking, we'll send you a link to e-sign this waiver. You can't train until it's signed.</p>"),
 ]},
}
