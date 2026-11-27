@extends('layouts.app')

@section('title', 'Actualités - IIT Events')
@section('meta_description', 'Actualités de l\'IIT Sfax : annonces et vie étudiante.')

@section('content')
    @include('layouts.partials.breadcrumb', ['title' => 'Actualités', 'current' => 'Toutes les actualités'])

    <section class="iit-section">
        <div class="container">

            <div class="row align-items-end">
                <div class="col-lg-7">
                    <div class="iit-section-title">
                        <h2>Les actualités</h2>
                        <p>Les dernières nouvelles de l'IIT.</p>
                    </div>
                </div>

                <div class="col-lg-5">
                    <form action="{{ route('posts.index') }}" method="GET" class="iit-filter-bar" style="margin-bottom:30px;">
                        <div class="d-flex" style="gap:10px;">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                placeholder="Rechercher une actualité...">
                            <button type="submit" class="primary-btn" style="padding:11px 22px;">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="iit-filter-bar">
                <div class="iit-tabs" style="flex-wrap:wrap;">
                    <a href="{{ route('posts.index', request()->except('category', 'page')) }}"
                        class="{{ ! request('category') ? 'active' : '' }}">
                        Toutes
                    </a>

                    @foreach($categories as $category)
                        <a href="{{ route('posts.index', array_merge(request()->except('category', 'page'), ['category' => $category])) }}"
                            class="{{ request('category') === $category ? 'active' : '' }}">
                            {{ $category }}

                        </a>
                    @endforeach
                </div>

                @if(request()->filled('q') || request()->filled('category'))
                    <a href="{{ route('posts.index') }}" class="iit-link iit-small float-right">
                        <i class="fa fa-times"></i> Réinitialiser
                    </a>
                @endif
            </div>

            @if($posts->isNotEmpty())

                @php($showFeatured = $posts->currentPage() === 1 && ! request()->filled('q') && ! request()->filled('category'))

                @if($showFeatured && $featuredPost)
                    <a href="{{ route('posts.show', $featuredPost) }}"
                        class="iit-featured-post set-bg"
                        data-setbg="{{ $featuredPost->image_url }}">
                        <span class="featured-overlay"></span>
                        <span class="featured-body">
                            <span class="iit-tag">{{ $featuredPost->category }}</span>
                            <h3>{{ $featuredPost->title }}</h3>
                            <span class="iit-post-meta" style="color:rgba(255,255,255,.85);">
                                <i class="fa fa-clock-o"></i> {{ $featuredPost->published_label }}

                            </span>
                        </span>
                    </a>
                @endif

                <div class="row">
                    @foreach($showFeatured ? $posts->skip(1) : $posts as $post)
                        <div class="col-lg-4 col-md-6">
                            <article class="iit-post-card">
                                <a href="{{ route('posts.show', $post) }}"
                                    class="post-photo set-bg"
                                    data-setbg="{{ $post->image_url }}"></a>

                                <div class="post-body">
                                    <span class="iit-tag">{{ $post->category }}</span>

                                    <h4>
                                        <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                    </h4>

                                    <p>{{ Str::limit($post->excerpt ?: strip_tags($post->content), 120) }}</p>

                                    <div class="iit-post-meta">
                                        <i class="fa fa-clock-o"></i> {{ $post->published_label }}

                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="iit-pagination">
                    {{ $posts->links() }}

                </div>
            @else
                <div class="iit-empty">
                    <i class="fa fa-newspaper-o"></i>
                    <h4>Aucune actualité trouvée</h4>
                    <p>Essayez une autre recherche.</p>
                    <a href="{{ route('posts.index') }}" class="primary-btn" style="margin-top:15px;">Toutes les actualités</a>
                </div>
            @endif

        </div>
    </section>
@endsection
