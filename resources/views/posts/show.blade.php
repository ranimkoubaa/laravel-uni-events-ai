@extends('layouts.app')

@section('title', $post->title.' - IIT Events')
@section('meta_description', $post->excerpt ?? Str::limit(strip_tags($post->content), 155))

@section('content')
    @include('layouts.partials.breadcrumb', [
        'title' => 'Actualité',
        'parentTitle' => 'Actualités',
        'parentUrl' => route('posts.index'),
        'current' => Str::limit($post->title, 50),
    ])

    <section class="iit-section">
        <div class="container">
            <div class="row">

                <div class="col-lg-8">

                    <div class="iit-detail-hero set-bg" data-setbg="{{ $post->image_url }}" style="height:340px;">
                        <div class="iit-detail-hero-overlay"></div>
                        <div class="iit-detail-hero-content">
                            <span class="iit-tag">{{ $post->category }}</span>
                        </div>
                    </div>

                    <div class="iit-content-card">
                        <h1 style="font-size:34px;font-weight:700;line-height:1.3;margin-bottom:16px;">
                            {{ $post->title }}

                        </h1>

                        <div class="iit-post-meta" style="margin-bottom:24px;">
                            <i class="fa fa-clock-o"></i> {{ $post->published_label }}

                            @if($post->author)
                                &nbsp;&nbsp;<i class="fa fa-user"></i> {{ $post->author->name }}

                            @endif
                        </div>

                        @if($post->excerpt)
                            <p style="font-size:18px;font-weight:500;color:#233454;line-height:1.8;border-left:4px solid #b3261e;padding-left:18px;margin-bottom:26px;">
                                {{ $post->excerpt }}

                            </p>
                        @endif

                        <div class="iit-prose">
                            {!! nl2br(e($post->content)) !!}

                        </div>

                        @if($post->event)
                            <div class="iit-cta" style="margin-top:40px;">
                                <div>
                                    <h3 style="font-size:22px;">{{ $post->event->title }}</h3>
                                    <p>{{ $post->event->date_label }} — {{ $post->event->location }}</p>
                                </div>
                                <a href="{{ route('events.show', $post->event) }}" class="iit-btn-white">
                                    Voir l'événement
                                </a>
                            </div>
                        @endif
                    </div>

                </div>

                <div class="col-lg-4">
                    <div class="iit-info-card">
                        <h4>Détails de l'actualité</h4>
                        <ul class="iit-info-list">
                            <li>
                                <i class="fa fa-tag"></i>
                                <div><strong>Catégorie</strong>{{ $post->category }}</div>
                            </li>
                            <li>
                                <i class="fa fa-calendar"></i>
                                <div><strong>Publié le</strong>{{ $post->published_label }}</div>
                            </li>
                            @if($post->author)
                                <li>
                                    <i class="fa fa-user"></i>
                                    <div><strong>Auteur</strong>{{ $post->author->name }}</div>
                                </li>
                            @endif
                        </ul>

                        <div class="iit-divider"></div>

                        <p class="iit-small iit-muted">Partager cette actualité</p>
                        <div class="iit-social-lg">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('posts.show', $post)) }}"
                                target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('posts.show', $post)) }}&text={{ urlencode($post->title) }}"
                                target="_blank" rel="noopener" aria-label="X"><i class="fa fa-twitter"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('posts.show', $post)) }}"
                                target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                        </div>
                    </div>

                    <div class="iit-info-card">
                        <h4>Newsletter</h4>
                        <p class="iit-small iit-muted">
                            Recevez les actualités de l'IIT par e-mail.
                        </p>
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="iit-form">
                            @csrf
                            <div class="iit-form-group">
                                <input type="email" name="email" class="form-control"
                                    placeholder="Votre adresse e-mail" required>
                            </div>
                            <button type="submit" class="primary-btn iit-btn-block">S'abonner</button>
                        </form>
                    </div>
                </div>

            </div>

            @if($relatedPosts->isNotEmpty())
                <div class="iit-divider" style="margin:50px 0 40px;"></div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="iit-section-title">
                            <h2>À lire également</h2>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @foreach($relatedPosts as $related)
                        <div class="col-lg-4 col-md-6">
                            <article class="iit-post-card">
                                <a href="{{ route('posts.show', $related) }}"
                                    class="post-photo set-bg"
                                    data-setbg="{{ $related->image_url }}"></a>
                                <div class="post-body">
                                    <span class="iit-tag">{{ $related->category }}</span>
                                    <h4><a href="{{ route('posts.show', $related) }}">{{ $related->title }}</a></h4>
                                    <div class="iit-post-meta">
                                        <i class="fa fa-clock-o"></i> {{ $related->published_label }}

                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>
@endsection
