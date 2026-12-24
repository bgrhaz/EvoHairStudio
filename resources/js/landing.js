const track = document.getElementById('barberTrack');
const dots = document.getElementById('barberDots');
const search = document.getElementById('searchBarberman');
const noResult = document.getElementById('noBarberman');
const arrows = document.querySelectorAll('.lp-arrow');
const cards = [...document.querySelectorAll('.card-barberman')];

const pageCount = () => Math.max(1, Math.ceil((track.scrollWidth - 2) / track.clientWidth));
const currentPage = () => {
  const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
  return atEnd ? pageCount() - 1 : Math.round(track.scrollLeft / track.clientWidth);
};
const goTo = page => track.scrollTo({ left: page * track.clientWidth, behavior: 'smooth' });

function update() {
  const page = currentPage();
  [...dots.children].forEach((dot, i) => dot.setAttribute('aria-current', i === page));
  arrows[0].disabled = page === 0;
  arrows[1].disabled = page >= pageCount() - 1;
}

function buildDots() {
  const count = pageCount();
  dots.replaceChildren(
    ...Array.from({ length: count > 1 ? count : 0 }, (_, i) => {
      const dot = document.createElement('button');
      dot.type = 'button';
      dot.setAttribute('aria-label', `Halaman ${i + 1}`);
      dot.addEventListener('click', () => goTo(i));
      return dot;
    })
  );
  update();
}

arrows.forEach(arrow => arrow.addEventListener('click', () => goTo(currentPage() + Number(arrow.dataset.dir))));
track.addEventListener('scroll', update, { passive: true });
window.addEventListener('resize', buildDots);

search.addEventListener('input', () => {
  const keyword = search.value.toLowerCase().trim();
  cards.forEach(card => {
    card.hidden = !card.dataset.nama.includes(keyword);
  });
  noResult.hidden = cards.some(card => !card.hidden);
  track.scrollLeft = 0;
  buildDots();
});

buildDots();
