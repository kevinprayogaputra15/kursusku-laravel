@props(['participant', 'size' => 48])
{{-- Foto Participant; bila kosong otomatis memakai default avatar. --}}
<img src="{{ $participant->photo_url }}"
     alt="Foto {{ $participant->name }}"
     width="{{ (int) $size }}" height="{{ (int) $size }}"
     {{ $attributes->class(['rounded-circle', 'object-fit-cover', 'border']) }}
     style="width: {{ (int) $size }}px; height: {{ (int) $size }}px; object-fit: cover;"
     loading="lazy"
     data-default="{{ $participant->hasPhoto() ? '0' : '1' }}">
