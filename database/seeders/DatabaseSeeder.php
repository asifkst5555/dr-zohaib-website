<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Location;
use App\Models\Page;
use App\Models\Post;
use App\Models\Procedure;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeds the site with VERIFIED facts (from the Shifa poster / Marham profile / the client)
 * and the copy approved during the prototype review.
 *
 * Rules followed:
 *  - New procedure pages that have no approved copy are created as unpublished drafts (title only).
 *  - Blog articles written in Dr. Zohaib's voice are seeded as drafts until he reviews them.
 *  - Unverified claims and sample testimonials are NOT seeded.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->admin();
        $this->settings();
        $this->locations();
        $this->pages();
        $this->treatments();
        $this->generalFaqs();
        $this->posts();
    }

    private function admin(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD not set in .env – no admin user created.');

            return;
        }
        $user = User::firstOrNew(['email' => $email]);
        $user->name = 'Site administrator';
        $user->password = $password;
        $user->is_admin = true;
        $user->email_verified_at = now();
        $user->save();
    }

    private function settings(): void
    {
        Setting::put([
            'doctor_name' => 'Dr. Zohaib Nadeem Sial',
            'doctor_title' => 'Head of Orthopedic Department',   // ZNS Orthopedics profile sheet, 2026-12-14
            'qualifications' => 'MBBS, FCPS',
            'phone' => '041-111-111-567',          // Shifa information line
            'helpline' => '1133',                  // Shifa helpline
            'whatsapp' => '+92 311 2211117',       // supplied by the client, 2026-12-16
            'email' => '',                         // pending
            'enquiry_notify_email' => '',          // where new callback requests are emailed
            'facebook_url' => 'https://www.facebook.com/zohaib.nadeem.16/',
            'instagram_url' => 'https://www.instagram.com/nadeemzohaib/',
            'linkedin_url' => 'https://www.linkedin.com/in/zohaibnadeem3112211117/',
            'marham_url' => 'https://www.marham.pk/doctors/faisalabad/orthopedic-surgeon/dr-zohaib-nadeem-sial',
            'marham_rating' => '5/5',
            'marham_reviews' => '11',
            'intro_video_url' => '',               // YouTube link once the intro video is recorded
            'intro_video_title' => 'How Dr. Zohaib approaches your first consultation',
            'doctor_photo' => '/images/dr/headshot.jpg',
            'intro_video_poster' => '/images/dr/clinic-sign-wide.webp',   // shown until the intro video is added
            // Verified from the ZNS Orthopedics profile sheet (2026-12-14) and his CV.
            'credentials' => implode("\n", [
                'FCPS (Trauma & Orthopedic Surgery) | College of Physicians & Surgeons Pakistan, 2022',
                'Fellowship in Hip & Knee Replacement | Shifa International Hospital, Islamabad, Pakistan',
                'Fellowship in Revision Joint Replacement | Helios ENDO-Klinik, Hamburg, Germany',
                'Fellowship in Sports Medicine, Arthroscopy & Soft Tissue Reconstruction | Hamburg, Germany',
                'AO Trauma & Advanced Fracture Management Training | Switzerland',
                'Robotic-assisted joint replacement | Trained in robotic-assisted surgery',
                'MBBS | Semey State Medical University, Kazakhstan, 2012',
                'PMDC registered |',
            ]),
            'specialties' => implode("\n", [
                'Primary & complex revision hip and knee replacement',
                'Partial knee replacement (joint-preserving)',
                'Shoulder replacement',
                'Robotic-assisted joint replacement',
                'Sports injuries & arthroscopic (keyhole) surgery',
                'ACL, PCL & multiligament reconstruction',
                'Meniscal repair & cartilage restoration',
                'Joint preservation & corrective osteotomies',
                'Septic knee & prosthetic joint infection management',
                "Children's hip disorders (DDH)",
                'Complex trauma & fracture management',
                'Orthobiologics: PRP & joint (intra-articular) injections',
            ]),
            // Official organization names keep their own spelling.
            'memberships' => implode("\n", [
                'American Academy of Orthopaedic Surgeons (AAOS) | International Member',
                'International Society of Orthopaedic Surgery and Traumatology (SICOT) | Associate Member',
                'Asia Pacific Orthopaedic Association (APOA) | Member',
                'National faculty & international conference presenter |',
            ]),
            'stethoscope_cursor' => '1',
        ]);
    }

    private function locations(): void
    {
        Location::updateOrCreate(['name' => 'Shifa International Hospital'], [
            'role' => 'Outpatient consultations (OPD) & surgery',
            'address' => 'Main Sheikhupura Road',   // poster; Marham says Jaranwala Road – to confirm
            'city' => 'Faisalabad',
            'days' => 'Tuesday – Saturday',
            'hours' => '9:00 am – 5:00 pm',
            'phone' => '041-111-111-567',
            'map_query' => 'Shifa International Hospital, Faisalabad',
            'sort_order' => 1,
            'is_published' => true,
        ]);
    }

    private function pages(): void
    {
        $home = collect(config('home'))->mapWithKeys(
            fn ($group, $g) => [$g => collect($group['fields'])->map(fn ($f) => $f[2])->all()]
        )->all();

        $pages = [
            ['home', 'Home', 'home', "Don't let joint pain limit your life.", null, $home,
                'Orthopedic Surgeon in Faisalabad | Dr. Zohaib Nadeem Sial',
                'Head of Orthopedics at Shifa International Hospital, Faisalabad. Hip, knee and shoulder replacement, revision surgery and sports injuries.'],
            ['about', 'About Dr. Zohaib', 'about', 'Dr. Zohaib Nadeem Sial',
                'Bringing International Standards of Advanced Joint Replacement & Sports Surgery to Pakistan', null,
                'About Dr. Zohaib Nadeem Sial | Orthopedic Surgeon, Faisalabad',
                'Dr. Zohaib Nadeem Sial (MBBS, FCPS), Head of Orthopedics at Shifa International Hospital, Faisalabad, with a revision joint replacement fellowship in Germany.'],
            ['treatments', 'Treatments', 'treatments', "Pain, stiffness or an injury? Let's talk about your care.",
                'If joint pain is wearing you down, arthritis is making daily tasks harder, or an injury is keeping you from work or sports, you can ask for help. Arrange a consultation with Dr. Zohaib for everyday orthopedic concerns or advice about replacement, revision and sports surgery.', null,
                'Orthopedic Treatments in Faisalabad | Dr. Zohaib Nadeem Sial',
                'Primary and revision joint replacement, robotic-assisted surgery, sports injury care and general orthopedics in Faisalabad. Understand your options.'],
            ['international', 'International Patients', 'international-patients', 'Planning treatment in Pakistan from abroad?',
                "Whether you live in the UK, USA, Canada, Europe, Australia or the Gulf, coming home for treatment shouldn't mean settling for less.
Dr. Zohaib and his team offer international-standard orthopedic care and modern facilities right here in Pakistan, at Shifa International Hospital, Faisalabad, with people who listen and speak your language.
He has performed many successful hip and knee operations. Some of his patients arrived from abroad in a wheelchair and flew home walking on their own.", null,
                'Joint Replacement in Pakistan for Overseas Patients | Dr. Zohaib',
                'Patients travel from the UK, Europe and the Middle East to Faisalabad for hip and knee replacement. Share reports, plan your stay and arrange follow-up.'],
            ['patient-guide', 'Patient Guide', 'patient-guide', 'Know what to expect, every step of the way',
                'Getting back to everyday life starts with knowing what to expect. This plain-language guide covers preparing for your consultation and surgery, recovering at home, and the questions families ask most.', null,
                'Patient Guide: Preparing for Orthopedic Surgery | Dr. Zohaib',
                'Preparing for your consultation and surgery, recovering at home, and answers to common questions from patients and families in Faisalabad.'],
            ['blog', 'Blog', 'blog', 'Clear answers to the questions patients really ask',
                'Articles in simple language about joint pain, treatment choices and recovery, reviewed before publication by Dr. Zohaib, joint replacement surgeon and national faculty member.', null,
                'Joint Health & Orthopedic Articles | Dr. Zohaib Nadeem Sial',
                'Patient-friendly articles on knee and hip replacement, revision surgery, sports injuries and recovery, reviewed by orthopedic surgeon Dr. Zohaib Nadeem Sial.'],
            ['contact', 'Contact', 'contact', "Let's talk about how we can help",
                'Reach the team of Dr. Zohaib Nadeem Sial, Head of Orthopedics at Shifa International Hospital, Faisalabad. Request a free callback, ask a question or find OPD timings. His assistant will call you back.', null,
                'Contact & Appointments | Dr. Zohaib Nadeem Sial, Faisalabad',
                'Request a free first call with Dr. Zohaib Nadeem Sial. OPD timings, directions and contact details for Shifa International Hospital, Faisalabad.'],
        ];

        foreach ($pages as [$key, $title, $slug, $h1, $intro, $content, $metaTitle, $metaDesc]) {
            $page = Page::updateOrCreate(['key' => $key], compact('title', 'slug', 'h1', 'intro', 'content') + ['is_published' => true]);
            $page->saveSeo(['meta_title' => $metaTitle, 'meta_description' => $metaDesc, 'robots_index' => true, 'robots_follow' => true]);
        }
    }

    private function treatments(): void
    {
        $proto = require __DIR__.'/content/prototype.php';
        $t = $proto['treatments'];

        $joint = $this->category('joint-replacement', [
            'title' => 'Joint Replacement Surgery',
            'h1' => 'Joint Replacement Surgery in Faisalabad',
            'urdu_title' => 'جوڑوں کی تبدیلی',
            'kicker' => 'Advanced & revision joint replacement',
            'icon' => 'knee',
            'summary' => 'For hip, knee or shoulder arthritis that makes everyday movement difficult, and for problems after a previous replacement.',
            'intro' => 'When joint pain makes walking, stairs or sleep difficult, a joint replacement can help, but only if you really need one. Dr. Zohaib trained in hip and knee replacement in Islamabad and in revision surgery at the Helios ENDO-Klinik in Hamburg, Germany. He was the first to introduce robotic-assisted joint replacement in the Faisalabad region.',
            'treatment_groups' => \App\Support\Text::textToGroups((require __DIR__.'/content/treatment-groups.php')['joint-replacement']),
            'is_featured' => true, 'sort_order' => 1,
        ], 'Joint Replacement Surgery in Faisalabad | Dr. Zohaib',
            'Hip, knee and shoulder replacement in Faisalabad, including revision and robotic-assisted surgery, by Dr. Zohaib, Head of Orthopedics at Shifa International.');

        $sports = $this->category('sports-injuries', [
            'title' => 'Sports Injuries & Recovery',
            'h1' => 'Sports Injury Treatment in Faisalabad',
            'urdu_title' => 'کھیلوں کی چوٹیں',
            'kicker' => 'ACL, PCL, meniscus, cartilage & keyhole surgery',
            'icon' => 'sports',
            'summary' => 'For ligament, cartilage and shoulder injuries that stop you from playing, training or trusting your knee.',
            'intro' => 'Care for ligament, cartilage and shoulder injuries, from rehabilitation first to keyhole (arthroscopic) surgery when it\'s needed. Dr. Zohaib completed a fellowship in sports medicine, arthroscopy and soft tissue reconstruction in Hamburg, Germany, and plans every recovery step by step, back to the activities you love.',
            'treatment_groups' => \App\Support\Text::textToGroups((require __DIR__.'/content/treatment-groups.php')['sports-injuries']),
            'sort_order' => 2,
        ], 'Sports Injury & Arthroscopy Surgeon in Faisalabad | Dr. Zohaib',
            'ACL, meniscus and shoulder injury care in Faisalabad: rehabilitation, keyhole (arthroscopic) surgery and return-to-sport planning with Dr. Zohaib Nadeem Sial.');

        $this->category('joint-preservation', (require __DIR__.'/content/joint-preservation.php') + [
            'treatment_groups' => \App\Support\Text::textToGroups((require __DIR__.'/content/treatment-groups.php')['joint-preservation']),
        ], 'Joint Preservation Surgery in Faisalabad | Dr. Zohaib',
            'Knee osteotomy, cartilage and meniscus preservation, hip preservation, core decompression and PRP in Faisalabad with Dr. Zohaib Nadeem Sial.');

        $g = $t['general-orthopedics'];
        $general = $this->category('general-orthopedics', [
            'title' => 'General Orthopedics',
            'h1' => 'General Orthopedic Care in Faisalabad',
            'urdu_title' => $g['urdu'],
            'kicker' => $g['kicker'],
            'icon' => 'bone',
            'summary' => 'For broken bones, joint infections, hip problems in children and other bone and joint concerns.',
            'intro' => $g['summary'],
            'ur_summary' => $g['ur_short'],
            'who_heading' => $g['who_title'],
            'who' => $g['who'],
            'options' => null,   // covered by the treatment groups
            'treatment_groups' => \App\Support\Text::textToGroups((require __DIR__.'/content/treatment-groups.php')['general-orthopedics']),
            'steps' => $this->pairs($g['steps']),
            'sort_order' => 4,
        ], 'Fracture, Joint Infection & Children\'s Hip Care | Faisalabad',
            'Treatment for broken bones, infected joints, children\'s hip problems and other bone and joint concerns at Shifa International Hospital, Faisalabad.');
        $this->faqsFor($general, $g['faqs']);

        // Published procedures: copy approved in the prototype.
        $map = [
            ['knee-replacement', $joint, 'knee-replacement', 1, 'Knee & Shoulder Replacement in Faisalabad | Dr. Zohaib',
                'Knee and shoulder replacement in Faisalabad: who may need it, options without surgery, the operation, hospital stay and recovery, explained by Dr. Zohaib.'],
            ['hip-replacement', $joint, 'hip-replacement', 2, 'Hip Replacement Surgery in Faisalabad | Dr. Zohaib Nadeem Sial',
                'Hip replacement for arthritis, AVN and hip fractures in Faisalabad: suitability, surgical and non-surgical options, hospital stay and recovery.'],
            ['revision-joint-replacement', $joint, 'revision-joint-replacement', 3, 'Revision Knee & Hip Replacement in Faisalabad | Second Opinion',
                'Revision hip and knee replacement in Faisalabad by Dr. Zohaib, fellowship-trained at the Helios ENDO-Klinik, Germany. Assessment and second opinions.'],
            ['sports-injuries', $sports, 'arthroscopy-and-sports-injury-surgery', 1, 'Arthroscopy & Sports Injury Surgery in Faisalabad | Dr. Zohaib',
                'Keyhole (arthroscopic) treatment for ACL, meniscus and shoulder injuries in Faisalabad, with rehabilitation-led care and a phased return to sport.'],
        ];
        foreach ($map as [$key, $cat, $slug, $sort, $metaTitle, $metaDesc]) {
            $d = $t[$key];
            $p = Procedure::updateOrCreate(['service_category_id' => $cat->id, 'slug' => $slug], [
                'title' => $d['title'],
                'h1' => $d['title'].' in Faisalabad',
                'kicker' => $d['kicker'],
                'urdu_title' => $d['urdu'],
                'icon' => $d['icon'],
                'summary' => $d['summary'],
                'ur_summary' => $d['ur_short'],
                'who_heading' => (require __DIR__.'/content/patient-voice.php')['heading'],
                'who' => (require __DIR__.'/content/patient-voice.php')['procedures'][$slug] ?? $d['who'],
                'options' => $this->pairs($d['options']),
                'steps' => $this->pairs($d['steps']),
                'risks' => null,   // to be written with Dr. Zohaib (brief: risks & limitations section)
                'sort_order' => $sort,
                'is_published' => true,
            ]);
            $p->saveSeo(['meta_title' => $metaTitle, 'meta_description' => $metaDesc]);
            $this->faqsFor($p, $d['faqs']);
            if ($slug === 'knee-replacement') {
                $this->kneeAndShoulder($p, count($d['faqs']));
            }
            // Real photos of Dr. Zohaib in theater (shipped in public/images/dr); replaceable in the admin.
            $photos = [
                'knee-replacement' => ['/images/knee-consultation.webp', 'An orthopedic surgeon using a knee model to explain treatment to an older patient and his son'],
                'hip-replacement' => ['/images/dr/or-hip-replacement.webp', 'Dr. Zohaib Nadeem Sial fitting a joint implant during replacement surgery'],
                'revision-joint-replacement' => ['/images/dr/or-revision.webp', 'A new knee implant in place during surgery by Dr. Zohaib Nadeem Sial'],
                'arthroscopy-and-sports-injury-surgery' => ['/images/dr/or-arthroscopy.webp', 'Keyhole (arthroscopic) knee surgery by Dr. Zohaib Nadeem Sial, guided by the camera view on screen'],
            ];
            if (isset($photos[$slug]) && ! $p->image_path) {
                $p->forceFill(['image_path' => $photos[$slug][0], 'image_alt' => $photos[$slug][1]])->save();
            }
        }

        // Draft procedure pages: structure only, no medical copy until Dr. Zohaib provides/approves it.
        $drafts = [
            [$joint, 'Infection After Joint Replacement', 'infection-after-joint-replacement', 'جوڑ کی تبدیلی کے بعد انفیکشن', 'revision', 4],
            [$sports, 'ACL Reconstruction', 'acl-reconstruction', 'اے سی ایل لیگامنٹ کی سرجری', 'sports', 2],
            [$sports, 'Meniscus Tear Treatment', 'meniscus-tear-treatment', 'مینسکس کی چوٹ کا علاج', 'sports', 3],
            [$sports, 'Shoulder Arthroscopy', 'shoulder-arthroscopy', 'کندھے کی آرتھروسکوپی', 'sports', 4],
            [$general, 'Fracture & Trauma Surgery', 'fracture-and-trauma-surgery', 'ٹوٹی ہڈیوں کا علاج', 'bone', 1],
            [$general, 'Septic (Infected) Joint Treatment', 'septic-joint-treatment', 'جوڑ میں انفیکشن کا علاج', 'bone', 2],
            [$general, "Children's Hip Problems", 'childrens-hip-problems', 'بچوں کے کولہے کے مسائل', 'hip', 3],
        ];
        foreach ($drafts as [$cat, $title, $slug, $urdu, $icon, $sort]) {
            Procedure::firstOrCreate(['service_category_id' => $cat->id, 'slug' => $slug], [
                'title' => $title, 'urdu_title' => $urdu, 'icon' => $icon, 'sort_order' => $sort, 'is_published' => false,
            ]);
        }
    }

    private function category(string $slug, array $attrs, string $metaTitle, string $metaDesc): ServiceCategory
    {
        $c = ServiceCategory::updateOrCreate(['slug' => $slug], $attrs + ['is_published' => true]);
        $c->saveSeo(['meta_title' => $metaTitle, 'meta_description' => $metaDesc]);
        // Real photos of Dr. Zohaib (public/images/dr) as the hero image; replaceable in the admin.
        $photos = [
            'joint-replacement' => ['/images/dr/clinic-explaining-xrays.webp', 'Dr. Zohaib explaining treatment to a patient in his clinic, with hip X-rays lit up behind him'],
            'sports-injuries' => ['/images/dr/or-sports-injuries.webp', 'Dr. Zohaib Nadeem Sial and his team performing keyhole (arthroscopic) knee surgery, with the camera view on screen'],
            'joint-preservation' => ['/images/dr/hero-clinic-wide.webp', 'Dr. Zohaib Nadeem Sial going through an X-ray with a patient at the ZNS Orthopedics clinic'],
            'general-orthopedics' => ['/images/dr/or-general-focus.webp', 'Dr. Zohaib Nadeem Sial operating, with surgical instruments in hand'],
        ];
        if (isset($photos[$slug]) && ! $c->image_path) {
            $c->forceFill(['image_path' => $photos[$slug][0], 'image_alt' => $photos[$slug][1]])->save();
        }

        return $c;
    }

    /** Adds the shoulder text to the knee page: "# Knee" and "# Shoulder" parts in each list. */
    private function kneeAndShoulder(Procedure $p, int $faqCount): void
    {
        $ks = require __DIR__.'/content/knee-shoulder.php';
        $row = fn ($name) => ['title' => '# '.$name, 'text' => ''];
        $p->update($ks['page'] + [
            'ur_summary' => $p->ur_summary.' '.$ks['ur_shoulder'],
            'who' => ['# Knee', ...$p->who, '# Shoulder', ...$ks['who']],
            'options' => [$row('Knee'), ...$p->options, $row('Shoulder'), ...$ks['options']],
            'steps' => [$row('Knee'), ...$p->steps, $row('Shoulder'), ...$ks['steps']],
        ]);
        foreach ($ks['faqs'] as $i => $f) {
            $p->faqs()->updateOrCreate(['question' => $f[0]], [
                'answer' => $f[1], 'ur_question' => $f[2][0], 'ur_answer' => $f[2][1], 'sort_order' => $faqCount + $i,
            ]);
        }
    }

    private function pairs(array $rows): array
    {
        return array_map(fn ($r) => ['title' => $r[0], 'text' => $r[1]], $rows);
    }

    /** Urdu for an FAQ: its own, else the shared translations file (every FAQ is shown in English and Urdu). */
    private function faqUrdu(array $f): array
    {
        static $map = null;
        $map ??= require __DIR__.'/content/faq-urdu.php';

        return [$f[2][0] ?? $map[$f[0]][0] ?? null, $f[2][1] ?? $map[$f[0]][1] ?? null];
    }

    private function faqsFor($model, array $faqs): void
    {
        foreach ($faqs as $i => $f) {
            [$urQ, $urA] = $this->faqUrdu($f);
            $model->faqs()->updateOrCreate(['question' => $f[0]], [
                'answer' => $f[1], 'ur_question' => $urQ, 'ur_answer' => $urA, 'sort_order' => $i,
            ]);
        }
    }

    private function generalFaqs(): void
    {
        $proto = require __DIR__.'/content/prototype.php';
        foreach ($proto['faqs'] as $i => $f) {
            // Skip a claim not yet confirmed by Dr. Zohaib.
            if (Str::startsWith($f[0], 'Will Dr. Zohaib see me personally')) {
                continue;
            }
            [$urQ, $urA] = $this->faqUrdu($f);
            Faq::updateOrCreate(['question' => $f[0], 'faqable_type' => null], [
                'answer' => $f[1], 'ur_question' => $urQ, 'ur_answer' => $urA,
                'show_on_home' => true, 'sort_order' => $i,
            ]);
        }
    }

    private function posts(): void
    {
        $proto = require __DIR__.'/content/prototype.php';
        $knee = Procedure::where('slug', 'knee-replacement')->first();
        foreach ($proto['posts'] as $slug => $p) {
            $md = collect($p['body'])->map(fn ($b) => match ($b[0]) {
                'h2' => '## '.$b[1],
                'quote' => '> '.$b[1],
                'ul' => collect($b[1])->map(fn ($li) => '- '.$li)->implode("\n"),
                default => $b[1],
            })->implode("\n\n");

            $post = Post::updateOrCreate(['slug' => $slug], [
                'title' => $p['title'], 'category' => $p['category'], 'excerpt' => $p['excerpt'], 'body' => $md,
                'is_published' => false,   // written in Dr. Zohaib's voice: publish only after his review
            ]);
            if ($knee) {
                $post->procedures()->syncWithoutDetaching([$knee->id]);
            }
        }
    }
}
