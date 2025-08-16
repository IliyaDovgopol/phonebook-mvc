<?php $title = 'Контакты'; ?>

<div id="alert" class="alert d-none"></div>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h2 class="h5 mb-3">Add Contact</h2>
    <form id="contact-form" method="post" action="/contacts/create" enctype="multipart/form-data" class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Name*</label>
        <input class="form-control" name="first_name" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Surname*</label>
        <input class="form-control" name="last_name" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input class="form-control" name="phone">
      </div>
      <div class="col-md-4">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email">
      </div>
      <div class="col-md-4">
        <label class="form-label">Photo</label>
        <input class="form-control" type="file" name="image" accept="image/png,image/jpeg">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Add</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 m-0">Contact list</h2>
    </div>

    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead class="table-light">
          <tr><th>Photo</th><th>Name</th><th>Phone</th><th>Email</th><th>Date</th></tr>
        </thead>
        <tbody id="contacts-body">
        <?php foreach ($contacts as $c): ?>
          <tr data-id="<?= (int)$c['id'] ?>">
            <td style="width:80px">
              <?php if (!empty($c['image_path'])):
                  $src = $c['image_path'][0] === '/' ? $c['image_path'] : '/uploads/'.ltrim($c['image_path'],'/'); ?>
                <img src="<?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>" alt="" width="60" height="60" class="rounded">
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars(($c['first_name'] ?? '').' '.($c['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($c['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($c['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($c['created_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
const form = document.getElementById('contact-form');
const tbody = document.getElementById('contacts-body');
const alertBox = document.getElementById('alert');

function showError(msg) {
  alertBox.classList.remove('d-none', 'alert-success');
  alertBox.classList.add('alert-danger');
  alertBox.textContent = msg;
}
function hideAlert() {
  alertBox.classList.add('d-none');
  alertBox.classList.remove('alert-danger','alert-success');
  alertBox.textContent = '';
}
function renderRow(contact) {
  const tr = document.createElement('tr');
  tr.dataset.id = contact.id;

  const imgTd = document.createElement('td'); imgTd.style.width = '80px';
  if (contact.image_path) {
    const src = contact.image_path.startsWith('/') ? contact.image_path : '/uploads/' + contact.image_path;
    imgTd.innerHTML = `<img src="${src}" width="60" height="60" class="rounded" alt="">`;
  }
  const nameTd = document.createElement('td');
  nameTd.textContent = [contact.first_name, contact.last_name].filter(Boolean).join(' ');
  const phoneTd = document.createElement('td'); phoneTd.textContent = contact.phone || '';
  const emailTd = document.createElement('td'); emailTd.textContent = contact.email || '';
  const createdTd = document.createElement('td'); createdTd.textContent = contact.created_at || '';

  tr.append(imgTd, nameTd, phoneTd, emailTd, createdTd);
  return tr;
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  hideAlert();

  const fd = new FormData(form);
  const res = await fetch('/contacts/create', {
    method: 'POST',
    body: fd,
    headers: { 'Accept': 'application/json' }
  });

  const ct = res.headers.get('Content-Type') || '';
  if (!ct.includes('application/json')) { window.location.href = '/contacts'; return; }

  const data = await res.json();
  if (!data.ok) {
    showError(data.error || 'Ошибка');
    return;
  }
  const tr = renderRow(data.contact);
  tbody.prepend(tr);
  form.reset();
});
</script>
