@props(['status'])

@php
$styles = [
'new' => 'bg-blue-100 text-blue-700',
'contacted' => 'bg-amber-100 text-amber-700',
'follow_up' => 'bg-purple-100 text-purple-700',
'proposal_sent' => 'bg-indigo-100 text-indigo-700',
'converted' => 'bg-emerald-100 text-emerald-700',
'closed' => 'bg-slate-200 text-slate-700',
];
$label = \App\Models\Enquiry::STATUSES[$status] ?? ucfirst((string) $status);
@endphp

<span {{ $attributes->class(['inline-flex rounded-full px-2.5 py-1 text-xs font-semibold', $styles[$status] ?? 'bg-slate-100 text-slate-700']) }}>{{ $label }}</span>