@if (session('success') || session('error') || $errors->any())
    <div class="iit-flash-wrap">
        @if (session('success'))
            <div class="iit-flash iit-flash-success" role="alert">
                <i class="fa fa-check-circle"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="iit-flash-close" aria-label="Fermer">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="iit-flash iit-flash-error" role="alert">
                <i class="fa fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="iit-flash-close" aria-label="Fermer">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="iit-flash iit-flash-error" role="alert">
                <i class="fa fa-exclamation-triangle"></i>
                <span>
                    Corrigez {{ $errors->count() > 1 ? 'les erreurs suivantes' : 'l\'erreur suivante' }} :
                    <ul class="iit-flash-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </span>
                <button type="button" class="iit-flash-close" aria-label="Fermer">&times;</button>
            </div>
        @endif
    </div>
@endif
