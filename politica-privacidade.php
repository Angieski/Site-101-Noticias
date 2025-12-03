<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Privacidade - 101 Notícias</title>
    <meta name="description" content="Política de Privacidade do 101 Notícias - Como coletamos, usamos e protegemos seus dados pessoais.">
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
                <h1><i class="fas fa-shield-alt"></i> Política de Privacidade</h1>
                <p class="update-date">Última atualização: 9 de Outubro de 2025</p>
            </div>

            <div class="legal-content">
                <div class="highlight-box">
                    <p><strong>Compromisso com sua privacidade:</strong> O 101 Notícias está comprometido com a proteção da sua privacidade e dos seus dados pessoais, em conformidade com a Lei Geral de Proteção de Dados (LGPD - Lei nº 13.709/2018).</p>
                </div>

                <div class="table-of-contents">
                    <h3><i class="fas fa-list"></i> Índice</h3>
                    <ul>
                        <li><a href="#coleta">1. Informações que Coletamos</a></li>
                        <li><a href="#uso">2. Como Usamos suas Informações</a></li>
                        <li><a href="#cookies">3. Cookies e Tecnologias Semelhantes</a></li>
                        <li><a href="#compartilhamento">4. Compartilhamento de Dados</a></li>
                        <li><a href="#seguranca">5. Segurança dos Dados</a></li>
                        <li><a href="#direitos">6. Seus Direitos (LGPD)</a></li>
                        <li><a href="#retencao">7. Retenção de Dados</a></li>
                        <li><a href="#menores">8. Privacidade de Menores</a></li>
                        <li><a href="#atualizacoes">9. Atualizações desta Política</a></li>
                    </ul>
                </div>

                <h2 id="coleta"><i class="fas fa-database"></i> 1. Informações que Coletamos</h2>

                <h3>1.1 Informações Coletadas Automaticamente</h3>
                <p>Quando você visita o 101 Notícias, coletamos automaticamente:</p>
                <ul>
                    <li><strong>Dados de navegação:</strong> Endereço IP, tipo de navegador, sistema operacional, páginas visitadas, tempo de permanência</li>
                    <li><strong>Dados de dispositivo:</strong> Tipo de dispositivo, resolução de tela, idioma preferido</li>
                    <li><strong>Dados de interação:</strong> Notícias lidas, categorias acessadas, padrões de navegação</li>
                </ul>

                <h3>1.2 Informações que Você nos Fornece</h3>
                <p>Podemos coletar informações quando você:</p>
                <ul>
                    <li>Entra em contato conosco por e-mail ou formulários</li>
                    <li>Assina nossa newsletter (se aplicável)</li>
                    <li>Interage com nosso conteúdo nas redes sociais</li>
                    <li>Participa de pesquisas ou enquetes</li>
                </ul>

                <h3>1.3 Cookies e Tecnologias de Rastreamento</h3>
                <p>Utilizamos cookies e tecnologias semelhantes para melhorar sua experiência. Veja mais detalhes na seção específica sobre cookies.</p>

                <h2 id="uso"><i class="fas fa-tasks"></i> 2. Como Usamos suas Informações</h2>

                <p>Utilizamos os dados coletados para:</p>
                <ul>
                    <li><strong>Fornecimento do serviço:</strong> Exibir conteúdo, melhorar navegação e funcionalidades</li>
                    <li><strong>Personalização:</strong> Recomendar notícias e conteúdos relevantes aos seus interesses</li>
                    <li><strong>Análise e melhoria:</strong> Entender como os usuários interagem com o site para melhorar nossos serviços</li>
                    <li><strong>Segurança:</strong> Proteger contra fraudes, abusos e atividades maliciosas</li>
                    <li><strong>Comunicação:</strong> Responder suas solicitações e enviar informações relevantes (com seu consentimento)</li>
                    <li><strong>Cumprimento legal:</strong> Atender obrigações legais e regulatórias</li>
                </ul>

                <h2 id="cookies"><i class="fas fa-cookie-bite"></i> 3. Cookies e Tecnologias Semelhantes</h2>

                <h3>3.1 O que são Cookies</h3>
                <p>Cookies são pequenos arquivos de texto armazenados no seu dispositivo quando você visita um site. Eles nos ajudam a melhorar sua experiência e entender como você usa nosso site.</p>

                <h3>3.2 Tipos de Cookies que Usamos</h3>
                <ul>
                    <li><strong>Cookies Necessários:</strong> Essenciais para o funcionamento do site (sessão, autenticação administrativa, preferências básicas)</li>
                    <li><strong>Cookies de Análise:</strong> Ajudam a entender como os visitantes interagem com o site (Google Analytics)</li>
                    <li><strong>Cookies de Preferências:</strong> Lembram suas escolhas, como tema escuro/claro</li>
                </ul>

                <h3>3.3 Gerenciamento de Cookies</h3>
                <p>Você pode gerenciar suas preferências de cookies a qualquer momento através do botão flutuante no site ou nas configurações do seu navegador. Note que desabilitar certos cookies pode afetar a funcionalidade do site.</p>

                <h2 id="compartilhamento"><i class="fas fa-share-alt"></i> 4. Compartilhamento de Dados</h2>

                <p>O 101 Notícias <strong>não vende</strong> suas informações pessoais. Podemos compartilhar dados apenas nas seguintes situações:</p>

                <h3>4.1 Prestadores de Serviços</h3>
                <ul>
                    <li><strong>Hospedagem:</strong> Servidores que hospedam nosso site</li>
                    <li><strong>Análise:</strong> Ferramentas de análise de tráfego (ex: Google Analytics)</li>
                    <li><strong>CDN:</strong> Redes de distribuição de conteúdo para melhorar performance</li>
                </ul>

                <h3>4.2 Obrigações Legais</h3>
                <p>Podemos divulgar informações quando necessário para:</p>
                <ul>
                    <li>Cumprir com leis, regulamentos ou processos legais</li>
                    <li>Proteger os direitos, propriedade ou segurança do 101 Notícias e de nossos usuários</li>
                    <li>Investigar possíveis violações de nossos Termos de Uso</li>
                </ul>

                <h3>4.3 Transferências de Negócios</h3>
                <p>Em caso de fusão, aquisição ou venda de ativos, seus dados podem ser transferidos, mantendo os mesmos níveis de proteção.</p>

                <h2 id="seguranca"><i class="fas fa-lock"></i> 5. Segurança dos Dados</h2>

                <p>Implementamos medidas técnicas e organizacionais para proteger seus dados:</p>
                <ul>
                    <li><strong>Criptografia:</strong> Uso de HTTPS/SSL para comunicação segura</li>
                    <li><strong>Controle de acesso:</strong> Acesso restrito aos dados apenas por pessoal autorizado</li>
                    <li><strong>Monitoramento:</strong> Sistemas de detecção e prevenção de ameaças</li>
                    <li><strong>Backups:</strong> Cópias de segurança regulares dos dados</li>
                    <li><strong>Atualizações:</strong> Manutenção regular de sistemas e softwares de segurança</li>
                </ul>

                <p>No entanto, nenhum sistema é 100% seguro. Encorajamos você a tomar medidas para proteger suas informações pessoais.</p>

                <h2 id="direitos"><i class="fas fa-user-shield"></i> 6. Seus Direitos (LGPD)</h2>

                <p>De acordo com a LGPD, você tem os seguintes direitos sobre seus dados pessoais:</p>

                <ol>
                    <li><strong>Confirmação e Acesso:</strong> Confirmar se tratamos seus dados e solicitar acesso a eles</li>
                    <li><strong>Correção:</strong> Solicitar correção de dados incompletos, inexatos ou desatualizados</li>
                    <li><strong>Anonimização, Bloqueio ou Eliminação:</strong> Solicitar anonimização, bloqueio ou eliminação de dados desnecessários ou tratados em desconformidade</li>
                    <li><strong>Portabilidade:</strong> Solicitar portabilidade de dados a outro fornecedor de serviço</li>
                    <li><strong>Eliminação:</strong> Solicitar eliminação de dados tratados com seu consentimento</li>
                    <li><strong>Informação:</strong> Obter informação sobre entidades com as quais compartilhamos seus dados</li>
                    <li><strong>Revogação do Consentimento:</strong> Revogar consentimento a qualquer momento</li>
                    <li><strong>Oposição:</strong> Opor-se a tratamentos realizados em desconformidade com a LGPD</li>
                </ol>

                <div class="highlight-box">
                    <p><strong>Como exercer seus direitos:</strong> Para exercer qualquer um desses direitos, você pode entrar em contato através das nossas redes sociais ou através do rodapé do site.</p>
                </div>

                <h2 id="retencao"><i class="fas fa-clock"></i> 7. Retenção de Dados</h2>

                <p>Retemos seus dados pessoais apenas pelo tempo necessário para:</p>
                <ul>
                    <li>Cumprir as finalidades descritas nesta Política de Privacidade</li>
                    <li>Atender obrigações legais, regulatórias, fiscais ou contábeis</li>
                    <li>Resolver disputas e fazer cumprir nossos acordos</li>
                </ul>

                <p><strong>Cookies:</strong> São automaticamente excluídos após o período de validade especificado em nossa política de cookies.</p>
                <p><strong>Dados de navegação:</strong> Mantidos por até 2 anos para fins de análise e segurança.</p>
                <p><strong>Dados de contato:</strong> Mantidos enquanto necessário para responder suas solicitações.</p>

                <h2 id="menores"><i class="fas fa-child"></i> 8. Privacidade de Menores</h2>

                <p>O 101 Notícias é um serviço de notícias geral, acessível ao público. Não coletamos intencionalmente dados de menores de 18 anos sem consentimento dos responsáveis.</p>

                <p>Se você é pai, mãe ou responsável legal e acredita que seu filho forneceu informações pessoais, entre em contato conosco para que possamos tomar as medidas apropriadas.</p>

                <h2 id="atualizacoes"><i class="fas fa-sync-alt"></i> 9. Atualizações desta Política</h2>

                <p>Podemos atualizar esta Política de Privacidade periodicamente para refletir:</p>
                <ul>
                    <li>Mudanças em nossas práticas de dados</li>
                    <li>Novas funcionalidades do site</li>
                    <li>Alterações legais ou regulatórias</li>
                    <li>Feedback de usuários e recomendações de segurança</li>
                </ul>

                <p>A data da última atualização é sempre indicada no topo desta página. Mudanças significativas serão comunicadas de forma proeminente no site.</p>

                <div class="highlight-box">
                    <p><strong>Autoridade Nacional de Proteção de Dados (ANPD):</strong> Você também tem o direito de apresentar uma reclamação à ANPD sobre o tratamento de seus dados pessoais. Mais informações em <a href="https://www.gov.br/anpd/pt-br" target="_blank" style="color: #6C43E7; text-decoration: underline;">www.gov.br/anpd</a></p>
                </div>

                <hr style="margin: 3rem 0; border: none; border-top: 2px solid #E7E6E6;">

                <p style="text-align: center; color: #888888; font-size: 0.9rem;">
                    <strong>101 Notícias - Seu portal de notícias confiável</strong><br>
                    Comprometidos com transparência, segurança e respeito à sua privacidade.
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
