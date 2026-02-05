@extends('layouts.app')

@section('title', 'AltApp Portfolio')

@section('hero')
    <p class="eyebrow">Laravel Developer & Product Designer</p>
    <h1>Building delightful digital products for ambitious teams.</h1>
    <p class="lead">
        I help startups and enterprises design, launch, and scale web platforms with Laravel,
        Livewire, and thoughtful user experiences.
    </p>
    <div class="hero__actions">
        <a class="button" href="#work">View Work</a>
        <a class="button button--ghost" href="#contact">Book a Call</a>
    </div>
    <div class="hero__stats">
        <div>
            <h2>8+</h2>
            <p>Years building Laravel apps</p>
        </div>
        <div>
            <h2>32</h2>
            <p>Products shipped</p>
        </div>
        <div>
            <h2>12</h2>
            <p>Teams coached</p>
        </div>
    </div>
@endsection

@section('content')
    <section class="section" id="work">
        <div class="section__header">
            <h2>Selected Projects</h2>
            <p>Case studies that show how I blend strategy, design, and engineering.</p>
        </div>
        <div class="project-grid">
            @foreach ($projects as $project)
                <article class="card">
                    <div>
                        <h3>{{ $project['title'] }}</h3>
                        <p>{{ $project['summary'] }}</p>
                        <ul class="tag-list">
                            @foreach ($project['stack'] as $stack)
                                <li>{{ $stack }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <a class="card__link" href="{{ $project['link'] }}">View project</a>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section section--alt" id="about">
        <div class="about">
            <div>
                <h2>About Me</h2>
                <p>
                    I'm a Laravel specialist focused on translating ambitious ideas into reliable platforms.
                    My process combines product discovery, rapid prototyping, and iterative delivery.
                </p>
                <p>
                    When I'm not coding, you'll find me mentoring teams, reviewing UX flows, or sharing
                    Laravel best practices.
                </p>
            </div>
            <div class="skill-card">
                <h3>Core Skills</h3>
                <ul>
                    @foreach ($skills as $skill)
                        <li>{{ $skill }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section__header">
            <h2>Services</h2>
            <p>End-to-end support for your next digital launch.</p>
        </div>
        <div class="service-grid">
            <div class="service">
                <h3>Product Strategy</h3>
                <p>Workshops, roadmaps, and MVP planning to align stakeholders and scope.</p>
            </div>
            <div class="service">
                <h3>Laravel Engineering</h3>
                <p>API development, Livewire interfaces, testing, and performance tuning.</p>
            </div>
            <div class="service">
                <h3>Design Systems</h3>
                <p>Component libraries and UX patterns that keep teams moving fast.</p>
            </div>
        </div>
    </section>
@endsection
