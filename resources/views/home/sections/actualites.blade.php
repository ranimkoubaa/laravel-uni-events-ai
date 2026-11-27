<!-- Latest Events Section Begin -->
<section class="latest-blog spad">
    <div class="container">

        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Actualités de l'IIT</h2>
                    <p>Les dernières actualités de l'IIT.</p>
                </div>
            </div>
        </div>

        @if($latestPosts->isNotEmpty())
            <div class="row">

                @php($firstPost = $latestPosts->first())

                <!-- Actualité principale -->
                <div class="col-lg-6">
                    <div class="latest-item set-bg large-item"
                        data-setbg="{{ $firstPost->image_url }}">

                        <div class="li-tag">{{ $firstPost->category }}</div>

                        <div class="li-text">
                            <h4>
                                <a href="{{ route('posts.show', $firstPost) }}">
                                    {{ $firstPost->title }}

                                </a>
                            </h4>

                            <span>
                                <i class="fa fa-clock-o"></i>
                                {{ $firstPost->published_label }}

                            </span>
                        </div>
                    </div>
                </div>

                <!-- Autres actualités -->
                <div class="col-lg-6">
                    @foreach($latestPosts->skip(1)->take(2) as $post)
                        <div class="latest-item set-bg"
                            data-setbg="{{ $post->image_url }}">

                            <div class="li-tag">{{ $post->category }}</div>

                            <div class="li-text">
                                <h5>
                                    <a href="{{ route('posts.show', $post) }}">
                                        {{ $post->title }}

                                    </a>
                                </h5>

                                <span>
                                    <i class="fa fa-clock-o"></i>
                                    {{ $post->published_label }}

                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="iit-empty">
                <i class="fa fa-newspaper-o"></i>
                <h4>Aucune actualité</h4>
                <p>Les actualités arrivent ici.</p>
            </div>
        @endif

        <div class="text-center" style="padding-top:35px;">
            <a href="{{ route('posts.index') }}" class="primary-btn">Toutes les actualités</a>
        </div>
    </div>
</section>
<!-- Latest Events Section End -->
