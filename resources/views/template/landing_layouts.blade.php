<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Beranda | SIPENTA DPU KAB BOGOR' }}</title>
    <link rel="icon" href="{{ asset('frontend/assets/img/logo-pupr.png') }}">

    {{-- Bootstrap 5 + Icons + Font --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Custom CSS --}}
    <link href="{{ asset('frontend/assets/css/sipenta-style.css') }}" rel="stylesheet">
</head>
<body>
    @include('frontend.layouts.landing_header')

    @yield('content')

    @include('frontend.layouts.landing_footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Slider Script --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.getElementById('heroSlider');
        if (!slider) return;

        const counterEl = slider.querySelector('.current-slide');
        const dots = slider.querySelectorAll('.slider-dots button');

        // Update counter and reset animations on slide
        slider.addEventListener('slid.bs.carousel', function(e) {
            const idx = e.to + 1;
            if (counterEl) counterEl.textContent = idx < 10 ? '0' + idx : idx;

            // Reset animations
            const activeSlide = slider.querySelector('.carousel-item.active');
            const animEls = activeSlide.querySelectorAll('.animate-slide-up');
            animEls.forEach(function(el) {
                el.style.animation = 'none';
                el.offsetHeight; // trigger reflow
                el.style.animation = '';
            });

            // Update dots
            dots.forEach(function(d) { d.classList.remove('active'); });
            if (dots[e.to]) dots[e.to].classList.add('active');
        });
    });
    </script>
</body>
</html>
