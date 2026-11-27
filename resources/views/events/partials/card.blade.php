<a href="{{ route('events.show', $event) }}"
    class="iit-event-card set-bg {{ $event->isPast() ? 'is-past' : '' }}"
    data-setbg="{{ $event->image_url }}">

    <div class="event-card-overlay"></div>

    <div class="event-card-body">
        <div class="event-card-meta">
            <i class="fa fa-calendar"></i>{{ $event->date_label }}
        </div>

        <h4>{{ $event->title }}</h4>

        <div class="event-card-meta">
            <i class="fa fa-map-marker"></i>{{ $event->location }}
        </div>
    </div>
</a>
