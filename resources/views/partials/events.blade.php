{{-- Events Section --}}
<section class="events" id="events">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Upcoming Events</h2>
            <p class="section-subtitle">Featured Concerts & Shows</p>
            {{-- <p class="section-note">Click on Sonu Nigam poster to receive notifications</p> --}}
        </div>

        <div class="events-grid">

            @forelse($shows as $show)
                <div class="event-card">
                    @if($show->redirect && $show->redirect_url)
                        {{-- External ticketing link --}}
                        <a href="{{ $show->redirect_url }}" target="_blank" class="event-link">
                    @else
                        {{-- Internal show detail page --}}
                        <a href="{{ route('contactus', $show->id) }}" class="event-link">
                    @endif

                        <div class="event-image-wrapper">
                            <img
                                src="{{ $show->featured_image ? asset('storage/' . $show->featured_image) : asset('assets/images/placeholder.jpg') }}"
                                alt="{{ $show->title }}"
                                loading="lazy"
                            >
                            <div class="event-overlay">
                                <span class="event-action">
                                    @if($show->redirect && $show->redirect_url)
                                        Book Now
                                    @else
                                        Contact Us
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="event-info">
                            <h3 class="event-title">{{ $show->title }}</h3>
                            <p class="event-date">
                                <i class="far fa-calendar"></i>
                                {{ \Carbon\Carbon::parse($show->start_date)->format('l, F j, Y') }}
                            </p>
                            @if($show->venue)
                                <p class="event-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ strtoupper($show->venue->name) }}
                                    @if($show->venue->city)
                                        , {{ $show->venue->city }}
                                    @endif
                                </p>
                            @endif
                        </div>

                    </a>
                </div>
            @empty
                <div class="no-events">
                    <p>No upcoming events at this time. Check back soon!</p>
                </div>
            @endforelse

        </div>
    </div>
</section>
