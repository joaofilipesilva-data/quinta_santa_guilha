// Formulário de reserva: acerta as datas, filtra as atividades pelo mês
// e mostra os detalhes de cada opção só quando está marcada.
// Sem JavaScript, fica tudo visível e o PHP valida na mesma.

const chegada = document.getElementById('chegada');
const partida = document.getElementById('partida');
const mes = document.getElementById('mes-estadia');
const campoMes = document.getElementById('campo-mes');
const aviso = document.getElementById('aviso-mes');
const lista = document.getElementById('lista-atividades');
const grupos = document.querySelectorAll('.atividades-escolha__grupo');
const opcoes = document.querySelectorAll('.opcao');
const dias = document.querySelectorAll('.opcao__detalhes input[type="date"]');

// Mostra ou esconde um bloco e ativa ou desativa os campos que tem dentro.
function mostrarBloco(bloco, visivel) {
  bloco.hidden = !visivel;
  bloco.querySelectorAll('input, select, textarea').forEach(function (campo) {
    campo.disabled = !visivel;
  });
}

// A partida só pode ser escolhida a partir da chegada (o min da chegada vem do PHP: hoje).
function atualizarPartida() {
  partida.min = chegada.value || chegada.min;
}

// Devolve o dia anterior, no formato "AAAA-MM-DD" dos campos de data.
function vespera(texto) {
  const data = new Date(texto + 'T00:00');
  data.setDate(data.getDate() - 1);
  const numeroMes = String(data.getMonth() + 1).padStart(2, '0');
  const numeroDia = String(data.getDate()).padStart(2, '0');
  return data.getFullYear() + '-' + numeroMes + '-' + numeroDia;
}

// O dia de cada atividade só pode ser entre a chegada e a última noite (a véspera da partida).
function atualizarDias() {
  dias.forEach(function (dia) {
    dia.min = chegada.value || chegada.min;
    dia.max = partida.value ? vespera(partida.value) : '';
  });
}

// Os detalhes de uma opção acompanham a sua caixa de escolha.
function atualizarDetalhes(opcao) {
  const caixa = opcao.querySelector('.opcao__marcar input');
  const detalhes = opcao.querySelector('.opcao__detalhes');
  mostrarBloco(detalhes, !opcao.hidden && caixa.checked);
}

// Mostra só as opções do mês escolhido; as já marcadas ficam sempre visíveis.
function filtrarPorMes() {
  const escolhido = mes.value;

  // Sem mês escolhido: mostra o aviso e esconde a lista.
  aviso.hidden = escolhido !== '';
  mostrarBloco(lista, escolhido !== '');

  opcoes.forEach(function (opcao) {
    const meses = opcao.dataset.meses.split(' ');
    const marcada = opcao.querySelector('.opcao__marcar input').checked;
    mostrarBloco(opcao, escolhido !== '' && (meses.includes(escolhido) || marcada));
    atualizarDetalhes(opcao);
  });

  // Uma época sem atividades nesse mês esconde também o seu título.
  grupos.forEach(function (grupo) {
    grupo.hidden = grupo.querySelector('.opcao:not([hidden])') === null;
  });
}

// Só se podem escolher os meses da estadia; o mês passa a ser o da chegada,
// a não ser que a pessoa já tenha escolhido outro dentro da estadia.
let mesEscolhidoAMao = mes.value !== '';  // Depois de um erro, o PHP repõe o mês escolhido.

// Meses das noites passadas na quinta (o dia da partida não conta).
function mesesDaEstadia() {
  if (!chegada.value) return [];
  const data = new Date(chegada.value + 'T00:00');
  const ultimaNoite = new Date((partida.value || chegada.value) + 'T00:00');
  if (partida.value) ultimaNoite.setDate(ultimaNoite.getDate() - 1);
  if (ultimaNoite < data) ultimaNoite.setTime(data.getTime());

  const meses = [];
  data.setDate(1);
  while (data <= ultimaNoite && meses.length < 12) {
    meses.push(String(data.getMonth() + 1));
    data.setMonth(data.getMonth() + 1);
  }
  return meses;
}

function atualizarMeses() {
  const meses = mesesDaEstadia();

  // Sem datas, todos os meses ficam disponíveis.
  mes.querySelectorAll('option:not([value=""])').forEach(function (opcao) {
    opcao.disabled = meses.length > 0 && !meses.includes(opcao.value);
  });

  if (meses.length > 0 && (!mesEscolhidoAMao || !meses.includes(mes.value))) {
    mes.value = meses[0];
    mesEscolhidoAMao = false;
  }
  filtrarPorMes();
}

chegada.addEventListener('change', function () {
  atualizarPartida();
  atualizarDias();
  atualizarMeses();
});
partida.addEventListener('change', function () {
  atualizarDias();
  atualizarMeses();
});

mes.addEventListener('input', function () {
  mesEscolhidoAMao = true;
});
mes.addEventListener('change', filtrarPorMes);

opcoes.forEach(function (opcao) {
  opcao.querySelector('.opcao__marcar input').addEventListener('change', function () {
    atualizarDetalhes(opcao);
  });
});

campoMes.hidden = false;  // Sem JavaScript, o seletor não filtrava nada: fica escondido.
atualizarPartida();
atualizarDias();
atualizarMeses();
