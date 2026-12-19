@php
    $sz = $size ?? 34;
    $fs = max(11, (int) round($sz * 0.38));
    $hasFoto = !empty($user->foto_profil) && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->foto_profil);
@endphp
@if($hasFoto)
    <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="{{ $user->nama }}"
         class="rounded-circle object-fit-cover flex-shrink-0"
         style="width:{{ $sz }}px;height:{{ $sz }}px;box-shadow:inset 0 0 0 1px rgba(0,0,0,0.1);"
         onerror="this.style.display='none';this.nextElementSibling.classList.remove('d-none');this.nextElementSibling.classList.add('d-inline-flex');">
    <span class="d-none align-items-center justify-content-center rounded-circle text-white fw-semibold flex-shrink-0"
          style="width:{{ $sz }}px;height:{{ $sz }}px;font-size:{{ $fs }}px;background-color:{{ $user->avatarColor() }};box-shadow:inset 0 0 0 1px rgba(255,255,255,0.18);">
        {{ $user->initials() }}
    </span>
@else
    <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-semibold flex-shrink-0"
          style="width:{{ $sz }}px;height:{{ $sz }}px;font-size:{{ $fs }}px;background-color:{{ $user->avatarColor() }};box-shadow:inset 0 0 0 1px rgba(255,255,255,0.18);">
        {{ $user->initials() }}
    </span>
@endif
