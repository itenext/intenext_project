@extends('layouts.app')

@section('title', 'Design System | Intenext Solutions')

@section('content')
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Design System" title="Colours, buttons and cards"
            text="A local-only preview used to check the Intenext brand styling." />

        <div class="reveal mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach([['Brand','bg-brand text-white','#30385F'],['Deep Navy','bg-brand-deep text-white','#202747'],['Accent','bg-accent text-white','#5268B5'],['Accent Soft','bg-accent-soft text-brand','#E8ECF8'],['Surface','bg-white text-brand border border-slate-200','#F5F7FB'],['Ink','bg-ink text-white','#202435']] as [$name, $cls, $hex])
            <div class="{{ $cls }} rounded-2xl p-5">
                <p class="text-sm font-semibold">{{ $name }}</p>
                <p class="mt-6 text-xs opacity-80">{{ $hex }}</p>
            </div>
            @endforeach
        </div>

        <div class="reveal mt-12 flex flex-wrap gap-4">
            <a href="#" class="btn btn-primary">Primary button</a>
            <a href="#" class="btn btn-outline">Outline button</a>
            <span class="rounded-full bg-brand-deep p-3"><a href="#" class="btn btn-light">Light button</a></span>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach([['code','Software Development'],['globe','Website Development'],['megaphone','Digital Marketing']] as [$icon, $label])
            <div class="card reveal">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-accent-soft text-accent">
                    <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
                </span>
                <h3 class="mt-5 text-xl font-bold">{{ $label }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">Sample card text to check spacing, typography and the hover effect.</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection