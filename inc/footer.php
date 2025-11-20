
</main>
<footer class="p-4 mt-8 border-t">
  <div class="container mx-auto text-center text-sm text-gray-600">
    &copy; <?= date('Y') ?> Kaiwan Shop — Built for XAMPP demo
  </div>
</footer>
<!-- Minimal modal quick-view script -->
<script>
async function quickView(id){
  const res = await fetch('/product_view.php?id=' + id);
  const data = await res.json();
  const modal = document.getElementById('quickViewModal');
  modal.querySelector('.modal-title').innerText = data.name;
  modal.querySelector('.modal-body').innerHTML = `
    <img src="${data.image}" class="w-full h-64 object-contain mb-2" />
    <p>${data.description}</p>
    <p class="mt-2 font-bold">ราคา: ${data.price} ฿</p>
    <button onclick="addToCart(${data.id},1)" class="mt-3 px-4 py-2 brand-color rounded">ใส่ตะกร้า</button>
  `;
  modal.classList.remove('hidden');
}
function closeModal(){ document.getElementById('quickViewModal').classList.add('hidden') }
async function addToCart(product_id, qty){
  const form = new FormData();
  form.append('product_id', product_id);
  form.append('quantity', qty);
  const res = await fetch('/cart_add.php', {method:'POST', body: form});
  const j = await res.json();
  alert(j.message);
  closeModal();
}
</script>
<!-- Quick view modal -->
<div id="quickViewModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center p-4">
  <div class="bg-white rounded shadow-lg max-w-2xl w-full p-4 relative">
    <button onclick="closeModal()" class="absolute top-2 right-2">✕</button>
    <h3 class="modal-title text-lg font-semibold"></h3>
    <div class="modal-body mt-2"></div>
  </div>
</div>
</body>
</html>