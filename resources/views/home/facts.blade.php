@php
$established = config('intenext.established') ?: 2013;

$counts = \Illuminate\Support\Facades\Cache::remember('home.facts.counts', 600, function () {
$projects = \App\Models\Project::query();
if (\Illuminate\Support\Facades\Schema::hasColumn('projects', 'is_active')) {
$projects->where('is_active', true);
}

return [
'services' => count(\App\Support\Nav::serviceCategories()),
'projects' => $projects->count(),
'brands' => \App\Models\Brand::active()->count(),
'courses' => \App\Models\Course::published()->count(),
];
});

$plural = fn ($label, $n) => \Illuminate\Support\Str::plural($label, $n);

// Counts below this number are hidden, so the bar never shows a weak "1".
$min = 2;

$facts = array_values(array_filter([
['value' => $established, 'label' => 'Established'],
['value' => 'Patna, Bihar', 'label' => 'Based in'],
$counts['services'] >= $min ? ['value' => $counts['services'], 'label' => $plural('Service area', $counts['services'])] : null,
$counts['projects'] >= $min ? ['value' => $counts['projects'], 'label' => $plural('Portfolio project', $counts['projects'])] : null,
$counts['brands'] >= $min ? ['value' => $counts['brands'], 'label' => 'Brands & partners'] : null,
$counts['courses'] >= $min ? ['value' => $counts['courses'], 'label' => 'Courses & programs'] : null,
]));
@endphp

<style>
    .hf-wrap {
        position: relative;
        z-index: 10;
        padding-top: 2.75rem;
        padding-bottom: 2rem;
    }

    .hf-bar {
        display: flex;
        flex-wrap: wrap;
        overflow: hidden;
        border: 1px solid rgb(255 255 255 / 0.16);
        border-radius: 1rem;
        background: rgb(255 255 255 / 0.07);
        -webkit-backdrop-filter: blur(12px);
        backdrop-filter: blur(12px);
        box-shadow: 0 24px 48px -24px rgb(0 0 0 / 0.5);
    }

    /* Items share each row equally, so an incomplete last row stretches to fill it (no empty cell). */
    .hf-item {
        flex: 1 1 49%;
        padding: 1.25rem 0.75rem;
        text-align: center;
        /* Right/bottom lines on the outer edge are clipped by overflow:hidden; only inner dividers show. */
        box-shadow: 1px 0 0 0 rgb(255 255 255 / 0.13), 0 1px 0 0 rgb(255 255 255 / 0.13);
    }

    .hf-value {
        font-family: var(--font-display);
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1;
        color: #fff;
        white-space: nowrap;
    }

    .hf-label {
        margin-top: 0.6rem;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: rgb(255 255 255 / 0.65);
    }

    @media (min-width: 640px) {
        .hf-item {
            flex-basis: 32%;
            padding: 1.5rem 1rem;
        }

        .hf-value {
            font-size: 1.875rem;
        }
    }

    @media (min-width: 1024px) {
        .hf-item {
            flex-basis: 0;
        }

        .hf-wrap {
            padding-top: 3.25rem;
            padding-bottom: 2.5rem;
        }
    }
</style>

<div class="container-x hf-wrap" aria-label="Intenext Solutions at a glance">
    <div class="hf-bar" style="--hf-n: {{ count($facts) }}">
        @foreach ($facts as $fact)
        <div class="hf-item">
            <p class="hf-value">{{ $fact['value'] }}</p>
            <p class="hf-label">{{ $fact['label'] }}</p>
        </div>
        @endforeach
    </div>
</div>