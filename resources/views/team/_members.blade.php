@php
    $isLead = fn($m) => (bool) preg_match('/founder|director|ceo|owner/i', (string) $m->designation);
    $featuredMember = $team->first($isLead);
    $others = $featuredMember ? $team->reject(fn($m) => $m->is($featuredMember))->values() : $team;
@endphp

<style>
    .tm-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1.5rem;
    }

    .tm-grid>.tm-card {
        flex: 1 1 100%;
        min-width: 0;
    }

    @media (min-width: 640px) {
        .tm-grid>.tm-card {
            flex: 0 1 calc(50% - .75rem);
        }
    }

    @media (min-width: 1024px) {
        .tm-grid>.tm-card {
            flex: 0 1 calc(33.333% - 1rem);
        }
    }

    @media (min-width: 1280px) {
        .tm-grid>.tm-card {
            flex: 0 1 calc(25% - 1.125rem);
        }
    }

    .tm-card {
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    .tm-head {
        display: flex;
        align-items: center;
        gap: .9rem;
    }

    .tm-av {
        flex: 0 0 auto;
        width: 4.5rem;
        height: 4.5rem;
        border-radius: 9999px;
        object-fit: cover;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #30385f;
        color: #fff;
        font-weight: 700;
        font-size: 1.5rem;
    }

    .tm-name {
        font-size: 1.05rem;
        font-weight: 700;
        line-height: 1.25;
    }

    .tm-role {
        margin-top: .2rem;
        font-size: .8125rem;
        font-weight: 500;
        line-height: 1.35;
    }

    .tm-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        margin-top: 1rem;
    }

    .tm-bio {
        font-size: .875rem;
        line-height: 1.65;
    }

    .tm-bio.is-clamped {
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .tm-more {
        align-self: flex-start;
        margin-top: .4rem;
        padding: 0;
        border: 0;
        background: none;
        font-size: .8125rem;
        font-weight: 600;
        color: #5268b5;
        cursor: pointer;
    }

    .tm-more:hover {
        text-decoration: underline;
    }

    .tm-link {
        margin-top: auto;
        align-self: flex-start;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .45rem .9rem;
        border: 1px solid #d7dcea;
        border-radius: 9999px;
        font-size: .8125rem;
        font-weight: 600;
        color: #30385f;
        transition: all .2s;
    }

    .tm-body>.tm-bio+.tm-link,
    .tm-body>.tm-more+.tm-link {
        margin-top: 1rem;
    }

    .tm-link:hover {
        background: #30385f;
        border-color: #30385f;
        color: #fff;
    }

    .tm-featured {
        margin-bottom: 1.5rem;
    }

    .tm-featured .tm-av {
        width: 6rem;
        height: 6rem;
        font-size: 2.25rem;
    }

    .tm-featured .tm-name {
        font-size: 1.35rem;
    }

    @media (min-width: 768px) {
        .tm-featured {
            flex-direction: row;
            align-items: center;
            gap: 2.25rem;
            padding: 2rem !important;
        }

        .tm-featured .tm-head {
            flex: 0 0 15rem;
            flex-direction: column;
            text-align: center;
        }

        .tm-featured .tm-av {
            width: 8.5rem;
            height: 8.5rem;
            font-size: 3rem;
        }

        .tm-featured .tm-body {
            margin-top: 0;
        }
    }
</style>

@if ($featuredMember)
    @include('team._card', ['member' => $featuredMember, 'lead' => true])
@endif

@if ($others->isNotEmpty())
    <div class="tm-grid">
        @foreach ($others as $member)
            @include('team._card', ['member' => $member, 'lead' => false])
        @endforeach
    </div>
@endif

<script>
    document.addEventListener('click', function (e) {
        var b = e.target.closest('.tm-more');
        if (!b) return;
        var p = b.previousElementSibling;
        var clamped = p.classList.toggle('is-clamped');
        b.textContent = clamped ? 'Read more' : 'Show less';
        b.setAttribute('aria-expanded', clamped ? 'false' : 'true');
    });
</script>