@if ($organizerRequest->isPending())
    <div class="organizer-request-actions">
        <form action="{{ route('admin.organizer-requests.approve', $organizerRequest) }}" method="POST"
            data-confirm="Accepter la demande de {{ $organizerRequest->user?->nom_complet }} ? Le compte deviendra Organisateur.">
            @csrf
            @method('PATCH')
            <button type="submit" class="admin-mini-btn accept">
                <i class="fa fa-check"></i> Accepter
            </button>
        </form>

        <form action="{{ route('admin.organizer-requests.reject', $organizerRequest) }}" method="POST"
            data-confirm="Refuser la demande de {{ $organizerRequest->user?->nom_complet }} ?">
            @csrf
            @method('PATCH')
            <button type="submit" class="admin-mini-btn reject">
                <i class="fa fa-times"></i> Refuser
            </button>
        </form>
    </div>
@else
    <div class="iit-small iit-muted">
        @if ($organizerRequest->reviewer)
            Traitée par {{ $organizerRequest->reviewer->nom_complet }}<br>
        @endif

        @if ($organizerRequest->reviewed_at)
            {{ $organizerRequest->reviewed_at->format('d/m/Y H:i') }}
        @else
            —
        @endif
    </div>
@endif
