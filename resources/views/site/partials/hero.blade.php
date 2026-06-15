@php
    $titleTag = $titleTag ?? 'h1';
@endphp

<section class="hero {{ $variant ?? '' }}" @if(!empty($id)) id="{{ $id }}" @endif style="background-image: url('{{ asset($image) }}');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        @if(!empty($label))
            <span class="hero-label">{{ $label }}</span>
        @endif

        @if($titleTag === 'h2')
            <h2 class="hero-title">{!! $title !!}</h2>
        @else
            <h1 class="hero-title">{!! $title !!}</h1>
        @endif

        <div class="hero-line"></div>

        @if(!empty($subtitle))
            <p class="hero-subtitle">{!! $subtitle !!}</p>
        @endif

        @if(!empty($buttonText) && !empty($buttonLink))
            <div class="hero-buttons">
                <a href="{{ $buttonLink }}" class="btn btn-primary">{{ $buttonText }}</a>
            </div>
        @endif

        @if(!empty($note))
            <p class="hero-note">{{ $note }}</p>
        @endif
    </div>
</section>
