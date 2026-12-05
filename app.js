const search = document.querySelector('#search');
const products = [...document.querySelectorAll('.product')];
const normalize = text => text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
search.addEventListener('input', () => {
  let visible = 0;
  for (const product of products) {
    product.hidden = !normalize(product.dataset.name).includes(normalize(search.value.trim()));
    if (!product.hidden) visible++;
  }
  document.querySelector('#empty-search').hidden = visible !== 0;
});
