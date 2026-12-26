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
            'eyebrow' => ['Eyebrow', 'text', 'Head of Orthopedics · Shifa International Hospital, Faisalabad'],
            'h1_em' => ['Highlighted part of the H1 (H1 itself is edited in SEO → Primary H1)', 'text', 'limit your life.'],
            'sub' => ['Sub-heading', 'text', 'Take the first step toward pain-free movement.'],
            'moments' => ['Everyday moments paragraph', 'textarea', 'Is pain keeping you awake, slowing your walk or stopping you from playing your favorite sport? Is it hard to sit or stand for long? Contact ZNS Orthopedics now. Dr. Zohaib will find the cause first, then explain the treatment options that suit your condition.'],
            'cta_primary' => ['Primary button', 'text', 'Request an Appointment'],
            'cta_secondary' => ['Secondary button', 'text', 'Explore Treatment Options'],
            'tags' => ['Two tags on the hero photo (one per line: Text | icon | link: category-slug)', 'lines',
                "Advanced Joint Replacement | knee | joint-replacement\nSports Surgeries | sports | sports-injuries"],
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
            'title' => ['Heading', 'text', 'When everyday moments start to hurt'],
            'title_em' => ['Highlighted part', 'text', 'start to hurt'],
            'lead' => ['Line under the heading', 'textarea', 'Do any of these feel familiar? If they do, Dr. Zohaib can help.'],
            'footnote' => ['Line under the slides', 'text', "If you nodded along, it's worth a conversation. You don't need a diagnosis or a referral to call."],
        ],
    ],
    'identify1' => [
        'label' => 'Slide 1: stairs (knee)',
        'fields' => [
            'image' => ['Photo (all slide photos are 900 x 1000 px, 9:10)', 'image', '/images/identify/slide-1.webp'],
            'image_alt' => ['Photo description for screen readers', 'text', 'An older couple smiling as they walk a hillside trail with walking poles'],
            'urdu' => ['Urdu line', 'text', 'چلنا اور سیڑھیاں چڑھنا مشکل ہو گیا ہے؟'],
            'title' => ['Question', 'text', 'Have walking and climbing stairs become the hardest thing for you?'],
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
            'title' => ['Heading', 'text', 'Talk to Dr. Zohaib about your pain'],
            'title_em' => ['Highlighted part', 'text', 'about your pain'],
            'text' => ['Introduction', 'textarea', 'You don\'t need medical words. Just tell us what hurts, what you can no longer do and what worries you. Dr. Zohaib\'s assistant will call you back and arrange a time for you to talk with him, by phone or video.'],
            'points' => ['Reassurance points (one per line)', 'lines', 'Your first call is free
No diagnosis, referral or reports needed to start
No question is too small to ask
A family member is welcome to join the call'],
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
            'lead' => ['Introduction (who he is)', 'textarea', 'Dr. Zohaib Nadeem Sial is Head of the Orthopedic Department at Shifa International Hospital, Faisalabad, and the founder of ZNS Orthopedics. He specializes in hip, knee and shoulder replacement, revision surgery for older replacements, and sports injuries.'],
            'text' => ['Second paragraph (what he treats)', 'textarea', 'He trained in Pakistan, Germany and Switzerland, and patients travel to him from the UK, Europe and the Middle East. Wherever you come from, he listens carefully, explains every choice in simple words, and suggests surgery only when it is likely to help.'],
            'surgeries' => ['Joint replacements performed (e.g. "500+"). Leave blank to hide — only enter a figure Dr. Zohaib has confirmed.', 'text', ''],
            'proof' => ['Credentials under the video (one per line: Bold part | Detail)', 'lines',
                ''],
            'link1_label' => ['Link 1 text', 'text', 'Professional profile'],
            'link1_url' => ['Link 1 address (leave blank to use the LinkedIn address in Settings)', 'text', ''],
            'link2_label' => ['Link 2 text', 'text', 'Clinic profile'],
            'link2_url' => ['Link 2 address', 'text', 'https://www.shifa.com.pk/find-a-doctor/dr-zohaib-nadeem?city=Faisalabad'],
            'link3_label' => ['Link 3 text (goes to the About page)', 'text', 'Read about his training and approach'],
        ],
    ],
    /*
    | Trust & authority band, directly under "Meet your doctor". Only verified facts:
    | robotic-assisted surgery, FCPS, the fellowship, conference talks seen in his photos, Shifa.
    */
    'trust' => [
        'label' => 'Why patients trust Dr. Zohaib (authority band)',
        'fields' => [
            'title' => ['Heading', 'text', 'Why patients and families trust Dr. Zohaib'],
            'title_em' => ['Highlighted part', 'text', 'trust Dr. Zohaib'],
            'items' => ['Proof points (one per line: Headline | Detail | icon)', 'lines',
                'Head of Orthopedics | at Shifa International Hospital, Faisalabad | building
Trained in three countries | Pakistan, Germany and Switzerland, including the Helios ENDO-Klinik in Hamburg | globe
First in the region | to introduce robotic-assisted joint replacement, at Shifa International Hospital, Faisalabad | robot
Patients from abroad | travel from the UK, Europe and the Middle East for hip and knee replacement | plane
Qualified specialist | FCPS in bone and joint surgery, College of Physicians & Surgeons Pakistan | award
Teaches other surgeons | national faculty, international speaker, and member of AAOS, SICOT and APOA | users'],
            'link_label' => ['Link text (goes to the About page)', 'text', 'See his training and conference work'],
        ],
    ],
    'finder' => [
        'label' => 'Where does it hurt? (interactive body map)',
        'fields' => [
            'urdu' => ['Urdu line', 'text', 'آپ اپنی تکلیف ہمیں بتائیں'],
            'eyebrow' => ['Eyebrow', 'text', ''],
            'title' => ['Heading', 'text', 'Where does it hurt? See what can help.'],
            'title_em' => ['Highlighted part', 'text', 'See what can help.'],
            'cards' => ['Problem areas (one per line: Title | Urdu title | Symptoms | link: category-slug or category-slug/procedure-slug | icon | what may help, separated by ; | spots on the figure: shoulder, hip, knee)', 'lines',
                'Knee pain | گھٹنوں کا درد | Pain on the stairs or when you stand up, swelling, or a crackling sound. | joint-replacement/knee-replacement | knee | Exercises, weight control and medicines; Joint injections, including PRP; Partial or full knee replacement, if needed | knee
Hip pain | کولہے کا درد | Pain in the groin or thigh, a limp, or trouble putting on socks and shoes. | joint-replacement/hip-replacement | hip | Exercises and medicines; Hip replacement, if needed | hip
Shoulder pain | کندھے کا درد | Pain when you lift your arm, reach behind you or lie on that side. | joint-replacement/knee-replacement#shoulder | bone | Exercises and medicines; Joint injections; Keyhole surgery or shoulder replacement, if needed | shoulder
Pain after a joint replacement | جوڑ کی تبدیلی کے بعد تکلیف | An earlier replacement still hurts, or the joint feels loose. | joint-replacement/revision-joint-replacement | revision | X-rays and blood tests to find the reason; Revision surgery, if needed | hip, knee
Sports injury | کھیل کے دوران چوٹ | A knee that gives way, a torn ligament or meniscus, or a shoulder injury. | sports-injuries | sports | Rest and physiotherapy; Keyhole surgery; Ligament repair, such as ACL or PCL | knee, shoulder
Fractures & other problems | ہڈیوں اور جوڑوں کے دیگر مسائل | Broken bones, joint infections and children\'s hip problems. | general-orthopedics | bone | An examination and the right scans; A treatment plan made for you | shoulder, hip, knee'],
        ],
    ],
    'decide' => [
        'label' => 'Do I really need surgery?',
        'fields' => [
            'urdu' => ['Urdu line', 'text', 'کیا مجھے واقعی آپریشن کی ضرورت ہے؟'],
            'eyebrow' => ['Eyebrow', 'text', 'Making the right decision'],
            'title' => ['Heading', 'text', 'Do I really need surgery?'],
            'title_em' => ['Highlighted part', 'text', 'need surgery?'],
            'lead' => ['Introduction', 'textarea', 'Not always. Many patients get better without an operation. It depends on what is causing your pain, how much it affects your life, and what you have already tried.'],
            'sub' => ['Line under introduction', 'text', 'Here is how Dr. Zohaib helps you decide:'],
            'steps' => ['Steps (one per line: Title | Text)', 'lines',
                'First, find the real cause | Dr. Zohaib examines you and checks your X-rays. Sometimes you need an MRI or blood tests too.
Next, try to save your own joint | Exercises, weight control, medicines, a brace or injections. If these are enough, you won\'t need surgery.
Choose surgery only if it can help | When pain still limits your life and scans confirm the damage. You\'ll know the benefits, risks and recovery before you decide.'],
            'philosophy' => ['Treatment philosophy (one per line: Word | Rest of the sentence)', 'lines', 'Preserve | the natural joint whenever possible.
Replace | it when necessary.
Personalize | every treatment.'],
            'preserve_title' => ['Joint-saving care: heading', 'text', 'Ways to keep more of your natural joint'],
            'preserve' => ['Joint-saving care (one per line: Title | Text)', 'lines', 'PRP injections | PRP stands for platelet-rich plasma. It is prepared from a small sample of your own blood and injected where it\'s needed.
Joint injections | Medicine is placed directly inside the painful joint (doctors call this an intra-articular injection).
Partial knee replacement | Only the worn part of the knee is replaced. The healthy parts stay as they are.'],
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
            'title' => ['Heading', 'text', 'What happens after you call us, step by step'],
            'title_em' => ['Highlighted part', 'text', 'step by step'],
            'lead' => ['Introduction', 'textarea', 'Knowing what comes next makes it less worrying, whether you need surgery or not.'],
            'steps' => ['Steps (one per line: Title | Text)', 'lines',
                'A free first call | Dr. Zohaib\'s assistant calls you back, listens, and books your visit.
Your visit at Shifa | Dr. Zohaib examines you, looks at your reports and explains your choices. Bring a family member if you like.
A clear plan | With or without surgery. If you need an operation, you\'ll know the estimated cost and how to prepare.
Your treatment | Dr. Zohaib performs your treatment himself at Shifa International Hospital, Faisalabad.
Recovery & follow-up | Physiotherapy, checkups and practical advice for stairs, the bathroom and prayer.'],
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
