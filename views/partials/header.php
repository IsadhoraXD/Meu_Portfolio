<header class="cabecalho">
    <div class="container barra-navegacao">
        <a class="marca" href="?pagina=inicio" aria-label="Portfólio MVC: página inicial">
            <span class="sparkle-icon" aria-hidden="true">✦</span>
            <span>MEU</span>PORTFÓLIO
        </a>

        <nav aria-label="Navegação principal">
            <ul class="menu">
                <li><a href="?pagina=inicio" <?= $pagina['slug'] === 'inicio' ? 'aria-current="page"' : '' ?>>Início</a></li>
                <li><a href="?pagina=sobre" <?= $pagina['slug'] === 'sobre' ? 'aria-current="page"' : '' ?>>Meus Projetos</a></li>
                <li><a href="?pagina=contato" <?= $pagina['slug'] === 'contato' ? 'aria-current="page"' : '' ?>>Contato</a></li>
            </ul>
        </nav>
    </div>
</header>