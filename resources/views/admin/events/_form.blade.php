@php
    $selectedSpeakers = (array) old('speakers', $event->exists ? $event->speakers->pluck('id')->all() : []);
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="admin-form-card">
            <div class="iit-form-section-title" style="margin-top:0;">Informations</div>

            <div class="row">
                <div class="col-md-8">
                    <div class="iit-form-group">
                        <label for="title">Titre de l'événement <span style="color:#b3261e;">*</span></label>
                        <input type="text" id="title" name="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $event->title) }}" required>
                        @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="iit-form-group">
                        <label for="category_id">Catégorie</label>
                        <select name="category_id" id="category_id"
                            class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">Sans catégorie</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (string) old('category_id', $event->category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="iit-form-group">
                        <label for="slug">Lien (slug)</label>
                        <input type="text" id="slug" name="slug"
                            class="form-control @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $event->slug) }}" placeholder="mon-lien">
                        @error('slug')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="iit-form-group">
                        <label for="organizer">Organisateur</label>
                        <input type="text" id="organizer" name="organizer"
                            class="form-control @error('organizer') is-invalid @enderror"
                            value="{{ old('organizer', $event->organizer) }}"
                            placeholder="{{ config('iit.institute') }}">
                        @error('organizer')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="iit-form-group">
                        <label for="excerpt">Résumé</label>
                        <textarea id="excerpt" name="excerpt" rows="2"
                            class="form-control @error('excerpt') is-invalid @enderror"
                            placeholder="Résumé">{{ old('excerpt', $event->excerpt) }}</textarea>
                        @error('excerpt')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="iit-form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="9"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Description">{{ old('description', $event->description) }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="iit-form-section-title">Dates et lieu</div>

            <div class="row">
                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="start_date">Début <span style="color:#b3261e;">*</span></label>
                        <input type="datetime-local" id="start_date" name="start_date"
                            class="form-control @error('start_date') is-invalid @enderror"
                            value="{{ old('start_date', $event->start_date?->format('Y-m-d\TH:i')) }}" required>
                        @error('start_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="end_date">Fin</label>
                        <input type="datetime-local" id="end_date" name="end_date"
                            class="form-control @error('end_date') is-invalid @enderror"
                            value="{{ old('end_date', $event->end_date?->format('Y-m-d\TH:i')) }}">
                        @error('end_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="location">Lieu <span style="color:#b3261e;">*</span></label>
                        <input type="text" id="location" name="location"
                            class="form-control @error('location') is-invalid @enderror"
                            value="{{ old('location', $event->location) }}" placeholder="Amphithéâtre IIT" required>
                        @error('location')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="address">Adresse</label>
                        <input type="text" id="address" name="address"
                            class="form-control @error('address') is-invalid @enderror"
                            value="{{ old('address', $event->address) }}" placeholder="Route Mharza">
                        @error('address')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="iit-form-group">
                        <label for="city">Ville <span style="color:#b3261e;">*</span></label>
                        <input type="text" id="city" name="city"
                            class="form-control @error('city') is-invalid @enderror"
                            value="{{ old('city', $event->city ?? 'Sfax') }}" required>
                        @error('city')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="iit-form-group">
                        <label for="capacity">Capacité <span style="color:#b3261e;">*</span></label>
                        <input type="number" id="capacity" name="capacity" min="1" max="100000"
                            class="form-control @error('capacity') is-invalid @enderror"
                            value="{{ old('capacity', $event->capacity ?? 100) }}" required>
                        @error('capacity')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="iit-form-group">
                        <label for="price">Tarif (DT) <span style="color:#b3261e;">*</span></label>
                        <input type="number" id="price" name="price" min="0" max="99999" step="0.01"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price', $event->price ?? 0) }}" required>
                        <span class="iit-help">0 pour un événement gratuit.</span>
                        @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="iit-form-section-title">Organisation</div>

            <div class="row">
                <div class="{{ auth()->user()->isAdmin() ? 'col-md-4' : 'col-md-6' }}">
                    <div class="iit-form-group">
                        <label for="salle_id">Salle</label>
                        <select name="salle_id" id="salle_id"
                            class="form-control @error('salle_id') is-invalid @enderror">
                            <option value="">Aucune salle</option>
                            @foreach ($salles as $salle)
                                <option value="{{ $salle->id }}"
                                    {{ (string) old('salle_id', $event->salle_id) === (string) $salle->id ? 'selected' : '' }}>
                                    {{ $salle->nom }} ({{ $salle->capacite }} places)
                                </option>
                            @endforeach
                        </select>
                        <span class="iit-help">La salle fixe la capacité.</span>
                        @error('salle_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                @if (auth()->user()->isAdmin())
                    <div class="col-md-4">
                        <div class="iit-form-group">
                            <label for="organisateur_id">Organisateur du compte</label>
                            <select name="organisateur_id" id="organisateur_id"
                                class="form-control @error('organisateur_id') is-invalid @enderror">
                                <option value="">Non défini</option>
                                @foreach ($organisateurs as $organisateur)
                                    <option value="{{ $organisateur->id }}"
                                        {{ (string) old('organisateur_id', $event->organisateur_id) === (string) $organisateur->id ? 'selected' : '' }}>
                                        {{ $organisateur->nom_complet }} — {{ $organisateur->role_label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('organisateur_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="iit-form-group">
                            <label for="superviseur_id">Superviseur</label>
                            <select name="superviseur_id" id="superviseur_id"
                                class="form-control @error('superviseur_id') is-invalid @enderror">
                                <option value="">Non défini</option>
                                @foreach ($superviseurs as $superviseur)
                                    <option value="{{ $superviseur->id }}"
                                        {{ (string) old('superviseur_id', $event->superviseur_id) === (string) $superviseur->id ? 'selected' : '' }}>
                                        {{ $superviseur->nom_complet }}
                                    </option>
                                @endforeach
                            </select>
                            @error('superviseur_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                @else
                    <div class="col-md-6">
                        <div class="iit-form-group">
                            <label>Organisateur</label>
                            <input type="text" class="form-control" value="{{ auth()->user()->nom_complet }}" disabled>
                        </div>
                    </div>
                @endif
            </div>

            <div class="iit-form-section-title">Intervenants</div>

            <div class="row">
                @forelse ($speakers as $speaker)
                    <div class="col-md-6">
                        <div class="admin-check">
                            <input type="checkbox" id="speaker-{{ $speaker->id }}" name="speakers[]"
                                value="{{ $speaker->id }}"
                                {{ in_array($speaker->id, array_map('intval', $selectedSpeakers), true) ? 'checked' : '' }}>
                            <label for="speaker-{{ $speaker->id }}" style="font-weight:500;margin:0;">
                                {{ $speaker->name }}
                                @if ($speaker->role)
                                    <span class="iit-small iit-muted">— {{ $speaker->role }}</span>
                                @endif
                            </label>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="iit-muted iit-small" style="margin:0;">
                            Aucun intervenant enregistré.
                        </p>
                    </div>
                @endforelse
            </div>
            @error('speakers')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-form-card">
            <div class="iit-form-section-title" style="margin-top:0;">Publication</div>

            <div class="iit-form-group">
                <label for="status">Statut <span style="color:#b3261e;">*</span></label>
                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                    @foreach (\App\Models\Event::STATUSES as $value => $label)
                        <option value="{{ $value }}" {{ old('status', $event->status ?? 'published') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="admin-check">
                <input type="checkbox" id="is_featured" name="is_featured" value="1"
                    {{ old('is_featured', $event->is_featured ?? false) ? 'checked' : '' }}>
                <label for="is_featured" style="font-weight:500;margin:0;">Mettre en avant</label>
            </div>

            <div class="admin-check">
                <input type="checkbox" id="registration_open" name="registration_open" value="1"
                    {{ old('registration_open', $event->registration_open ?? true) ? 'checked' : '' }}>
                <label for="registration_open" style="font-weight:500;margin:0;">Inscriptions ouvertes</label>
            </div>

            <div class="admin-check">
                <input type="checkbox" id="is_free" name="is_free" value="1"
                    {{ old('is_free', $event->is_free ?? true) ? 'checked' : '' }}>
                <label for="is_free" style="font-weight:500;margin:0;">Événement gratuit</label>
            </div>

            <div class="iit-divider"></div>

            <div class="iit-form-section-title">Image de couverture</div>

            @if ($event->image)
                <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                    style="width:100%;height:150px;object-fit:cover;border-radius:8px;margin-bottom:12px;">
                <div class="admin-check">
                    <input type="checkbox" id="remove_image" name="remove_image" value="1">
                    <label for="remove_image" style="font-weight:500;margin:0;">Supprimer l'image actuelle</label>
                </div>
            @endif

            <div class="iit-form-group">
                <label for="image_file">{{ $event->image ? 'Remplacer l\'image' : 'Ajouter une image' }}</label>
                <input type="file" id="image_file" name="image_file"
                    class="form-control @error('image_file') is-invalid @enderror"
                    accept="image/jpeg,image/png,image/webp">
                <span class="iit-help">JPG, PNG ou WEBP — 4 Mo maximum.</span>
                @error('image_file')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            @if ($event->exists)
                <div class="iit-divider"></div>
                <a href="{{ route('events.show', $event) }}" target="_blank" rel="noopener" class="iit-link iit-small">
                    <i class="fa fa-external-link"></i> Voir la page publique
                </a>
            @endif
        </div>
    </div>
</div>
