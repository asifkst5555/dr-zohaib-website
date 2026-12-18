<?php

/*
|--------------------------------------------------------------------------
| Editable homepage content
|--------------------------------------------------------------------------
| Each group is a homepage section. Fields are editable in Admin → Homepage.
| Types: text, textarea, lines (one item per line; "Title | Text" where noted).
| "em" fields name the part of a heading shown in the copper italic style.
| Defaults are the copy approved section by section during the prototype review.
*/

return [
    'hero' => [
        'label' => 'Hero',
        'fields' => [
            'urdu' => ['Urdu title', 'text', 'درد کو اپنی زندگی محدود نہ کرنے دیں'],
            'eyebrow' => ['Eyebrow', 'text', 'Hip & Knee Replacement Surgeon · Shifa International Hospital, Faisalabad'],
            'h1_em' => ['Highlighted part of the H1 (H1 itself is edited in SEO → Primary H1)', 'text', 'limit your life.'],
            'sub' => ['Sub-heading', 'text', 'Take the first step toward pain-free movement.'],
            'moments' => ['Everyday moments paragraph', 'textarea', "When pain interrupts your sleep, limits your walking or keeps you away from sports, finding the cause comes first. Consult Dr. Zohaib about joint pain, arthritis, injuries or problems after previous surgery."],
            'cta_primary' => ['Primary button', 'text', 'Request an Appointment'],
            'cta_secondary' => ['Secondary button', 'text', 'Explore Treatment Options'],
            'note' => ['Small note under buttons', 'text', "Not sure what's causing your pain? You don't need a diagnosis to ask."],
        ],
    ],
    /*
    | "Does this sound like you?" slideshow. Copy uses the words patients in Pakistan use
    | for their own symptoms, so they recognize themselves before any diagnosis is named.
    */
    'identify' => [
        'label' => 'Does this sound like you? (slideshow heading)',
        'fields' => [
            'urdu' => ['Urdu line', 'text', ''],
            'eyebrow' => ['Eyebrow', 'text', ''],
            'title' => ['Heading', 'text', 'Does this sound like you?'],
            'title_em' => ['Highlighted part', 'text', 'like you?'],
            'footnote' => ['Line under the slides', 'text', "If you nodded along, it's worth a conversation. You don't need a diagnosis or a referral to call."],
        ],
    ],
    'identify1' => [
        'label' => 'Slide 1: stairs (knee)',
        'fields' => [
            'image' => ['Photo (all slide photos are 900 x 1000 px, 9:10)', 'image', '/images/identify/slide-1.webp'],
            'image_alt' => ['Photo description for screen readers', 'text', 'An older couple smiling as they walk a hillside trail with walking poles'],
            'urdu' => ['Urdu line', 'text', 'چلنا اور سیڑھیاں چڑھنا مشکل ہو گیا ہے؟'],
            'title' => ['Question', 'text', 'Have walking and stairs become the hardest part of your day?'],
            'points' => ['What patients say (one per line)', 'lines',
                "You hold the railing and take the stairs one step at a time\n".
                "Your knees ache, swell or crackle when you stand up\n".
                "You've been told the \"grease\" in your knees has run out\n".
                "You visit family less because walking has become a struggle"],
            'note' => ['Reassurance', 'textarea', 'These are common signs of knee arthritis. It is treatable, and surgery is rarely the first step.'],
            'link' => ['Link (category or category/procedure)', 'text', 'joint-replacement/knee-replacement'],
            'link_label' => ['Link text', 'text', 'Understanding knee pain'],
            'icon' => ['Icon', 'text', 'knee'],
        ],
    ],
    'identify2' => [
        'label' => 'Slide 2: praying on a chair',
        'fields' => [
            'image' => ['Photo (all slide photos are 900 x 1000 px, 9:10)', 'image', '/images/identify/slide-2.webp'],
            'image_alt' => ['Photo description for screen readers', 'text', 'An older man making dua while seated on a wooden chair, a prayer mat in front of him'],
            'urdu' => ['Urdu line', 'text', 'کیا اب نماز کرسی پر پڑھتے ہیں؟'],
            'title' => ['Question', 'text', 'Do you now pray on a chair?'],
            'points' => ['What patients say (one per line)', 'lines',
                "Sajda and getting up from the floor hurt your knees or hips\n".
                "You no longer sit on the floor with your family\n".
                "Wudu, the toilet or getting into a car takes real effort\n".
                "Painkillers help less than they used to"],
            'note' => ['Reassurance', 'textarea', 'Giving up the way you pray is a real loss, not a small one. Dr. Zohaib will talk honestly with you about what movement you can realistically get back.'],
            'link' => ['Link (category or category/procedure)', 'text', 'joint-replacement'],
            'link_label' => ['Link text', 'text', 'Joint pain and replacement'],
            'icon' => ['Icon', 'text', 'hip'],
        ],
    ],
    'identify3' => [
        'label' => 'Slide 3: staying active (hip)',
        'fields' => [
            'image' => ['Photo (all slide photos are 900 x 1000 px, 9:10)', 'image', '/images/identify/slide-3.webp'],
            'image_alt' => ['Photo description for screen readers', 'text', 'An older man lining up a putt on a golf course'],
            'urdu' => ['Urdu line', 'text', 'کولہے کا درد آپ کو چلنے پھرنے سے روک رہا ہے؟'],
            'title' => ['Question', 'text', 'Is hip pain keeping you from the things you enjoy?'],
            'points' => ['What patients say (one per line)', 'lines',
                "A deep ache in your groin or thigh, worse after walking\n".
                "Putting on socks and shoes has become difficult\n".
                "You've started to limp, or you stop to rest on your morning walk\n".
                "The pain wakes you when you turn over at night"],
            'note' => ['Reassurance', 'textarea', "Hip pain is often blamed on age or the back. A proper examination shows where it is really coming from, and what can help you stay active."],
            'link' => ['Link (category or category/procedure)', 'text', 'joint-replacement/hip-replacement'],
            'link_label' => ['Link text', 'text', 'Understanding hip pain'],
            'icon' => ['Icon', 'text', 'hip'],
        ],
    ],
    'identify4' => [
        'label' => 'Slide 4: sports injury',
        'fields' => [
            'image' => ['Photo (all slide photos are 900 x 1000 px, 9:10)', 'image', '/images/identify/slide-4.webp'],
            'image_alt' => ['Photo description for screen readers', 'text', 'A young cricketer holding his injured knee while a teammate checks on him'],
            'urdu' => ['Urdu line', 'text', 'چوٹ کے بعد گھٹنا ساتھ نہیں دیتا؟'],
            'title' => ['Question', 'text', "Has your knee felt unreliable since that injury?"],
            'points' => ['What patients say (one per line)', 'lines',
                "You felt a \"pop\" playing cricket or football, or in a fall\n".
                "The knee swells, locks or slips when you turn\n".
                "You don't trust it on stairs or uneven ground\n".
                "Months of rest and massage haven't fixed it"],
            'note' => ['Reassurance', 'textarea', "A knee that gives way usually has a cause that can be found. Getting it checked early protects the joint for the years ahead."],
            'link' => ['Link (category or category/procedure)', 'text', 'sports-injuries'],
            'link_label' => ['Link text', 'text', 'Sports injuries and keyhole surgery'],
            'icon' => ['Icon', 'text', 'sports'],
        ],
    ],
    'callback' => [
        'label' => 'Callback section',
        'fields' => [
            'eyebrow' => ['Eyebrow', 'text', ''],
            'title' => ['Heading', 'text', 'Start with a free call, not a commitment.'],
            'title_em' => ['Highlighted part', 'text', 'not a commitment.'],
            'text' => ['Introduction', 'textarea', 'Tell us in your own words what\'s troubling you. Dr. Zohaib\'s assistant will call you back, listen, and arrange a time for you to speak with him by phone or video. There\'s no pressure and no obligation.'],
            'points' => ['Reassurance points (one per line)', 'lines', "Your first call is free\nNo diagnosis or referral needed\nCalls are arranged by Dr. Zohaib's assistant"],
        ],
    ],
    'stats' => [
        'label' => 'Stats strip',
        'fields' => [
            'items' => ['Stats (one per line: Value | Label). Only add verified figures.', 'lines', ''],
        ],
    ],
    'meet' => [
        'label' => 'Meet Dr. Zohaib',
        'fields' => [
            'eyebrow' => ['Eyebrow', 'text', 'Dr. Zohaib Nadeem Sial'],
            'title' => ['Heading', 'text', 'Meet your doctor'],
            'title_em' => ['Highlighted part', 'text', 'your doctor'],
            'lead' => ['Introduction (who he is)', 'textarea', 'Dr. Zohaib Nadeem Sial is an FCPS-qualified orthopedic surgeon at Shifa International Hospital, Faisalabad. His main focus is joint replacement, including complex and revision surgery, alongside sports injuries and general orthopedic care. He was also the first surgeon to introduce robotic-assisted joint replacement in the Faisalabad region.'],
            'text' => ['Second paragraph (what he treats)', 'textarea', 'Patients and their families value his unhurried approach: he listens carefully, explains every option in plain language, and recommends surgery only when it is likely to help. Alongside his surgical work, he assesses and treats arthritis, injuries and other bone and joint conditions.'],
            'surgeries' => ['Joint replacements performed (e.g. "500+"). Leave blank to hide — only enter a figure Dr. Zohaib has confirmed.', 'text', ''],
            'proof' => ['Credentials under the video (one per line: Bold part | Detail)', 'lines',
                ''],
            'link1_label' => ['Link 1 text', 'text', 'Professional profile'],
            'link1_url' => ['Link 1 address (leave blank to use the LinkedIn address in Settings)', 'text', ''],
            'link2_label' => ['Link 2 text', 'text', 'Clinic profile'],
            'link2_url' => ['Link 2 address', 'text', 'https://rasheedmedicalcomplex.com/dr-zohaib-nadeem-sial/'],
            'link3_label' => ['Link 3 text (goes to the About page)', 'text', 'Read about his training and approach'],
        ],
    ],
    /*
    | Trust & authority band, directly under "Meet your doctor". Only verified facts:
    | the robotic first (confirmed 2026-11-26), FCPS, the fellowship, conference talks seen in his photos, Shifa.
    */
    'trust' => [
        'label' => 'Why patients trust Dr. Zohaib (authority band)',
        'fields' => [
            'title' => ['Heading', 'text', 'Why patients and families trust Dr. Zohaib'],
            'title_em' => ['Highlighted part', 'text', 'trust Dr. Zohaib'],
            'items' => ['Proof points (one per line: Headline | Detail | icon)', 'lines',
                "First in Faisalabad | to introduce robotic-assisted joint replacement in the region | robot\n".
                "FCPS | Fellow of the College of Physicians & Surgeons Pakistan, Orthopedic Surgery | award\n".
                "Fellowship-trained | in hip and knee replacement | knee\n".
                "Conference speaker | Pak Arthroplasty Conference 2023 and Pak Sportscon 2024 | mic\n".
                "Shifa International Hospital | where he consults and operates in Faisalabad | building"],
            'link_label' => ['Link text (goes to the About page)', 'text', 'See his training and conference work'],
        ],
    ],
    'finder' => [
        'label' => 'Where would you like to start?',
        'fields' => [
            'urdu' => ['Urdu line', 'text', 'آپ اپنی تکلیف ہمیں بتائیں'],
            'eyebrow' => ['Eyebrow', 'text', ''],
            'title' => ['Heading', 'text', 'Start with what hurts. We\'ll guide you from there.'],
            'title_em' => ['Highlighted part', 'text', 'We\'ll guide you from there.'],
            'cards' => ['Condition cards (one per line: Title | Urdu title | Short text | link: category-slug or category-slug/procedure-slug | icon)', 'lines',
                "Knee pain & arthritis | گھٹنوں کا درد | Pain on the stairs or when you stand up, swelling or crackling | joint-replacement/knee-replacement | knee\n".
                "Hip pain & stiffness | کولہے کا درد | Groin or thigh pain, a limp, trouble with socks and shoes | joint-replacement/hip-replacement | hip\n".
                "Problem with a previous replacement | جوڑ کی تبدیلی کے بعد تکلیف | Still in pain, or the joint feels loose, after an earlier operation | joint-replacement/revision-joint-replacement | revision\n".
                "Sports or ligament injury | کھیل کے دوران چوٹ | A knee that gives way, ACL or meniscus tears, shoulder injuries | sports-injuries | sports\n".
                "General orthopedic issues | ہڈیوں اور جوڑوں کے دیگر مسائل | Fractures, joint infections and children's hip problems | general-orthopedics | bone"],
        ],
    ],
    'decide' => [
        'label' => 'Do I really need surgery?',
        'fields' => [
            'urdu' => ['Urdu line', 'text', 'کیا مجھے واقعی آپریشن کی ضرورت ہے؟'],
            'eyebrow' => ['Eyebrow', 'text', 'Making the right decision'],
            'title' => ['Heading', 'text', 'Do I really need surgery?'],
            'title_em' => ['Highlighted part', 'text', 'need surgery?'],
            'lead' => ['Introduction', 'textarea', "It's the question almost every patient asks, and often the one they fear most. The honest answer is: it depends on what's causing your pain, how much it affects your life, and what you've already tried."],
            'sub' => ['Line under introduction', 'text', 'Here is how Dr. Zohaib helps you decide:'],
            'steps' => ['Steps (one per line: Title | Text)', 'lines',
                'Find the real cause | An examination, your X-rays and sometimes an MRI or blood tests. Knee pain on the stairs can come from the knee, the hip or even the back, so the right diagnosis always comes first.
Try the simplest treatment that works | Physiotherapy, weight management, medicines, bracing or injections. Many patients improve without an operation, and if you\'re one of them, that\'s exactly what you\'ll hear.
Choose surgery only when it\'s likely to help | When pain limits your daily life, other treatment hasn\'t worked and scans confirm the damage. You\'ll understand the benefits, the risks and the recovery before you decide.'],
            'photo' => ['Photo beside the intro (3:2, e.g. 1200 x 800 px)', 'image', '/images/dr/clinic-scrubs.webp'],
            'photo_alt' => ['Photo description for screen readers', 'text', 'Dr. Zohaib Nadeem Sial in scrubs at his clinic desk, smiling'],
            'second' => ['Second-opinion line', 'text', 'Already been told you need an operation, and not sure? A second opinion is always welcome.'],
            'second_cta' => ['Second-opinion button', 'text', 'Ask for a second opinion'],
        ],
    ],
    'journey' => [
        'label' => 'What happens next',
        'fields' => [
            'urdu' => ['Urdu line', 'text', 'پہلی ملاقات سے صحت یابی تک'],
            'eyebrow' => ['Eyebrow', 'text', ''],
            'title' => ['Heading', 'text', 'Your journey from first consultation to full recovery'],
            'title_em' => ['Highlighted part', 'text', 'full recovery'],
            'lead' => ['Introduction', 'textarea', "Knowing what comes next takes away much of the worry. Here's what to expect, whether your treatment involves surgery or not."],
            'steps' => ['Steps (one per line: Title | Text)', 'lines',
                'A free first call | Dr. Zohaib\'s assistant calls you back, listens to your concern and arranges your consultation.
Your consultation at Shifa | A careful examination, your X-rays and reports reviewed, and every option explained. Bring a family member if you like.
A clear treatment plan | With or without surgery. If an operation is advised, you\'ll know the estimated cost and exactly how to prepare.
Your treatment | Performed by Dr. Zohaib at Shifa International Hospital, Faisalabad, with a dedicated theater and nursing team.
Recovery & follow-up | Physiotherapy guidance, check-ups and practical advice for home: stairs, the bathroom, prayer and getting back to your routine.'],
            'bring' => ['"Bring to your first visit" text', 'text', 'X-rays, MRI or CT scans, previous reports and operation notes, and a list of your medicines.'],
        ],
    ],
    'experiences' => [
        'label' => 'Patient experiences',
        'fields' => [
            'urdu' => ['Urdu line', 'text', ''],
            'eyebrow' => ['Eyebrow', 'text', ''],
            'title' => ['Heading', 'text', 'What patients say about ZNS Orthopedics'],
            'title_em' => ['Highlighted part', 'text', 'ZNS Orthopedics'],
            'lead' => ['Introduction', 'textarea', "Every patient's journey is different. These experiences are shared with permission, to help you understand what treatment and recovery can feel like."],
        ],
    ],
    'faq' => [
        'label' => 'FAQs',
        'fields' => [
            'urdu' => ['Urdu line', 'text', 'اکثر پوچھے جانے والے سوالات'],
            'eyebrow' => ['Eyebrow', 'text', ''],
            'title' => ['Heading', 'text', 'Honest answers to common questions'],
            'title_em' => ['Highlighted part', 'text', 'common questions'],
        ],
    ],
];
