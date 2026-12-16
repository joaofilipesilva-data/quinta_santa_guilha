<?php
// Cabeçalho com o menu, igual em todas as páginas do site.
// Cada página define $paginaAtual antes de o incluir, para marcar a opção atual.

$paginaAtual = $paginaAtual ?? '';

// O submenu Informações fica aberto nas suas duas páginas.
$informacoes = $paginaAtual === 'sobre-nos' || $paginaAtual === 'perguntas-frequentes';
?>
  <header class="cabecalho<?= $paginaAtual === 'inicio' ? ' cabecalho--sobre-imagem' : '' ?>">
    <div class="cabecalho__barra contentor">
      <input type="checkbox" id="menu-abrir" class="menu-abrir" aria-label="Abrir o menu">
      <a class="marca" href="index.php">
        <img src="images/logo-96.png" alt="" width="44" height="44">
        <span>Quinta de Santa Guilha</span>
      </a>
      <label for="menu-abrir" class="menu-botao">
        <span></span>
        <span></span>
        <span></span>
      </label>
      <nav class="menu" aria-label="Menu principal">
        <ul class="menu__lista">
          <li><a href="index.php"<?= $paginaAtual === 'inicio' ? ' aria-current="page"' : '' ?>>Início</a></li>
          <li><a href="casa.php"<?= $paginaAtual === 'casa' ? ' aria-current="page"' : '' ?>>A Casa</a></li>
          <li><a href="quinta.php"<?= $paginaAtual === 'quinta' ? ' aria-current="page"' : '' ?>>A Quinta</a></li>
          <li><a href="ano-na-quinta.php"<?= $paginaAtual === 'ano-na-quinta' ? ' aria-current="page"' : '' ?>>O ano na quinta</a></li>
          <li><a href="regiao.php"<?= $paginaAtual === 'regiao' ? ' aria-current="page"' : '' ?>>Região</a></li>
          <li><a href="galeria.php"<?= $paginaAtual === 'galeria' ? ' aria-current="page"' : '' ?>>Galeria</a></li>
          <li class="menu__sub">
            <details<?= $informacoes ? ' open' : '' ?>>
              <summary<?= $informacoes ? ' class="ativo"' : '' ?>>Informações</summary>
              <ul>
                <li><a href="sobre-nos.php"<?= $paginaAtual === 'sobre-nos' ? ' aria-current="page"' : '' ?>>Sobre nós</a></li>
                <li><a href="perguntas-frequentes.php"<?= $paginaAtual === 'perguntas-frequentes' ? ' aria-current="page"' : '' ?>>Perguntas frequentes</a></li>
              </ul>
            </details>
          </li>
        </ul>
        <a class="botao menu__reservar" href="reservar.php"<?= $paginaAtual === 'reservar' ? ' aria-current="page"' : '' ?>>Reservar</a>
      </nav>
    </div>
  </header>
