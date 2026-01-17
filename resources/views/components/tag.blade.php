@props(["size" => "base", "tag"])

@php

    $classes = "bg-white/10 fw-bold hover:bg-white/25 rounded-xl transition-colors duration-300";

    if($size == "base"){
        $classes .= " px-5 py-2";
    }

    if($size == "small"){
        $classes .= " text-2xs px-3 py-1";
    }

@endphp

<a class="{{ $classes }}" href="/tags/{{ strtolower($tag->name) }}">{{ $tag->name }}</a>