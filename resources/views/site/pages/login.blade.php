@extends('site.layouts.default')

@section('title', 'Entrar | FS Modas')
@section('description', 'Acesse sua conta na FS Modas para finalizar suas compras, acompanhar pedidos e aproveitar ofertas exclusivas.')

@section('content')

@push('styles')
    <style>
        .auth-main {
            min-height: calc(100vh - 220px);
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }

        .auth-card {
            background-color: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 0.75rem;
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.06);
            max-width: 440px;
            width: 100%;
            margin: 0 auto;
        }

        .auth-brand-panel {
            background: linear-gradient(145deg, #1b1e21 0%, #2c3136 100%);
            color: #ffffff;
            border-radius: 0.75rem;
            padding: 2.5rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .auth-benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
        }

        .auth-benefit-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.95rem;
        }

        .auth-input-group .form-control {
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
            font-size: 0.95rem;
        }

        .auth-input-group .form-control:focus {
            border-color: #212529;
            box-shadow: 0 0 0 0.2rem rgba(33, 37, 41, 0.12);
        }

        .auth-password-toggle {
            border-color: #dee2e6;
            color: #6c757d;
            background-color: #ffffff;
            min-width: 46px;
        }

        .auth-password-toggle:hover,
        .auth-password-toggle:focus {
            background-color: #f8f9fa;
            color: #212529;
            border-color: #ced4da;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #6c757d;
            font-size: 0.8125rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }

        .auth-divider:not(:empty)::before {
            margin-right: 0.75rem;
        }

        .auth-divider:not(:empty)::after {
            margin-left: 0.75rem;
        }

        .auth-social-btn {
            padding: 0.6rem 0.75rem;
            font-size: 0.925rem;
            font-weight: 500;
            border-color: #dee2e6;
            color: #212529;
            background-color: #ffffff;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .auth-social-btn:hover {
            background-color: #f8f9fa;
            border-color: #adb5bd;
            color: #212529;
        }

        .auth-submit-btn {
            padding: 0.7rem 1rem;
            font-size: 1rem;
            letter-spacing: 0.01em;
        }
    </style>
@endpush

