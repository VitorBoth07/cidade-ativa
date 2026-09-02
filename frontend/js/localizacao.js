/* ============================================================
   localizacao.js — Botão "Usar minha localização"
   Usa a geolocalização do navegador para preencher os campos
   escondidos de latitude e longitude do formulário.
   ============================================================ */
const btnLocalizacao = document.getElementById('btnLocalizacao');
const statusLocal    = document.getElementById('localizacaoStatus');

if (btnLocalizacao) {
  btnLocalizacao.addEventListener('click', function () {

    /* Navegadores antigos podem não ter geolocalização */
    if (!navigator.geolocation) {
      statusLocal.textContent = 'Seu navegador não permite obter a localização.';
      return;
    }

    statusLocal.textContent = 'Obtendo localização...';

    /* O navegador pede permissão ao usuário antes de liberar */
    navigator.geolocation.getCurrentPosition(
      function (posicao) {
        /* Sucesso: guarda as coordenadas nos campos escondidos */
        document.getElementById('latitude').value  = posicao.coords.latitude.toFixed(7);
        document.getElementById('longitude').value = posicao.coords.longitude.toFixed(7);
        statusLocal.innerHTML = '<i class="bi bi-check-circle-fill" style="color:var(--success);"></i> Localização capturada';
      },
      function () {
        /* Erro: usuário negou a permissão ou não foi possível obter */
        statusLocal.textContent = 'Não foi possível obter a localização (permissão negada?).';
      }
    );
  });
}
