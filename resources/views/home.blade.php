@extends('layouts.app')
@php $c = config('contest'); @endphp

@section('body')
<header class="nav">
    <div class="wrap nav-in">
        <a href="#top" class="brand">जन-उमंग <span>Video Contest</span></a>
    </div>
</header>

<main id="top">
    {{-- HERO --}}
    <section class="hero">
        <div class="wrap">
            <div class="hero-grid">
                <div class="hero-text">
                    <h1>{{ $c['tagline_hi'] }}</h1>
                    {{-- <p class="hero-hi">जन-उमंग<br>VIDEO CONTEST</p> --}}
                    <p class="hero-en">{{ $c['tagline_en'] }}</p>
                    <p class="hero-lead">{{ $c['lead_hi'] }}</p>
                    <div class="hero-cta">
                        <button class="btn btn-primary" data-open-apply>Apply Now</button>
                        <a class="btn btn-outline" href="#themes">View Themes</a>
                    </div>
                </div>

                <div class="hero-photo">
                    <figure>
                        <img src="{{ asset('images/umang-singhar.jpg') }}" alt="श्री उमंग सिंघार" width="800" height="1000" fetchpriority="high">
                        <figcaption><b>श्री उमंग सिंघार</b><span>नेता प्रतिपक्ष</span></figcaption>
                    </figure>
                </div>
            </div>

            <div class="stats">
                @foreach($c['stats'] as [$n, $en, $hi])
                    <div class="stat"><b>{{ $n }}</b><span>{{ $en }}</span><small>{{ $hi }}</small></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ABOUT --}}
    <section id="about" class="sec">
        <div class="wrap">
            <h2>About the Campaign <small>अभियान के बारे में</small></h2>
            <div class="about-grid">
                <div class="prose">
                    @foreach(explode("\n", $c['about']) as $p)<p>{{ $p }}</p>@endforeach
                </div>
                <div class="card">
                    <h3>Campaign at a Glance <small>एक नजर में</small></h3>
                    <dl class="dl">
                        @foreach($c['glance'] as [$k, $v])<dt>{{ $k }}</dt><dd>{{ $v }}</dd>@endforeach
                    </dl>
                </div>
            </div>

            <h3 class="mt">Campaign Objectives <small>मुख्य उद्देश्य</small></h3>
            <div class="grid g3">
                @foreach($c['objectives'] as $i => [$t, $d])
                    <div class="card"><span class="num">{{ $i + 1 }}</span><h4>{{ $t }}</h4><p>{{ $d }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- THEMES & FORMATS --}}
    <section id="themes" class="sec alt">
        <div class="wrap">
            <h2>Choose Your Theme <small>वीडियो के लिए 9 विषय</small></h2>
            <ol class="themes">
                @foreach($c['themes'] as $i => [$hi, $en])
                    <li><span class="num">{{ $i + 1 }}</span><div><b>{{ $hi }}</b><small>{{ $en }}</small></div></li>
                @endforeach
            </ol>

            <h3 class="mt">Participation Formats <small>वीडियो के 5 फॉर्मेट</small></h3>
            <div class="formats">
                @foreach($c['formats'] as [$ic, $en, $hi])
                    <div class="fmt"><i>{{ $ic }}</i><b>{{ $en }}</b><small>{{ $hi }}</small></div>
                @endforeach
            </div>

            <h3 class="mt">Content Ideas <small>कंटेंट आइडियाज़ (सुझाव)</small></h3>
            <div class="table">
                @foreach($c['ideas'] as [$f, $d])
                    <div class="row"><b>{{ $f }}</b><span>{{ $d }}</span></div>
                @endforeach
            </div>
            <p class="note">{{ $c['ideas_note'] }}</p>
        </div>
    </section>

    {{-- REWARDS --}}
    <section id="rewards" class="sec rewards">
        <div class="wrap">
            <h2>Exciting Rewards <small>आकर्षक पुरस्कार</small></h2>
            <div class="grid g2">
                @foreach($c['rewards'] as [$who, $big, $sub])
                    <div class="reward"><span>{{ $who }}</span><b>{{ $big }}</b><small>{{ $sub }}</small></div>
                @endforeach
            </div>
            <p class="note light">{{ $c['rewards_note'] }}</p>
        </div>
    </section>

    {{-- PARTICIPATE --}}
    <section id="participate" class="sec">
        <div class="wrap">
            <h2>How to Participate <small>भाग कैसे लें?</small></h2>
            <div class="grid g3">
                @foreach($c['steps'] as $i => [$t, $d])
                    <div class="card step"><span class="num">{{ sprintf('%02d', $i + 1) }}</span><h4>{{ $t }}</h4><p>{{ $d }}</p></div>
                @endforeach
            </div>

            <div class="banner">
                <b>{{ $c['last_date'] }}</b>
                <p>{{ $c['cta_line'] }}</p>
                <button class="btn btn-primary" data-open-apply>Apply Now</button>
            </div>
        </div>
    </section>

    {{-- RULES & BENEFITS --}}
    <section id="rules" class="sec">
        <div class="wrap">
            <h2>Contest Rules <small>प्रतियोगिता के नियम</small></h2>
            <ul class="checks">@foreach($c['rules'] as $r)<li>{{ $r }}</li>@endforeach</ul>

            <h3 class="mt">Content Guidelines <small>कंटेंट गाइडलाइन (सुझाव)</small></h3>
            <ul class="checks">@foreach($c['guidelines'] as $r)<li>{{ $r }}</li>@endforeach</ul>
        </div>
    </section>

    {{-- POSTERS --}}
    <section id="posters" class="sec alt">
        <div class="wrap">
            <h2>Poster Content <small>पोस्टर कंटेंट</small></h2>
            <div class="tabs" role="tablist">
                <button class="tab active" data-tab="p-hi" role="tab">Hindi</button>
                <button class="tab" data-tab="p-en" role="tab">English</button>
            </div>

            @php $hi = $c['poster_hi']; $en = $c['poster_en']; @endphp
            <article class="poster" id="p-hi">
                <h3>{{ $hi['title'] }}</h3><p class="ptag">{{ $hi['tagline'] }}</p><p>{{ $hi['intro'] }}</p>
                <h4>{{ $hi['themes_h'] }}</h4>
                <ol>@foreach($c['themes'] as [$t, $e])<li>{{ $t }}</li>@endforeach</ol>
                <h4>{{ $hi['formats_h'] }}</h4><p>{{ $hi['formats'] }}</p>
                <h4>{{ $hi['rewards_h'] }}</h4><ul>@foreach($hi['rewards'] as $r)<li>{{ $r }}</li>@endforeach</ul>
                <h4>{{ $hi['how_h'] }}</h4><ol>@foreach($hi['how'] as $r)<li>{{ $r }}</li>@endforeach</ol>
                <p>{{ $hi['select'] }}</p><p><b>{{ $hi['last'] }}</b></p><p>{{ $hi['closing'] }}</p>
                <button class="btn btn-primary" data-open-apply>Apply Now</button>
            </article>

            <article class="poster" id="p-en" hidden lang="en">
                <h3>{{ $en['title'] }}</h3><p class="ptag">{{ $en['tagline'] }}</p><p>{{ $en['intro'] }}</p>
                <h4>{{ $en['themes_h'] }}</h4>
                <ol>@foreach($en['themes'] as $t)<li>{{ $t }}</li>@endforeach</ol>
                <h4>{{ $en['formats_h'] }}</h4><p>{{ $en['formats'] }}</p>
                <h4>{{ $en['rewards_h'] }}</h4><ul>@foreach($en['rewards'] as $r)<li>{{ $r }}</li>@endforeach</ul>
                <h4>{{ $en['how_h'] }}</h4><ol>@foreach($en['how'] as $r)<li>{{ $r }}</li>@endforeach</ol>
                <p>{{ $en['select'] }}</p><p><b>{{ $en['last'] }}</b></p><p>{{ $en['closing'] }}</p>
                <button class="btn btn-primary" data-open-apply>Apply Now</button>
            </article>

        </div>
    </section>
</main>

<button class="fab" data-open-apply aria-label="Apply Now">🎬 Apply Now</button>

@include('partials.apply-modal')
@endsection
