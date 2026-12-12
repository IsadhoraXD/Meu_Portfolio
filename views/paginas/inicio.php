<section class="hero" aria-labelledby="titulo-pagina">
    <div class="hero-texto">
        <span class="etiqueta">✦ DESENVOLVEDORA WEB</span>
        <h1 id="titulo-pagina"><?= htmlspecialchars($pagina['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="introducao"><?= htmlspecialchars($pagina['descricao'], ENT_QUOTES, 'UTF-8') ?></p>
        <a class="botao" href="?pagina=sobre">Conheça meus projetos <span aria-hidden="true">→</span></a>
    </div>

    <div class="hero-foto-wrapper">
        <figure class="moldura-foto">
            <img src="public/css/img/perfil.jpeg?=<?= time() ?>" alt="Foto de perfil na tela inicial do portfólio">
        </figure>
    </div>
</section>  

<section class="secao" aria-labelledby="titulo-recursos">
    <h2 id="titulo-recursos">Meu diferencial</h2>
    <div class="grade">
        <article class="cartao">
            <span class="numero">01</span>
            <h3>Versatilidade</h3>
            <p>De bancos de dado robustos até sites modernos e estlizados, trago soluções digitais descomplicadas, para que suas ideas ganhem vida através da programação.</p>
        </article>
        <article class="cartao">
            <span class="numero">02</span>
            <h3>Estética</h3>
            <p>O código é importante, mas o visual é o que traz o diferencial. Estlizações criativas para plataformas e jogos são o meu forte.</p>
        </article>
        <article class="cartao">
            <span class="numero">03</span>
            <h3>Compromisso</h3>
            <p>Conversas recorrentes com os clientes para garantir que os projetos atendam às suas necessidades e expectativas, sem comprometer a qualidade.</p>
        </article>
    </div>
</section>