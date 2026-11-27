<div class="row">
    <div class="col-lg-8">
        <div class="admin-form-card">
            <div class="iit-form-section-title" style="margin-top:0;">Formule</div>

            <div class="row">
                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="name">Nom <span style="color:#b3261e;">*</span></label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $ticket->name) }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="slug">Lien (slug)</label>
                        <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $ticket->slug) }}" placeholder="mon-lien">
                        @error('slug')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="iit-form-group">
                        <label for="price">Prix (DT) <span style="color:#b3261e;">*</span></label>
                        <input type="number" id="price" name="price" step="0.01" min="0"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price', $ticket->price ?? 0) }}" required>
                        @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="iit-form-group">
                        <label for="max_people">Participants max. <span style="color:#b3261e;">*</span></label>
                        <input type="number" id="max_people" name="max_people" min="1" max="100"
                            class="form-control @error('max_people') is-invalid @enderror"
                            value="{{ old('max_people', $ticket->max_people ?? 1) }}" required>
                        @error('max_people')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="iit-form-group">
                        <label for="sort_order">Ordre d'affichage</label>
                        <input type="number" id="sort_order" name="sort_order" min="0" max="999"
                            class="form-control @error('sort_order') is-invalid @enderror"
                            value="{{ old('sort_order', $ticket->sort_order ?? 0) }}">
                        @error('sort_order')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="iit-form-group">
                        <label for="description">Description</label>
                        <input type="text" id="description" name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            value="{{ old('description', $ticket->description) }}"
                            placeholder="Description">
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="iit-form-group">
                        <label for="features">Avantages (un par ligne)</label>
                        <textarea id="features" name="features" rows="5"
                            class="form-control @error('features') is-invalid @enderror"
                            placeholder="Accès aux conférences&#10;Pause déjeuner&#10;Kit participant">{{ old('features', is_array($ticket->features) ? implode("\n", $ticket->features) : '') }}</textarea>
                        @error('features')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-form-card">
            <div class="iit-form-section-title" style="margin-top:0;">Publication</div>

            <div class="admin-check">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                    {{ old('is_active', $ticket->is_active) ? 'checked' : '' }}>
                <label for="is_active" style="font-weight:500;margin:0;">Formule active</label>
            </div>

            <div class="admin-check">
                <input type="checkbox" id="is_featured" name="is_featured" value="1"
                    {{ old('is_featured', $ticket->is_featured) ? 'checked' : '' }}>
                <label for="is_featured" style="font-weight:500;margin:0;">Mettre en avant sur les tarifs</label>
            </div>
        </div>
    </div>
</div>