<div class="auth-main">
    <div class="container-xl px-3 px-lg-4">
        <div class="row g-4 align-items-stretch justify-content-center">
            <!-- {{-- Painel institucional (desktop) inspirado em Mercado Livre / Shopee --}}
            <div class="col-lg-5 d-none d-lg-block">
                <div class="auth-brand-panel shadow-sm">
                    <div>
                        <a href="{{ url('/') }}" class="d-inline-block mb-4" aria-label="FS Modas — Página inicial">
                            <img src="{{ asset('image/logo-fs-modas.svg') }}" alt="FS Modas" width="184" height="42">
                        </a>
                        <h1 class="h3 fw-bold mb-3">Que bom ter você de volta!</h1>
                        <p class="text-white-50 mb-4">
                            Entre na sua conta para finalizar sua compra com rapidez, acompanhar seus pedidos e aproveitar condições especiais da FS Modas.
                        </p>

                        <div class="d-flex flex-column gap-3 mt-4">
                            <div class="auth-benefit-item">
                                <span class="auth-benefit-icon">
                                    <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <p class="fw-semibold mb-0">Compra rápida e segura</p>
                                    <small class="text-white-50">Seus endereços e formas de pagamento salvos para finalizar em segundos.</small>
                                </div>
                            </div>

                            <div class="auth-benefit-item">
                                <span class="auth-benefit-icon">
                                    <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <p class="fw-semibold mb-0">Acompanhe seus pedidos</p>
                                    <small class="text-white-50">Veja o status da entrega em tempo real do envio até a sua casa.</small>
                                </div>
                            </div>

                            <div class="auth-benefit-item">
                                <span class="auth-benefit-icon">
                                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                                </span>
                                <div>
                                    <p class="fw-semibold mb-0">Lista de desejos e ofertas</p>
                                    <small class="text-white-50">Salve suas peças favoritas e receba alertas de promoções.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-top border-secondary border-opacity-50 d-flex align-items-center gap-2 text-white-50 small">
                        <i class="fa-solid fa-shield-halved text-success" aria-hidden="true"></i>
                        <span>Ambiente 100% protegido com criptografia</span>
                    </div>
                </div>
            </div> -->

            {{-- Card de login --}}
            <div class="col-12 col-md-9 col-lg-6 d-flex align-items-center">
                <div class="auth-card p-4 p-sm-5">
                    <div class="mb-3">
                        <h1 class="h4 fw-bold text-dark mb-1">Entrar na sua conta</h1>
                        <p class="text-body-secondary small mb-0">
                            Informe seus dados para continuar suas compras.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success small py-2 px-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger small py-2 px-3" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ Route::has('login') ? route('login') : url('/entrar') }}" novalidate>
                        @csrf

                        <div class="mb-3 auth-input-group">
                            <label for="email" class="form-label fw-medium small text-dark">E-mail</label>
                            <input type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="seuemail@exemplo.com"
                                    autocomplete="email"
                                    required
                                    autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 auth-input-group">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label fw-medium small text-dark mb-0">Senha</label>
                                <a href="{{ Route::has('password.request') ? route('password.request') : url('/esqueci-a-senha') }}"
                                    class="small text-decoration-none fw-medium">
                                    Esqueceu a senha?
                                </a>
                            </div>
                            <div class="input-group">
                                <input type="password"
                                        id="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Digite sua senha"
                                        autocomplete="current-password"
                                        required>
                                <button type="button"
                                        id="togglePassword"
                                        class="btn auth-password-toggle"
                                        aria-label="Mostrar senha"
                                        aria-pressed="false"
                                        title="Mostrar ou ocultar senha">
                                    <i class="fa-regular fa-eye" id="togglePasswordIcon" aria-hidden="true"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input"
                                        type="checkbox"
                                        name="remember"
                                        id="remember"
                                        {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-body-secondary" for="remember">
                                    Manter conectado
                                </label>
                            </div>
                            <a href="{{ url('/recuperar-conta') }}" class="small text-body-secondary text-decoration-none">
                                Recuperar conta
                            </a>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 fw-semibold auth-submit-btn">
                            Entrar
                        </button>
                    </form>

                    <div class="auth-divider my-4">ou entre com</div>

                    <div class="row g-2">
                        <div class="col-6">
                            <a href="{{ url('/auth/google') }}"
                                class="btn auth-social-btn w-100 d-flex align-items-center justify-content-center gap-2">
                                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.3-1.5 3.9-5.4 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.4 14.5 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.8 9.1-9.2 0-.6-.1-1.1-.2-1.6H12z"/>
                                    <path fill="#34A853" d="M3.7 7.3l3.2 2.3C7.7 7.8 9.7 6.5 12 6.5c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.4 14.5 2.5 12 2.5 8.3 2.5 5.1 4.6 3.7 7.3z"/>
                                    <path fill="#FBBC05" d="M12 21.5c2.4 0 4.5-.8 6-2.2l-2.8-2.3c-.8.5-1.8.9-3.2.9-2.5 0-4.6-1.7-5.4-4l-3.2 2.5c1.4 2.9 4.5 5.1 8.6 5.1z"/>
                                    <path fill="#4285F4" d="M21.1 12.3c0-.6-.1-1.2-.2-1.7H12v3.9h5.4c-.3 1.4-1.1 2.4-2.2 3.1l2.8 2.3c1.7-1.5 3.1-3.9 3.1-7.6z"/>
                                </svg>
                                <span>Google</span>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ url('/auth/facebook') }}"
                                class="btn auth-social-btn w-100 d-flex align-items-center justify-content-center gap-2">
                                <i class="fa-brands fa-facebook fs-5 text-primary" aria-hidden="true"></i>
                                <span>Facebook</span>
                            </a>
                        </div>
                    </div>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="small text-body-secondary mb-2">Novo na FS Modas?</p>
                        <a href="{{ Route::has('register') ? route('register') : url('/cadastro') }}"
                            class="btn btn-outline-dark w-100 fw-semibold">
                            Criar conta grátis
                        </a>
                    </div>

                    <p class="text-center text-body-secondary mt-3 mb-0" style="font-size: 0.75rem;">
                        Ao continuar, você concorda com os
                        <a href="{{ url('/termos-de-uso') }}" class="text-decoration-underline text-body-secondary">Termos de Uso</a>
                        e a
                        <a href="{{ url('/politica-de-privacidade') }}" class="text-decoration-underline text-body-secondary">Política de Privacidade</a>
                        da FS Modas.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
´
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (!passwordInput || !toggleButton || !toggleIcon) {
                return;
            }

            toggleButton.addEventListener('click', function () {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';

                toggleButton.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                toggleButton.setAttribute('aria-label', isHidden ? 'Ocultar senha' : 'Mostrar senha');

                toggleIcon.classList.toggle('fa-eye', !isHidden);
                toggleIcon.classList.toggle('fa-eye-slash', isHidden);
            });
        });
    </script>
@endpush
@endsection
