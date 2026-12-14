        <div class="container-xl px-4 mt-5 border-top bg-white">
            <footer class="py-5">
                <div class="row g-4 justify-content-between">
                    <div class="col-6 col-sm-4 col-lg-2 mb-3">
                        <h2 class="h5 mb-3">Institucional</h2>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2">
                                <a href="{{ url('/') }}" class="nav-link p-0 text-body-secondary">Início</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/sobre') }}" class="nav-link p-0 text-body-secondary">Sobre a FS Modas</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/politica-de-privacidade') }}" class="nav-link p-0 text-body-secondary">Privacidade</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/termos-de-uso') }}" class="nav-link p-0 text-body-secondary">Termos de Uso</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-6 col-sm-4 col-lg-2 mb-3">
                        <h2 class="h5 mb-3">Atendimento</h2>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2">
                                <a href="{{ url('/perguntas-frequentes') }}" class="nav-link p-0 text-body-secondary">Dúvidas Frequentes</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/trocas-e-devolucoes') }}" class="nav-link p-0 text-body-secondary">Trocas e Devoluções</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/prazos-de-entrega') }}" class="nav-link p-0 text-body-secondary">Frete e Prazos</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/contato') }}" class="nav-link p-0 text-body-secondary">Fale Conosco</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-6 col-sm-4 col-lg-2 mb-3">
                        <h2 class="h5 mb-3">Categorias</h2>
                        <ul class="nav flex-column">
                            <li class="nav-item mb-2">
                                <a href="{{ url('/lancamentos') }}" class="nav-link p-0 text-body-secondary">Lançamentos</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/moda-feminina') }}" class="nav-link p-0 text-body-secondary">Moda Feminina</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/moda-masculina') }}" class="nav-link p-0 text-body-secondary">Moda Masculina</a>
                            </li>
                            <li class="nav-item mb-2">
                                <a href="{{ url('/ofertas') }}" class="nav-link p-0 text-body-secondary">Ofertas</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-12 col-lg-5 mb-3">
                        <div class="row">
                            <form action="{{ url('/newsletter') }}" method="POST">
                                @csrf
                                <h2 class="h5 mb-2">Assine nossa newsletter</h2>
                                <p>Receba novidades, lançamentos e promoções exclusivas.</p>
                                <div class="d-flex flex-column flex-sm-row w-100 gap-2">
                                    <label for="newsletter1" class="visually-hidden">Seu e-mail</label>
                                    <input id="newsletter1" name="email" type="email" class="form-control" placeholder="Seu melhor e-mail" required>
                                    <button class="btn btn-primary" type="submit">Inscrever</button>
                                </div>
                            </form>
                        </div>
                        <div class="row mt-4">
                            <p class="payment-title"><small>FORMAS DE PAGAMENTO</small></p>
                            <div class="method-pay d-flex gap-3">
                                <i class="fa-brands fa-cc-mastercard" role="img" aria-label="Mastercard" title="Mastercard"></i>
                                <i class="fa-brands fa-pix" role="img" aria-label="Pix" title="Pix"></i>
                                <i class="fa-brands fa-cc-visa" role="img" aria-label="Visa" title="Visa"></i>
                                <i class="fa-brands fa-cc-paypal" role="img" aria-label="PayPal" title="PayPal"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 py-4 my-4 border-top">
                    <p class="mb-0">&copy; 2026 FS Modas. Todos os direitos reservados.</p>
                    <ul class="list-unstyled d-flex mb-0">
                        <li class="ms-3">
                            <a class="link-body-emphasis social-link" href="https://instagram.com" aria-label="Instagram da FS Modas"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                        </li>
                        <li class="ms-3">
                            <a class="link-body-emphasis social-link" href="https://facebook.com" aria-label="Facebook da FS Modas"><i class="fa-brands fa-facebook" aria-hidden="true"></i></a>
                        </li>
                    </ul>
                </div>
            </footer>
        </div>
