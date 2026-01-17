@props([
    "width" => 90, "employer"
    ])

<img src="{{  asset("storage/". $employer->logo) }}" class="rounded-xl" style="height: {{ $width }}px; width: {{ $width }}px; object-fit: cover;" />