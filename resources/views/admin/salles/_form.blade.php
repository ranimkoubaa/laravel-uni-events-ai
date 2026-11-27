<div class="admin-form-card">
    <div class="iit-form-section-title" style="margin-top:0;">Salle</div>

    <div class="row">
        <div class="col-md-6">
            <div class="iit-form-group">
                <label for="nom">Nom <span style="color:#b3261e;">*</span></label>
                <input type="text" id="nom" name="nom" class="form-control @error('nom') is-invalid @enderror"
                    value="{{ old('nom', $salle->nom) }}" placeholder="Amphithéâtre IIT" required>
                @error('nom')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="col-md-3">
            <div class="iit-form-group">
                <label for="capacite">Capacité <span style="color:#b3261e;">*</span></label>
                <input type="number" id="capacite" name="capacite" min="0" max="100000"
                    class="form-control @error('capacite') is-invalid @enderror"
                    value="{{ old('capacite', $salle->capacite ?? 50) }}" required>
                @error('capacite')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="col-md-3">
            <div class="iit-form-group">
                <label for="batiment">Bâtiment</label>
                <input type="text" id="batiment" name="batiment" class="form-control @error('batiment') is-invalid @enderror"
                    value="{{ old('batiment', $salle->batiment) }}" placeholder="Bâtiment A">
                @error('batiment')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>
</div>
