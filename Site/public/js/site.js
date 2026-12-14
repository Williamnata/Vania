(function () {
  var NUMERO = '5571987499894';

  // Carrossel da página inicial
  var box = document.querySelector('.carrossel');
  if (box) {
    var slides = [].slice.call(box.querySelectorAll('.slide')),
        dots = document.getElementById('dots'), i = 0, timer;
    slides.forEach(function (_, n) {
      var b = document.createElement('button');
      b.setAttribute('aria-label', 'Ir para o slide ' + (n + 1));
      b.onclick = function () { go(n); play(); };
      dots.appendChild(b);
    });
    var go = function (n) {
      i = (n + slides.length) % slides.length;
      slides.forEach(function (s, k) { s.classList.toggle('on', k === i); s.setAttribute('aria-hidden', k !== i); });
      [].forEach.call(dots.children, function (d, k) { d.setAttribute('aria-current', k === i); });
    };
    var stop = function () { clearInterval(timer); };
    var play = function () {
      stop();
      if (slides.length > 1 && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        timer = setInterval(function () { go(i + 1); }, 6500);
      }
    };
    document.getElementById('ant').onclick = function () { go(i - 1); play(); };
    document.getElementById('prox').onclick = function () { go(i + 1); play(); };
    box.addEventListener('mouseenter', stop); box.addEventListener('mouseleave', play);
    box.addEventListener('focusin', stop); box.addEventListener('focusout', play);
    go(0); play();
  }

  // Janela de detalhes da peça (página de categoria)
  var d = document.getElementById('det');
  if (d) {
    [].forEach.call(document.querySelectorAll('.peca'), function (p) {
      p.addEventListener('click', function () {
        var f = document.getElementById('det-foto');
        f.innerHTML = '';
        if (p.dataset.foto) {
          var im = new Image(); im.src = p.dataset.foto; im.alt = p.dataset.nome; f.appendChild(im);
        } else {
          f.style.setProperty('--g', p.dataset.g);
        }
        document.getElementById('det-nome').textContent = p.dataset.nome;
        document.getElementById('det-preco').textContent = p.dataset.preco;
        document.getElementById('det-desc').textContent = p.dataset.desc;
        document.getElementById('det-wa').href = 'https://wa.me/' + NUMERO + '?text=' +
          encodeURIComponent('Ol\u00e1, quero um or\u00e7amento do item: ' + p.dataset.nome);
        d.showModal();
      });
    });
    document.getElementById('fechar').onclick = function () { d.close(); };
    d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
  }
})();
