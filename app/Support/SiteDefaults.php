<?php

namespace App\Support;

class SiteDefaults
{
    public const HERO_TITLE = 'Building Digital Bihar.';

    public const HERO_SUBTITLE = 'Empowering businesses, institutions and organisations with innovative software, digital solutions and strategic marketing.';

    public const HERO_TEXT = 'From custom software development to digital marketing, we help businesses transform ideas into powerful digital experiences.';

    public const ABOUT_TEXT = 'Intenext Solutions is a technology and digital transformation company based in Patna, Bihar, established in 2013. Our mission is to empower businesses, educational institutions, government organisations, startups and enterprises with innovative technology, software solutions and digital marketing services.';

    public const ABOUT_MISSION = 'To empower businesses, educational institutions, government organisations, startups and enterprises with innovative technology, software solutions and digital marketing services.';

    public const ABOUT_AIM = 'To be a trusted technology and digital transformation company across Bihar, building a stronger digital future for the state.';

    public const ABOUT_SERVES = 'Organisations in all 38 districts of Bihar, with a special focus on Patna.';

    public const CTA_TITLE = 'Let’s Build Something Great Together.';

    public const CTA_TEXT = 'Tell us about your idea, your organisation or your challenge. We will help you turn it into a working digital solution.';

    public const WHY_CHOOSE = [
        ['icon' => 'layers', 'title' => 'Complete Digital Solutions Under One Roof', 'text' => 'Software, websites, marketing, branding and automation from a single team.'],
        ['icon' => 'map-pin', 'title' => 'Bihar-Focused Market Understanding', 'text' => 'We understand the businesses, institutions and audiences of Bihar.'],
        ['icon' => 'code', 'title' => 'Custom Software Development', 'text' => 'Software built around your processes, not the other way round.'],
        ['icon' => 'sparkles', 'title' => 'Technology & AI Innovation', 'text' => 'Modern tools and AI-powered applications applied where they genuinely help.'],
        ['icon' => 'megaphone', 'title' => 'Digital Marketing Expertise', 'text' => 'Search, social and lead-generation campaigns focused on real enquiries.'],
        ['icon' => 'life-buoy', 'title' => 'Long-Term Technical Support', 'text' => 'We stay with you after launch with maintenance and support.'],
    ];

    public static function footerText(): string
    {
        return config('intenext.name') . ' is a software development, IT solutions and digital marketing company in Patna, Bihar, serving businesses, institutions and organisations since ' . config('intenext.established') . '.';
    }
}
