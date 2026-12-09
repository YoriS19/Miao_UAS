@php
$svg = fn($d) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';
$features = [
    ['<path d="M9 6h11M9 12h11M9 18h11"/><path d="M4 6l1 1 2-2M4 12l1 1 2-2M4 18l1 1 2-2"/>', 'Subtasks', 'Break a big task into small, doable steps and drag them into the order you like.'],
    ['<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>', 'Daily Focus', 'Pick up to three tasks for today so you always know what comes first.'],
    ['<path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 15l3-4 3 2 5-6"/>', 'Auto progress', 'Progress and status update by themselves every time you tick a step off.'],
];
$steps = [
    ['Write it', 'Create a task with a category, priority, and deadline.'],
    ['Break it down', 'Add the small steps you need to finish it.'],
    ['Stay focused', 'Choose today\'s focus and tick the steps off one by one.'],
];
@endphp
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Miáo</title><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head><body>
<header class="nav"><a class="brand" href="#home"><img src="{{ asset('img/mascot.png') }}" alt=""><span>Miáo</span></a>
<nav aria-label="Primary"><ul><li><a href="#home">Home</a></li><li><a href="#features">Features</a></li><li><a href="#how-it-works">How it Works</a></li><li><a href="#about">About</a></li></ul></nav>
<a class="btn" href="{{ route('register') }}">Get Started</a></header>

<main>
<section class="hero" id="home"><img src="{{ asset('img/miao.png') }}" alt="Miáo the cat with a checklist"><div><h1>Miáo</h1><p>Write it. Break it down. Stay focused.</p></div>
<div class="cta"><a class="btn" href="{{ route('login') }}">Login</a><a class="btn" href="{{ route('register') }}">Register</a></div></section>

<section class="l-sec l-band" id="features">
  <div class="l-head"><p class="d-eyebrow">Features</p><h2>Simple tools for busy students</h2><p class="muted">Everything you need to turn a long to-do list into clear next steps.</p></div>
  <div class="l-feats">
  @foreach($features as [$icon, $title, $text])
    <article class="l-feat"><span class="d-ic">{!! $svg($icon) !!}</span><h3>{{ $title }}</h3><p class="muted">{{ $text }}</p></article>
  @endforeach
  </div>
</section>

<section class="l-sec" id="how-it-works">
  <div class="l-head"><p class="d-eyebrow">How it Works</p><h2>Three steps, every day</h2><p class="muted">The same small routine that gives Miáo its tagline.</p></div>
  <ol class="l-steps">
  @foreach($steps as $k => [$title, $text])
    <li><span class="l-no">{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $title }}</h3><p class="muted">{{ $text }}</p></li>
  @endforeach
  </ol>
</section>

<section class="l-sec l-about" id="about">
  <div class="l-about-in">
    <img src="{{ asset('img/mascot.png') }}" alt="">
    <div>
      <p class="d-eyebrow">About</p>
      <h2>A calm task manager for students</h2>
      <p class="muted">Miáo helps students turn work that feels too big into clear, small steps, so they know what to do today and how far they have come.</p>
      <dl class="l-facts">
        <div><dt>Made for</dt><dd>Pemrograman Internet, Universitas Udayana</dd></div>
        <div><dt>Made by</dt><dd>Ni Putu Ayu Sundari &amp; Adek Dwi Ardhiyani P. P</dd></div>
        <div><dt>Built with</dt><dd>Laravel, MySQL, and plain CSS</dd></div>
      </dl>
      <a class="btn" href="{{ route('register') }}">Start for free</a>
    </div>
  </div>
</section>
</main>

<footer class="l-foot">© {{ date('Y') }} Miáo · Write it. Break it down. Stay focused.</footer>

<script>
(() => {
  const links = [...document.querySelectorAll('.nav ul a')];
  const mark = id => links.forEach(a => a.classList.toggle('on', a.getAttribute('href') === '#' + id));
  const io = new IntersectionObserver(es => es.forEach(e => e.isIntersecting && mark(e.target.id)), { rootMargin: '-45% 0px -50% 0px' });
  document.querySelectorAll('main section[id]').forEach(s => io.observe(s));
  mark('home');
})();
</script>
</body></html>
