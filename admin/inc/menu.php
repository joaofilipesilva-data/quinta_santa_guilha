<?php
// Menu das páginas protegidas.
// Cada página define $paginaAtual antes de o incluir, para marcar a opção atual.

$paginaAtual = $paginaAtual ?? '';
?>
  <header class="admin-topo">
    <div class="admin-topo__barra contentor">
      <p class="admin-topo__marca">Quinta de Santa Guilha <span>administração</span></p>
      <nav aria-label="Administração">
        <ul class="admin-menu">
          <li><a href="index.php"<?= $paginaAtual === 'pedidos' ? ' aria-current="page"' : '' ?>>Pedidos</a></li>
          <li><a href="atividades.php"<?= $paginaAtual === 'atividades' ? ' aria-current="page"' : '' ?>>Atividades</a></li>
          <li><a href="../index.php">Ver o site</a></li>
          <li>
            <!-- Terminar sessão muda o estado: vai por POST, não por ligação. -->
            <form action="sair.php" method="post">
              <button type="submit" class="admin-menu__sair">Terminar sessão</button>
            </form>
          </li>
        </ul>
      </nav>
    </div>
  </header>
