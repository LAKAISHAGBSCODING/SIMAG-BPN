@props(['title'])
<section class="banner">
    <div class="wrap">
        <h1>{{ $title }}</h1>
        <span class="accent"></span>
        <p>{{ $slot }}</p>
    </div>
</section>
