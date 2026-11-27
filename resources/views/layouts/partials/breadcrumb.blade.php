<section class="iit-breadcrumb">
    <div class="container">
        <div class="breadcrumb-text">
            <h2>{{ $title }}</h2>
            <div class="bt-option">
                <a href="{{ route('home') }}">Accueil</a>
                @isset($parentTitle)
                    @isset($parentUrl)
                        <a href="{{ $parentUrl }}">{{ $parentTitle }}</a>
                    @else
                        <a href="#">{{ $parentTitle }}</a>
                    @endisset
                @endisset
                <span>{{ $current ?? $title }}</span>
            </div>
        </div>
    </div>
</section>
