<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use App\Support\ImageService;
use Illuminate\Http\Request;

class SettingController extends AdminController
{
    /** Editable settings: key => [label, rules, help] */
    public const FIELDS = [
        'Doctor' => [
            'doctor_name' => ['Full name', ['required', 'string', 'max:120'], null],
            'doctor_title' => ['Title / designation', ['nullable', 'string', 'max:160'], 'e.g. Head of Orthopedic Department'],
            'qualifications' => ['Qualifications', ['nullable', 'string', 'max:160'], 'e.g. MBBS, FCPS'],
            'credentials' => ['Credentials list', ['nullable', 'string', 'max:3000'], 'One per line: Qualification | Institution. Only verified credentials.'],
            'specialties' => ['Areas of specialization', ['nullable', 'string', 'max:3000'], 'One per line. Shown on the About page.'],
            'memberships' => ['Professional affiliations', ['nullable', 'string', 'max:3000'], 'One per line: Organization | Role. Shown on the About page and to search engines.'],
        ],
        'Contact' => [
            'helpline' => ['Hospital helpline', ['nullable', 'string', 'max:40'], null],
            'phone' => ['Information / clinic phone', ['nullable', 'string', 'max:40'], null],
            'whatsapp' => ['WhatsApp number', ['nullable', 'string', 'max:40', 'regex:/^\+?[\d\s\-]{7,20}$/'], 'International format, e.g. +92 300 1234567. WhatsApp buttons appear once this is set.'],
            'email' => ['Public email', ['nullable', 'email', 'max:190'], null],
            'enquiry_notify_email' => ['Send new inquiries to', ['nullable', 'email', 'max:190'], "Dr. Zohaib's assistant's email. Requires mail settings in .env."],
        ],
        'Reviews & social' => [
            'marham_url' => ['Marham profile URL', ['nullable', 'url:https', 'max:255'], null],
            'marham_rating' => ['Marham rating', ['nullable', 'string', 'max:20'], 'e.g. 5/5'],
            'marham_reviews' => ['Marham review count', ['nullable', 'string', 'max:20'], null],
            'facebook_url' => ['Facebook URL', ['nullable', 'url:https', 'max:255'], null],
            'instagram_url' => ['Instagram URL', ['nullable', 'url:https', 'max:255'], null],
            'linkedin_url' => ['LinkedIn URL', ['nullable', 'url:https', 'max:255'], null],
        ],
        'Introductory video' => [
            'intro_video_url' => ['YouTube link', ['nullable', 'url:https', 'max:255', 'regex:~(youtu\.be/|youtube\.com/)~'], 'Paste the YouTube link once the video is uploaded (unlisted is fine).'],
            'intro_video_title' => ['Video caption', ['nullable', 'string', 'max:160'], null],
        ],
        'Search & display' => [
            'google_site_verification' => ['Google Search Console verification code', ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9_\-]+$/'], 'Only the content value of the meta tag.'],
        ],
    ];

    public function edit()
    {
        return view('admin.settings', ['fields' => self::FIELDS, 'values' => Setting::allCached()]);
    }

    public function update(Request $request)
    {
        $rules = collect(self::FIELDS)->collapse()->map(fn ($f) => $f[1])->all();
        $rules['doctor_photo_file'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
        $rules['intro_video_poster_file'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
        $data = $request->validate($rules);

        $values = collect($data)->only(array_keys(collect(self::FIELDS)->collapse()->all()))->map(fn ($v) => $v ?? '')->all();
        $values['stethoscope_cursor'] = $request->boolean('stethoscope_cursor') ? '1' : '0';

        foreach (['doctor_photo' => 'doctor_photo_file', 'intro_video_poster' => 'intro_video_poster_file'] as $key => $file) {
            if ($request->hasFile($file)) {
                ImageService::delete(Setting::get($key));
                $values[$key] = ImageService::store($request->file($file), 'site', 1200);
            }
        }
        Setting::put($values);

        return back()->with('status', 'Settings saved.');
    }
}
