<div class="row">
    <div class="col-lg-8">
        <div class="admin-form-card">
            <div class="iit-form-section-title" style="margin-top:0;">Identité</div>

            <div class="row">
                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="name">Nom <span style="color:#b3261e;">*</span></label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                            value="{{ old('prenom', $user->prenom) }}">
                        @error('prenom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="email">Adresse e-mail <span style="color:#b3261e;">*</span></label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}" required>
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="telephone">Téléphone</label>
                        <input type="text" id="telephone" name="telephone" class="form-control @error('telephone') is-invalid @enderror"
                            value="{{ old('telephone', $user->telephone) }}">
                        @error('telephone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="date_naissance">Date de naissance</label>
                        <input type="date" id="date_naissance" name="date_naissance"
                            class="form-control @error('date_naissance') is-invalid @enderror"
                            value="{{ old('date_naissance', $user->date_naissance?->format('Y-m-d')) }}">
                        @error('date_naissance')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="adresse">Adresse</label>
                        <input type="text" id="adresse" name="adresse" class="form-control @error('adresse') is-invalid @enderror"
                            value="{{ old('adresse', $user->adresse) }}">
                        @error('adresse')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="iit-form-section-title">Sécurité</div>

            <div class="row">
                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="password">
                            Mot de passe {{ $user->exists ? '' : '*' }}
                        </label>
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            {{ $user->exists ? '' : 'required' }} autocomplete="new-password">
                        @if ($user->exists)
                            <span class="iit-help">Laissez vide pour garder l'actuel.</span>
                        @else
                            <span class="iit-help">8 caractères minimum.</span>
                        @endif
                        @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="iit-form-group">
                        <label for="password_confirmation">Confirmer le mot de passe</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control" autocomplete="new-password">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-form-card">
            <div class="iit-form-section-title" style="margin-top:0;">Rôle et accès</div>

            <div class="iit-form-group">
                <label for="role">Rôle <span style="color:#b3261e;">*</span></label>
                <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" required>
                    @foreach (\App\Models\User::ROLES as $value => $label)
                        <option value="{{ $value }}" {{ old('role', $user->role) === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('role')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="admin-check">
                <input type="checkbox" id="is_admin" name="is_admin" value="1"
                    {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                <label for="is_admin" style="font-weight:500;margin:0;">Accès à l'administration</label>
            </div>

            <div class="admin-check">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                    {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                <label for="is_active" style="font-weight:500;margin:0;">Compte actif</label>
            </div>

            <div class="iit-divider"></div>

            <div class="iit-form-section-title">Photo de profil</div>

            @if ($user->photo)
                <img src="{{ $user->photo_url }}" alt="{{ $user->nom_complet }}"
                    style="width:100%;height:180px;object-fit:cover;border-radius:8px;margin-bottom:12px;">
                <div class="admin-check">
                    <input type="checkbox" id="remove_photo" name="remove_photo" value="1">
                    <label for="remove_photo" style="font-weight:500;margin:0;">Supprimer la photo actuelle</label>
                </div>
            @endif

            <div class="iit-form-group">
                <label for="photo_file">{{ $user->photo ? 'Remplacer la photo' : 'Ajouter une photo' }}</label>
                <input type="file" id="photo_file" name="photo_file"
                    class="form-control @error('photo_file') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                <span class="iit-help">JPG, PNG ou WEBP — 2 Mo maximum.</span>
                @error('photo_file')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>
</div>
