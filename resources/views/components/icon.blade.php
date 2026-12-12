@props(['name' => 'arrow', 'class' => ''])
<svg {{ $attributes->merge(['class' => 'line-icon '.$class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('arrow')<path d="M5 12h14m-6-6 6 6-6 6"/>@break
        @case('diagonal')<path d="M6 18 18 6M6 6h12v12"/>@break
        @case('code')<path d="m8 7-5 5 5 5m8-10 5 5-5 5m-3-14-2 18"/>@break
        @case('strategy')<circle cx="12" cy="12" r="9"/><path d="m16 8-3 5-5 3 3-5 5-3z"/>@break
        @case('layers')<path d="m12 3 10 6-10 6L2 9l10-6zm-9 11 9 5 9-5M3 18l9 5 9-5"/>@break
        @case('support')<path d="M4 14v-3a8 8 0 0 1 16 0v3M4 12H2v6h4v-6H4zm16 0h2v6h-4v-6h2zm0 6c0 3-3 4-7 4"/>@break
        @case('hospital')<path d="M7 21V3h10v18M3 21V9h4m10 0h4v12M1 21h22M10 7h4m-2-2v4M10 13h1m2 0h1m-4 3h1m2 0h1m-3 5v-3h2v3"/>@break
        @case('grid')<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 17.5h7m-3.5-3.5v7"/>@break
        @case('spark')<path d="m12 2 3 7 7 3-7 3-3 7-3-7-7-3 7-3 3-7z"/>@break
        @case('check')<path d="m5 12 4 4L19 6"/>@break
        @case('people')<circle cx="12" cy="6" r="3"/><path d="M6 21v-3a6 6 0 0 1 12 0v3M4 8a3 3 0 0 0 0 6m16-6a3 3 0 0 1 0 6M2 21v-2a4 4 0 0 1 3-4m17 6v-2a4 4 0 0 0-3-4"/>@break
    @endswitch
</svg>
