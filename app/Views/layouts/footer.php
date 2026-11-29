    <footer class="footer" role="contentinfo">
        <div class="container">
            <div class="footer-inner">

                <div>
                    <a href="<?= APP_URL ?>/" class="footer-brand" aria-label="EmpregOWL — página inicial">
                        <svg class="brand-owl-svg" viewBox="0 0 100 112" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M50 104 C38 93 14 74 14 46 C14 31 24 21 35 23 C42 24 47 29 50 33 C53 29 58 24 65 23 C76 21 86 31 86 46 C86 74 62 93 50 104 Z"
                                  fill="rgba(255,255,255,.08)" stroke="rgba(255,255,255,.85)" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M50 33 L50 54" stroke="rgba(255,255,255,.85)" stroke-width="1" opacity="0.15" stroke-linecap="round"/>
                            <circle cx="36" cy="45" r="4.5" fill="rgba(255,255,255,.85)"/>
                            <circle cx="64" cy="45" r="4.5" fill="rgba(255,255,255,.85)"/>
                            <path d="M47 53 L50 61 L53 53" fill="none" stroke="rgba(255,255,255,.85)" stroke-width="1.5" stroke-linejoin="round" opacity="0.45"/>
                        </svg>
                        <span>Emprego<span class="brand-owl">OWL</span></span>
                    </a>
                    <p class="footer-tagline">Vagas compatíveis com seu perfil, na sua região.</p>
                </div>

                <div style="display:flex;gap:2.5rem;flex-wrap:wrap">
                    <div>
                        <p style="font-size:.72rem;font-weight:700;color:rgba(255,255,255,.3);margin-bottom:.75rem">Candidatos</p>
                        <ul style="display:flex;flex-direction:column;gap:.4rem">
                            <li><a href="<?= APP_URL ?>/cadastro/candidato" style="color:rgba(255,255,255,.5);font-size:.85rem">Criar conta gratuita</a></li>
                            <li><a href="<?= APP_URL ?>/vagas" style="color:rgba(255,255,255,.5);font-size:.85rem">Ver vagas</a></li>
                            <li><a href="<?= APP_URL ?>/login" style="color:rgba(255,255,255,.5);font-size:.85rem">Entrar</a></li>
                        </ul>
                    </div>
                    <div>
                        <p style="font-size:.72rem;font-weight:700;color:rgba(255,255,255,.3);margin-bottom:.75rem">Empresas</p>
                        <ul style="display:flex;flex-direction:column;gap:.4rem">
                            <li><a href="<?= APP_URL ?>/cadastro/empresa" style="color:rgba(255,255,255,.5);font-size:.85rem">Cadastrar empresa</a></li>
                            <li><a href="<?= APP_URL ?>/login" style="color:rgba(255,255,255,.5);font-size:.85rem">Área da empresa</a></li>
                        </ul>
                    </div>
                </div>

            </div>
            <div class="footer-divider"></div>
            <div class="footer-bottom">
                <span>© <?= date('Y') ?> EmpregOWL — TCC · Curso Técnico em Informática · ETEC</span>
            </div>
        </div>
    </footer>

</div><!-- /page-main -->

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script src="<?= APP_URL ?>/assets/js/effects.js"></script>
<?php if (isset($extraJs)): ?>
    <script src="<?= APP_URL ?>/assets/js/<?= htmlspecialchars($extraJs) ?>"></script>
<?php endif; ?>
</body>
</html>
