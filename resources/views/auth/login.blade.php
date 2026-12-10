@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            {{-- En-tête avec dégradé --}}
            <div class="card-header border-0 text-center py-4" 
                 style="background: linear-gradient(135deg, #198754 0%, #146c43 100%);">
                <div class="mb-2" style="font-size: 3rem; line-height: 1;">🐔</div>
                <h1 class="h4 text-white fw-bold mb-1">AviGest</h1>
                <p class="text-white-50 small mb-0">Gestion d'une exploitation avicole</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <h2 class="h5 fw-semibold mb-4 text-center">Connexion</h2>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-medium small text-uppercase text-muted">
                            <i class="bi bi-envelope me-1"></i> Adresse e-mail
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control form-control-lg rounded-3"
                               placeholder="entre email" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium small text-uppercase text-muted">
                            <i class="bi bi-lock me-1"></i> Mot de passe
                        </label>
                        <input type="password" name="password"
                               class="form-control form-control-lg rounded-3"
                               placeholder="mot de pass" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label for="remember" class="form-check-label small">Se souvenir de moi</label>
                        </div>
                    </div>

                    <button class="btn btn-success btn-lg w-100 rounded-3 fw-semibold shadow-sm">
                        Se connecter <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

              
            </div>
        </div>

        <p class="text-center text-muted small mt-3 mb-0">
            &copy; {{ date('Y') }} AviGest — Tous droits réservés
        </p>
    </div>
</div>
@endsection