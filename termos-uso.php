<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termos de Uso - 101 Notícias</title>
    <meta name="description" content="Termos e Condições de Uso do portal 101 Notícias.">
    <link rel="icon" type="image/png" href="img/apenaslogo.png">
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Cookie Consent System -->
    <link rel="stylesheet" href="cookie-consent.css?v=<?php echo time(); ?>">
    <style>
        .legal-page {
            padding: 4rem 0 2rem;
            background: #F8F8F8;
            min-height: 100vh;
        }

        .dark-theme .legal-page {
            background: #1E1E1E;
        }

        .legal-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .legal-header {
            background: linear-gradient(135deg, #6C43E7 0%, #8B5CF6 100%);
            color: white;
            padding: 3rem 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 40px rgba(108, 67, 231, 0.2);
        }

        .legal-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .legal-header .update-date {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .legal-content {
            background: white;
            padding: 3rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            line-height: 1.8;
        }

        .dark-theme .legal-content {
            background: #2A2A2A;
            color: #E7E6E6;
        }

        .legal-content h2 {
            color: #6C43E7;
            font-size: 1.8rem;
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .legal-content h2:first-child {
            margin-top: 0;
        }

        .dark-theme .legal-content h2 {
            color: #8B5CF6;
        }

        .legal-content h3 {
            color: #1E1E1E;
            font-size: 1.3rem;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            font-weight: 600;
        }

        .dark-theme .legal-content h3 {
            color: #E7E6E6;
        }

        .legal-content p {
            margin-bottom: 1.25rem;
            color: #333333;
        }

        .dark-theme .legal-content p {
            color: #CCCCCC;
        }

        .legal-content ul, .legal-content ol {
            margin-bottom: 1.5rem;
            padding-left: 2rem;
        }

        .legal-content li {
            margin-bottom: 0.75rem;
            color: #333333;
        }

        .dark-theme .legal-content li {
            color: #CCCCCC;
        }

        .legal-content strong {
            color: #1E1E1E;
            font-weight: 600;
        }

        .dark-theme .legal-content strong {
            color: #E7E6E6;
        }

        .highlight-box {
            background: linear-gradient(135deg, rgba(108, 67, 231, 0.1), rgba(139, 92, 246, 0.1));
            border-left: 4px solid #6C43E7;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        .dark-theme .highlight-box {
            background: rgba(108, 67, 231, 0.2);
        }

        .warning-box {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            border-left: 4px solid #EF4444;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        .dark-theme .warning-box {
            background: rgba(239, 68, 68, 0.2);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #6C43E7;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            gap: 0.75rem;
            color: #8B5CF6;
        }

        .table-of-contents {
            background: #F8F8F8;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        .dark-theme .table-of-contents {
            background: #1E1E1E;
            border: 1px solid #444444;
        }

        .table-of-contents h3 {
            margin-top: 0 !important;
            font-size: 1.1rem;
        }

        .table-of-contents ul {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .table-of-contents li {
            margin-bottom: 0.5rem;
        }

        .table-of-contents a {
            color: #6C43E7;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .table-of-contents a:hover {
            color: #8B5CF6;
            padding-left: 0.5rem;
        }

        @media (max-width: 768px) {
            .legal-header h1 {
                font-size: 1.8rem;
            }

            .legal-content {
                padding: 1.5rem;
            }

            .legal-content h2 {
                font-size: 1.4rem;
            }

            .legal-page {
                padding: 2rem 0 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <a href="index.php">
                        <img src="img/logoblack.png" alt="101 Notícias" class="logo-light">
                        <img src="img/logowhite.png" alt="101 Notícias" class="logo-dark">
                    </a>
                </div>
                <nav class="navigation">
                    <ul class="nav-links">
                        <li><a href="index.php" class="nav-link">Início</a></li>
                        <li><a href="category.php?cat=Política" class="nav-link">Política</a></li>
                        <li><a href="category.php?cat=Economia" class="nav-link">Economia</a></li>
                        <li><a href="category.php?cat=Esportes" class="nav-link">Esportes</a></li>
                        <li><a href="category.php?cat=Tecnologia" class="nav-link">Tecnologia</a></li>
                        <li><a href="category.php?cat=Cultura" class="nav-link">Cultura</a></li>
                        <li><a href="category.php?cat=Geral" class="nav-link">Geral</a></li>
                    </ul>
                </nav>
                <div class="header-actions">
                    <button class="search-btn"><i class="fas fa-search"></i></button>
                    <button class="menu-toggle"><i class="fas fa-bars"></i></button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="legal-page">
        <div class="legal-container">
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Voltar ao início
            </a>

            <div class="legal-header">
                <h1><i class="fas fa-file-contract"></i> Termos de Uso</h1>
                <p class="update-date">Última atualização: 9 de Outubro de 2025</p>
            </div>

            <div class="legal-content">
                <div class="highlight-box">
                    <p><strong>Bem-vindo ao 101 Notícias!</strong> Ao acessar e usar este site, você concorda com estes Termos de Uso. Por favor, leia atentamente antes de continuar navegando.</p>
                </div>

                <div class="table-of-contents">
                    <h3><i class="fas fa-list"></i> Índice</h3>
                    <ul>
                        <li><a href="#aceitacao">1. Aceitação dos Termos</a></li>
                        <li><a href="#servico">2. Descrição do Serviço</a></li>
                        <li><a href="#uso">3. Uso Aceitável</a></li>
                        <li><a href="#conteudo">4. Conteúdo do Site</a></li>
                        <li><a href="#propriedade">5. Propriedade Intelectual</a></li>
                        <li><a href="#links">6. Links para Sites de Terceiros</a></li>
                        <li><a href="#responsabilidade">7. Limitação de Responsabilidade</a></li>
                        <li><a href="#garantias">8. Isenção de Garantias</a></li>
                        <li><a href="#indenizacao">9. Indenização</a></li>
                        <li><a href="#modificacoes">10. Modificações do Serviço e dos Termos</a></li>
                        <li><a href="#lei">11. Lei Aplicável e Jurisdição</a></li>
                    </ul>
                </div>

                <h2 id="aceitacao"><i class="fas fa-handshake"></i> 1. Aceitação dos Termos</h2>

                <p>Ao acessar, navegar ou utilizar o site <strong>101 Notícias</strong>, você reconhece que leu, compreendeu e concordou em cumprir estes Termos de Uso, bem como nossa <a href="politica-privacidade.php" style="color: #6C43E7; text-decoration: underline;">Política de Privacidade</a>.</p>

                <p><strong>Se você não concordar com estes termos, não use o site.</strong></p>

                <div class="warning-box">
                    <p><strong>⚠️ Importante:</strong> O uso continuado do site após qualquer modificação destes Termos constitui sua aceitação das alterações.</p>
                </div>

                <h2 id="servico"><i class="fas fa-newspaper"></i> 2. Descrição do Serviço</h2>

                <p>O <strong>101 Notícias</strong> é um portal de notícias online que oferece:</p>
                <ul>
                    <li><strong>Conteúdo jornalístico:</strong> Notícias sobre política, economia, esportes, tecnologia, cultura e outros temas de interesse geral</li>
                    <li><strong>Acesso gratuito:</strong> Todo o conteúdo editorial é disponibilizado gratuitamente</li>
                    <li><strong>Atualizações constantes:</strong> Publicação regular de notícias e conteúdos relevantes</li>
                    <li><strong>Categorização:</strong> Organização de conteúdo por categorias temáticas</li>
                </ul>

                <p>Nos reservamos o direito de modificar, suspender ou descontinuar qualquer aspecto do serviço a qualquer momento, com ou sem aviso prévio.</p>

                <h2 id="uso"><i class="fas fa-user-check"></i> 3. Uso Aceitável</h2>

                <h3>3.1 Você Concorda em:</h3>
                <ul>
                    <li>Usar o site apenas para fins legais e de acordo com estes Termos</li>
                    <li>Não usar o site de forma que possa danificar, desabilitar, sobrecarregar ou prejudicar o servidor ou redes conectadas</li>
                    <li>Não tentar obter acesso não autorizado a qualquer parte do site, outros sistemas ou redes conectadas ao site</li>
                    <li>Respeitar todos os direitos autorais e de propriedade intelectual do conteúdo</li>
                    <li>Não usar técnicas de scraping, crawling automatizado ou coleta massiva de dados sem autorização expressa</li>
                </ul>

                <h3>3.2 É Proibido:</h3>
                <ul>
                    <li>Publicar, transmitir ou compartilhar conteúdo ilegal, difamatório, obsceno, fraudulento ou prejudicial</li>
                    <li>Realizar engenharia reversa, descompilar ou desmontar qualquer parte do site</li>
                    <li>Usar o site para transmitir vírus, malware ou código malicioso</li>
                    <li>Fazer-se passar por outra pessoa ou entidade</li>
                    <li>Interferir no funcionamento adequado do site</li>
                    <li>Reproduzir, distribuir ou criar trabalhos derivados de nosso conteúdo sem autorização</li>
                    <li>Usar o conteúdo para fins comerciais sem permissão expressa</li>
                </ul>

                <div class="warning-box">
                    <p><strong>Violação dos Termos:</strong> Nos reservamos o direito de suspender ou encerrar seu acesso ao site se você violar estes Termos de Uso.</p>
                </div>

                <h2 id="conteudo"><i class="fas fa-file-alt"></i> 4. Conteúdo do Site</h2>

                <h3>4.1 Precisão das Informações</h3>
                <p>Embora nos esforcemos para fornecer informações precisas e atualizadas, não garantimos a exatidão, completude ou adequação de qualquer conteúdo publicado no site.</p>

                <p><strong>O conteúdo é fornecido "como está" e pode conter imprecisões ou erros tipográficos.</strong></p>

                <h3>4.2 Natureza Editorial</h3>
                <p>As opiniões expressas em artigos, colunas e análises são de responsabilidade de seus respectivos autores e não representam necessariamente a posição oficial do 101 Notícias.</p>

                <h3>4.3 Não Substituição de Aconselhamento Profissional</h3>
                <p>O conteúdo publicado não deve ser interpretado como aconselhamento profissional (jurídico, financeiro, médico ou outro). Para decisões importantes, consulte um profissional qualificado.</p>

                <h3>4.4 Fontes Externas</h3>
                <p>Nosso conteúdo pode incluir informações de fontes externas. Não somos responsáveis pela precisão ou confiabilidade de informações de terceiros.</p>

                <h2 id="propriedade"><i class="fas fa-copyright"></i> 5. Propriedade Intelectual</h2>

                <h3>5.1 Direitos Autorais</h3>
                <p>Todo o conteúdo disponível no site 101 Notícias, incluindo, mas não se limitando a:</p>
                <ul>
                    <li>Textos, artigos e notícias</li>
                    <li>Imagens, fotografias e ilustrações</li>
                    <li>Logotipos, marcas e identidade visual</li>
                    <li>Design, layout e código fonte</li>
                    <li>Vídeos e conteúdo multimídia</li>
                </ul>

                <p>...é de propriedade do 101 Notícias ou licenciado para nós, e está protegido por leis de direitos autorais brasileiras e internacionais.</p>

                <h3>5.2 Uso Permitido</h3>
                <p><strong>Você pode:</strong></p>
                <ul>
                    <li>Visualizar e ler o conteúdo para uso pessoal e não comercial</li>
                    <li>Compartilhar links para nossos artigos nas redes sociais</li>
                    <li>Citar trechos curtos com atribuição adequada (citação jornalística)</li>
                </ul>

                <h3>5.3 Uso Não Autorizado</h3>
                <p><strong>Você não pode, sem autorização prévia por escrito:</strong></p>
                <ul>
                    <li>Reproduzir, copiar ou republicar integralmente nossos artigos</li>
                    <li>Usar nosso conteúdo para fins comerciais</li>
                    <li>Modificar, alterar ou criar obras derivadas</li>
                    <li>Remover marcas d'água, créditos ou avisos de direitos autorais</li>
                    <li>Enquadrar (frame) nosso conteúdo em outro site</li>
                </ul>

                <h3>5.4 Solicitação de Permissão</h3>
                <p>Para uso comercial, republicação ou licenciamento de conteúdo, entre em contato através das nossas redes sociais disponíveis no rodapé do site.</p>

                <h2 id="links"><i class="fas fa-external-link-alt"></i> 6. Links para Sites de Terceiros</h2>

                <p>O 101 Notícias pode conter links para sites de terceiros como:</p>
                <ul>
                    <li>Fontes de notícias citadas em artigos</li>
                    <li>Redes sociais (Facebook, Instagram, WhatsApp)</li>
                    <li>Serviços de análise e ferramentas externas</li>
                    <li>Sites de parceiros ou anunciantes</li>
                </ul>

                <div class="highlight-box">
                    <p><strong>Importante:</strong> Não temos controle sobre sites de terceiros e não somos responsáveis por seu conteúdo, políticas de privacidade ou práticas. O acesso a esses sites é por sua conta e risco.</p>
                </div>

                <p>A inclusão de links não implica endosso, aprovação ou recomendação do conteúdo desses sites.</p>

                <h2 id="responsabilidade"><i class="fas fa-exclamation-triangle"></i> 7. Limitação de Responsabilidade</h2>

                <p>Na extensão máxima permitida pela lei aplicável, o 101 Notícias, seus administradores, funcionários, colaboradores e parceiros:</p>

                <h3>7.1 Não Seremos Responsáveis Por:</h3>
                <ul>
                    <li><strong>Danos diretos ou indiretos:</strong> Incluindo, mas não limitado a, perda de lucros, dados, uso ou outras perdas intangíveis resultantes do uso ou incapacidade de usar o serviço</li>
                    <li><strong>Erros ou omissões:</strong> No conteúdo publicado, mesmo após esforços razoáveis para verificação</li>
                    <li><strong>Interrupções de serviço:</strong> Causadas por problemas técnicos, manutenção, atualizações ou fatores fora de nosso controle</li>
                    <li><strong>Conteúdo de terceiros:</strong> Informações, opiniões ou materiais de fontes externas</li>
                    <li><strong>Vírus ou malware:</strong> Que possam afetar seu equipamento devido ao uso do site</li>
                    <li><strong>Decisões baseadas no conteúdo:</strong> Ações tomadas com base nas informações do site</li>
                </ul>

                <h3>7.2 Limites</h3>
                <p>Nossa responsabilidade total, em qualquer circunstância, não excederá o valor pago por você para acessar o site (que atualmente é gratuito).</p>

                <h2 id="garantias"><i class="fas fa-shield-alt"></i> 8. Isenção de Garantias</h2>

                <p>O site e todo o conteúdo são fornecidos "como está" e "conforme disponível", sem garantias de qualquer tipo, expressas ou implícitas, incluindo:</p>
                <ul>
                    <li>Garantias de comercialização</li>
                    <li>Adequação a um propósito específico</li>
                    <li>Não violação de direitos</li>
                    <li>Precisão, confiabilidade ou completude das informações</li>
                    <li>Disponibilidade ininterrupta ou livre de erros</li>
                    <li>Segurança ou ausência de vírus</li>
                </ul>

                <p><strong>Você usa o site por sua conta e risco.</strong></p>

                <h2 id="indenizacao"><i class="fas fa-balance-scale"></i> 9. Indenização</h2>

                <p>Você concorda em indenizar, defender e isentar o 101 Notícias, seus diretores, funcionários, colaboradores e parceiros de e contra:</p>
                <ul>
                    <li>Todas as reivindicações, responsabilidades, danos, perdas e despesas (incluindo honorários advocatícios)</li>
                    <li>Decorrentes de ou relacionadas ao seu uso do site</li>
                    <li>Violação destes Termos de Uso</li>
                    <li>Violação de direitos de terceiros, incluindo direitos de propriedade intelectual</li>
                    <li>Qualquer conteúdo que você enviar ou transmitir através do site</li>
                </ul>

                <h2 id="modificacoes"><i class="fas fa-edit"></i> 10. Modificações do Serviço e dos Termos</h2>

                <h3>10.1 Modificações do Serviço</h3>
                <p>Nos reservamos o direito de:</p>
                <ul>
                    <li>Modificar, suspender ou descontinuar qualquer aspecto do site a qualquer momento</li>
                    <li>Alterar ou remover conteúdo sem aviso prévio</li>
                    <li>Impor limites em recursos ou serviços</li>
                    <li>Encerrar seu acesso ao site por violação destes Termos</li>
                </ul>

                <h3>10.2 Modificações dos Termos</h3>
                <p>Podemos atualizar estes Termos de Uso periodicamente para refletir:</p>
                <ul>
                    <li>Mudanças no serviço ou funcionalidades</li>
                    <li>Novos requisitos legais ou regulatórios</li>
                    <li>Melhorias nas práticas de segurança</li>
                    <li>Feedback de usuários</li>
                </ul>

                <p>A data da última atualização é sempre indicada no topo desta página. <strong>Mudanças substanciais serão comunicadas de forma proeminente no site.</strong></p>

                <p>O uso continuado do site após modificações constitui sua aceitação dos Termos revisados.</p>

                <h2 id="lei"><i class="fas fa-gavel"></i> 11. Lei Aplicável e Jurisdição</h2>

                <h3>11.1 Lei Aplicável</h3>
                <p>Estes Termos de Uso são regidos e interpretados de acordo com as leis da <strong>República Federativa do Brasil</strong>, incluindo:</p>
                <ul>
                    <li>Lei Geral de Proteção de Dados (LGPD - Lei nº 13.709/2018)</li>
                    <li>Marco Civil da Internet (Lei nº 12.965/2014)</li>
                    <li>Código de Defesa do Consumidor (Lei nº 8.078/1990)</li>
                    <li>Código Civil Brasileiro (Lei nº 10.406/2002)</li>
                </ul>

                <h3>11.2 Jurisdição</h3>
                <p>Qualquer disputa relacionada a estes Termos será resolvida exclusivamente pelos tribunais competentes do Brasil, renunciando as partes a qualquer outro foro, por mais privilegiado que seja.</p>

                <h3>11.3 Resolução de Disputas</h3>
                <p>Em caso de conflito, encorajamos a resolução amigável através de negociação direta.</p>

                <hr style="margin: 3rem 0; border: none; border-top: 2px solid #E7E6E6;">

                <h3>Disposições Finais</h3>

                <p><strong>Integralidade do Acordo:</strong> Estes Termos de Uso, juntamente com a Política de Privacidade, constituem o acordo integral entre você e o 101 Notícias.</p>

                <p><strong>Severabilidade:</strong> Se qualquer disposição destes Termos for considerada inválida ou inexequível, as demais disposições permanecerão em pleno vigor e efeito.</p>

                <p><strong>Renúncia:</strong> A falha em exercer ou fazer cumprir qualquer direito ou disposição destes Termos não constitui renúncia a tal direito ou disposição.</p>

                <p><strong>Cessão:</strong> Você não pode ceder ou transferir estes Termos sem nosso consentimento prévio por escrito. Podemos ceder nossos direitos a qualquer momento.</p>

                <hr style="margin: 3rem 0; border: none; border-top: 2px solid #E7E6E6;">

                <p style="text-align: center; color: #888888; font-size: 0.9rem;">
                    <strong>101 Notícias - Informação com responsabilidade</strong><br>
                    Obrigado por ler nossos Termos de Uso. Seu uso responsável nos ajuda a manter um serviço de qualidade para todos.
                </p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="img/0 5.png" alt="101 Notícias" class="footer-logo-img">
                        <p>Seu portal de notícias confiável</p>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Seções</h4>
                    <ul>
                        <li><a href="category.php?cat=Política">Política</a></li>
                        <li><a href="category.php?cat=Economia">Economia</a></li>
                        <li><a href="category.php?cat=Esportes">Esportes</a></li>
                        <li><a href="category.php?cat=Tecnologia">Tecnologia</a></li>
                        <li><a href="category.php?cat=Geral">Geral</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Redes Sociais</h4>
                    <div class="footer-social-links">
                        <a href="https://www.facebook.com/profile.php?id=61579229639628&mibextid=wwXIfr&rdid=AO8MNwwo4bpV3nvb&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F14KKAh5NMnd%2F%3Fmibextid%3DwwXIfr" class="social-link facebook"><i class="fab fa-facebook"></i> Facebook</a>
                        <a href="https://www.instagram.com/101.noticias" class="social-link instagram"><i class="fab fa-instagram"></i> Instagram</a>
                        <a href="https://whatsapp.com/channel/0029VbAkf6fCcW4zIAZd4B1W" class="social-link whatsapp" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="termos-uso.php">Termos de uso</a></li>
                        <li><a href="politica-privacidade.php">Política de privacidade</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 101 Noticias. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="script.js?v=<?php echo time(); ?>"></script>

    <!-- Cookie Consent System -->
    <script src="cookie-consent.js?v=<?php echo time(); ?>"></script>

    <script>
        // Smooth scroll for table of contents links
        document.querySelectorAll('.table-of-contents a').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Highlight current section while scrolling
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('h2[id]');
            const tocLinks = document.querySelectorAll('.table-of-contents a');

            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - 100)) {
                    current = section.getAttribute('id');
                }
            });

            tocLinks.forEach(link => {
                link.style.fontWeight = '400';
                if (link.getAttribute('href') === '#' + current) {
                    link.style.fontWeight = '600';
                }
            });
        });
    </script>
</body>
</html>
