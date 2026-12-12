@props(['member'])
<div class="officer-portrait">
    <img
        class="officer-photo {{ empty($member->photo) ? 'officer-photo-placeholder' : '' }}"
        src="{{ $member->photo ?: asset('images/team/avatar.svg') }}"
        alt="{{ $member->photo ? 'Foto '.$member->name : 'Avatar sementara untuk '.$member->position }}"
        width="640"
        height="480"
        loading="lazy"
        decoding="async"
        data-photo-fallback="{{ asset('images/team/avatar.svg') }}"
    >
</div>
