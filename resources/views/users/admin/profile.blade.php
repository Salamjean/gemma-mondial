@extends('layouts.dashboard', ['title' => $title])

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-12">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title fw-bold text-dark"><i class="fa fa-user-circle text-primary me-2"></i>Mon profil</h3>
            </div>
            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                <div class="box-body">
                    @if (session('success'))
                        <div class="alert alert-success"><i class="fa fa-check-circle me-1"></i>{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" for="name">Nom <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" for="prenom">Prénom(s)</label>
                            <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $user->prenom) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" for="email">Adresse email</label>
                            <input type="email" id="email" class="form-control" value="{{ $user->email }}" readonly>
                            <div class="form-text">L'email de connexion est modifié par le super administrateur.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" for="contact">Téléphone</label>
                            <input type="text" id="contact" name="contact" class="form-control" value="{{ old('contact', $admin->contact) }}">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold" for="address">Adresse</label>
                            <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $admin->address) }}">
                        </div>
                    </div>

                    <h5 class="text-primary border-bottom pb-2 mb-3 mt-2"><i class="fa fa-lock me-1"></i> Changer le mot de passe</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" for="password">Nouveau mot de passe</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Laisser vide pour ne pas modifier">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" for="password_confirmation">Confirmer le mot de passe</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="box-footer text-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="fa fa-save me-1"></i> Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
