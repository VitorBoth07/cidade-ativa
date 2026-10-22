/* ============================================================
   fotos.js — Seleção de fotos (nova denúncia e edição)
   Mostra miniaturas das fotos escolhidas e permite arrastar.
   O limite de fotos vem do atributo data-max do input.
   ============================================================ */
const fotoInput = document.getElementById('fotoInput');

if (fotoInput) {
  const maxFotos = parseInt(fotoInput.getAttribute('data-max'));
  const zone     = document.getElementById('uploadZone');
  const preview  = document.getElementById('imgPreview');
  const lista    = document.getElementById('previewLista');

  /* Quando o usuário escolhe as fotos, mostra uma miniatura de cada */
  fotoInput.addEventListener('change', function () {
    lista.innerHTML = '';

    if (this.files.length === 0) return;

    if (this.files.length > maxFotos) {
      alert('Você pode escolher no máximo ' + maxFotos + ' foto(s).');
      this.value = '';
      return;
    }

    /* Mostra uma miniatura para cada foto (o FileReader lê a imagem) */
    for (let i = 0; i < this.files.length; i++) {
      const leitor = new FileReader();
      leitor.onload = function (e) {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.style.width = '100%';
        img.style.height = '110px';
        img.style.objectFit = 'cover';
        img.style.borderRadius = 'var(--radius)';
        lista.appendChild(img);
      };
      leitor.readAsDataURL(this.files[i]);
    }

    preview.style.display = 'block';
    zone.style.display = 'none';
  });

  /* Botão "X": limpa as fotos escolhidas */
  document.getElementById('removeImg').addEventListener('click', function () {
    fotoInput.value = '';
    preview.style.display = 'none';
    zone.style.display = 'block';
  });

  /* Arrastar e soltar as fotos na área tracejada */
  zone.addEventListener('dragover', e => { e.preventDefault(); zone.style.borderColor = 'var(--primary)'; });
  zone.addEventListener('dragleave', () => { zone.style.borderColor = ''; });
  zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.style.borderColor = '';
    fotoInput.files = e.dataTransfer.files;
    fotoInput.dispatchEvent(new Event('change'));
  });
}
