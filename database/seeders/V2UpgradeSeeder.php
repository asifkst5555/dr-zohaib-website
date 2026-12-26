<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Non-destructive V1 -> V2 content sync.
 *
 * Updates seeded pages, categories, procedures, FAQs, and new V2 settings while
 * preserving existing admin users, enquiries, redirects, testimonials, custom
 * uploaded images, and any non-empty clinic/contact settings.
 */
class V2UpgradeSeeder extends Seeder
{
    private const V1_DEFAULT_CATEGORY_IMAGES = [
        'joint-replacement' => [
            'old' => '/images/dr/or-joint-replacement.webp',
            'new' => '/images/dr/clinic-explaining-xrays.webp',
            'alt' => 'Dr. Zohaib explaining treatment to a patient in his clinic, with hip X-rays lit up behind him',
        ],
        'general-orthopedics' => [
            'old' => '/images/dr/or-general-orthopedics.webp',
            'new' => '/images/dr/or-general-focus.webp',
            'alt' => 'Dr. Zohaib Nadeem Sial operating, with surgical instruments in hand',
        ],
    ];

    public function run(): void
    {
        $existingSettings = Setting::query()->pluck('value', 'key')->all();
        $existingPasswords = User::query()->pluck('password', 'email')->all();

        $this->call(DatabaseSeeder::class);

        // Preserve existing user passwords (do not reset an admin-changed password).
        foreach ($existingPasswords as $email => $hashedPassword) {
            User::query()->where('email', $email)->update(['password' => $hashedPassword]);
        }

        // Preserve any non-empty clinic/contact/media settings already configured in admin.
        $preserveIfSet = [
            'phone', 'helpline', 'whatsapp', 'email', 'enquiry_notify_email',
            'facebook_url', 'instagram_url', 'linkedin_url', 'marham_url',
            'marham_rating', 'marham_reviews', 'intro_video_url',
            'intro_video_title', 'doctor_photo', 'intro_video_poster',
        ];
        $restored = [];
        foreach ($preserveIfSet as $key) {
            $old = $existingSettings[$key] ?? null;
            if ($old !== null && trim((string) $old) !== '') {
                $restored[$key] = $old;
            }
        }
        if ($restored !== []) {
            Setting::put($restored);
        }

        // Upgrade V1 default category photos to V2 defaults without overwriting custom uploads.
        foreach (self::V1_DEFAULT_CATEGORY_IMAGES as $slug => $map) {
            $category = ServiceCategory::query()->where('slug', $slug)->first();
            if ($category && $category->image_path === $map['old']) {
                $category->forceFill([
                    'image_path' => $map['new'],
                    'image_alt' => $map['alt'],
                ])->save();
            }
        }

        // Remove superseded V1 general FAQ wording once the V2 wording exists.
        if (Faq::general()->where('question', 'How long will I stay in the hospital?')->exists()) {
            Faq::general()->where('question', 'How long will I stay in hospital?')->delete();
        }
    }
}
