<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: index.php'); exit; }
if (!isset($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
$usuario = $_SESSION['usuario'];
$note = $_SESSION['note'] ?? '';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='save_note') {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { header('Location: dashboard.php'); exit; }
    $_SESSION['note'] = trim($_POST['note'] ?? '');
    header('Location: dashboard.php'); exit;
}

function slug($t){ return strtolower(preg_replace('/[^a-z0-9]+/i','-', $t)); }

$items=[
  [
    'nombre'=>'Toyota RAV4 Adventure 2023',
    'estado'=>'Disponible',
    'precio'=>'$620,000 MXN',
    'imagenes'=>['https://picsum.photos/seed/'.slug('rav4-1').'/800/420','https://picsum.photos/seed/'.slug('rav4-2').'/800/420'],
    'datos'=>['Motor 2.5L','AWD','Caja Automática','Color: Gris','Km: 25,000']
  ],
  [
    'nombre'=>'Kia Forte GT Line 2024',
    'estado'=>'No disponible',
    'precio'=>'$480,000 MXN',
    'imagenes'=>['https://picsum.photos/seed/'.slug('forte-1').'/800/420','https://picsum.photos/seed/'.slug('forte-2').'/800/420'],
    'datos'=>['Motor 2.0L','FWD','Caja CVT','Color: Blanco','Km: 10,000']
  ],
  [
    'nombre'=>'Volkswagen Amarok 2023',
    'estado'=>'Disponible',
    'precio'=>'$850,000 MXN',
    'imagenes'=>['https://picsum.photos/seed/'.slug('amarok-1').'/800/420','https://picsum.photos/seed/'.slug('amarok-2').'/800/420'],
    'datos'=>['Motor V6 3.0L','4x4','Tiptronic','Color: Negro','Km: 35,000']
  ],
  [
    'nombre'=>'BMW X6 M Competition 2024',
    'estado'=>'Vendido',
    'precio'=>'$2,900,000 MXN',
    'imagenes'=>['https://picsum.photos/seed/'.slug('x6m-1').'/800/420','https://picsum.photos/seed/'.slug('x6m-2').'/800/420'],
    'datos'=>['Motor V8 4.4L','AWD','Automática','Color: Azul','Km: 8,000']
  ],
  [
    'nombre'=>'Honda Civic Touring 2020',
    'estado'=>'Disponible',
    'precio'=>'$420,000 MXN',
    'imagenes'=>['https://picsum.photos/seed/'.slug('civic-1').'/800/420','https://picsum.photos/seed/'.slug('civic-2').'/800/420'],
    'datos'=>['Motor 1.5T','FWD','CVT','Color: Rojo','Km: 60,000']
  ],
];
?>
<!doctype html>
<html lang="es" data-bs-theme="auto">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.navbar-brand{font-weight:700}
.card-hover{transition:transform .15s ease, box-shadow .15s ease}
.card-hover:hover{transform:translateY(-2px); box-shadow:0 .75rem 1.25rem rgba(0,0,0,.08)}
.kpi{font-size:1.25rem}
.badge-pill{border-radius:2rem}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Inventario</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="offcanvas" data-bs-target="#filtros">Filtros</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <span class="badge text-bg-primary badge-pill">Hola <?= htmlspecialchars($usuario) ?></span>
        <a class="btn btn-outline-secondary btn-sm" href="logout.php">Salir</a>
      </div>
    </div>
  </div>
</nav>

<main class="container py-4">
  <div class="row g-3">
    <div class="col-12 col-md-4">
      <div class="card card-hover">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-secondary">Publicaciones</span><span class="kpi" id="kpi1">0</span>
          </div>
          <div class="progress mt-2" role="progressbar" aria-label="Progreso"><div class="progress-bar" id="bar1" style="width:0%"></div></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card card-hover">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-secondary">Mensajes</span><span class="kpi" id="kpi2">0</span>
          </div>
          <div class="progress mt-2"><div class="progress-bar" id="bar2" style="width:0%"></div></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card card-hover">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-secondary">Citas</span><span class="kpi" id="kpi3">0</span>
          </div>
          <div class="progress mt-2"><div class="progress-bar" id="bar3" style="width:0%"></div></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span>Tu nota rápida</span>
      <small class="text-secondary">Se guarda en la sesión</small>
    </div>
    <div class="card-body">
      <form method="post" class="row g-2">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
        <input type="hidden" name="action" value="save_note">
        <div class="col-12 col-md-9">
          <input class="form-control" name="note" id="note" value="<?= htmlspecialchars($note) ?>" placeholder="Escribe algo corto">
        </div>
        <div class="col-12 col-md-3 d-grid">
          <button class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span>Unidades</span>
      <input id="search" class="form-control form-control-sm w-auto" placeholder="Buscar">
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle m-0" id="tabla">
        <thead class="table-light">
          <tr><th>#</th><th>Unidad</th><th>Estado</th><th>Precio</th><th>Acción</th></tr>
        </thead>
        <tbody>
          <?php $i=1; foreach($items as $it): 
            $badge = $it['estado']==='Vendido' ? 'text-bg-danger' : ($it['estado']==='Disponible' ? 'text-bg-success' : 'text-bg-secondary');
            $payload = htmlspecialchars(json_encode($it), ENT_QUOTES, 'UTF-8');
          ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= htmlspecialchars($it['nombre']) ?></td>
              <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($it['estado']) ?></span></td>
              <td><?= htmlspecialchars($it['precio']) ?></td>
              <td>
                <button class="btn btn-sm btn-outline-primary ver-btn" data-payload='<?= $payload ?>'>Ver</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<div class="offcanvas offcanvas-end" tabindex="-1" id="filtros">
  <div class="offcanvas-header"><h5>Filtros</h5><button class="btn-close" data-bs-dismiss="offcanvas"></button></div>
  <div class="offcanvas-body">
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="fDisponible" checked><label class="form-check-label" for="fDisponible">Mostrar Disponibles</label></div>
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="fNoDisp" checked><label class="form-check-label" for="fNoDisp">Mostrar No disponibles</label></div>
    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="fVendido" checked><label class="form-check-label" for="fVendido">Mostrar Vendidos</label></div>
    <button class="btn btn-primary w-100" data-bs-dismiss="offcanvas">Aplicar</button>
  </div>
</div>

<div class="modal fade" id="modalUnidad" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitulo">Unidad</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="carousel" class="carousel slide mb-3">
          <div class="carousel-indicators" id="carInd"></div>
          <div class="carousel-inner" id="carInner"></div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Prev</span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>
        </div>
        <h6 class="mb-2" id="modalPrecio"></h6>
        <ul class="list-group" id="modalDatos"></ul>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  const n = v => Math.floor(Math.random()*v)+v;
  const KPIs=[['kpi1','bar1'],['kpi2','bar2'],['kpi3','bar3']];
  KPIs.forEach(([k,b])=>{ const val=n(50); document.getElementById(k).textContent=val; document.getElementById(b).style.width=val+'%'; });

  const search = document.getElementById('search');
  search.addEventListener('input', () => {
    const q = search.value.toLowerCase();
    document.querySelectorAll('#tabla tbody tr').forEach(tr => {
      tr.style.display = tr.innerText.toLowerCase().includes(q) ? '' : 'none';
    });
  });

  const filters = { Disponible: document.getElementById('fDisponible'), 'No disponible': document.getElementById('fNoDisp'), Vendido: document.getElementById('fVendido') };
  Object.values(filters).forEach(chk => chk.addEventListener('change', () => {
    document.querySelectorAll('#tabla tbody tr').forEach(tr => {
      const txt = tr.querySelector('td:nth-child(3)').innerText.trim();
      tr.style.display = filters[txt] && filters[txt].checked ? '' : 'none';
    });
  }));

  const modal = new bootstrap.Modal(document.getElementById('modalUnidad'));
  const carInd = document.getElementById('carInd');
  const carInner = document.getElementById('carInner');
  const modalDatos = document.getElementById('modalDatos');
  const modalTitulo = document.getElementById('modalTitulo');
  const modalPrecio = document.getElementById('modalPrecio');

  document.querySelectorAll('.ver-btn').forEach(btn => btn.addEventListener('click', () => {
    const data = JSON.parse(btn.dataset.payload);
    modalTitulo.textContent = data.nombre;
    modalPrecio.textContent = 'Precio aproximado: ' + data.precio;
    carInd.innerHTML = ''; carInner.innerHTML = ''; modalDatos.innerHTML = '';

    data.imagenes.forEach((src, i) => {
      const li = document.createElement('button'); li.type='button'; li.setAttribute('data-bs-target','#carousel'); li.setAttribute('data-bs-slide-to', i); li.setAttribute('aria-label','Slide '+(i+1)); if(i===0){li.className='active'; li.setAttribute('aria-current','true');}
      carInd.appendChild(li);
      const item = document.createElement('div'); item.className = 'carousel-item' + (i===0?' active':'');
      const img = document.createElement('img'); img.className='d-block w-100 rounded'; img.alt=data.nombre+' '+(i+1); img.src=src;
      item.appendChild(img); carInner.appendChild(item);
    });
    data.datos.forEach(d => {
      const li = document.createElement('li'); li.className='list-group-item'; li.textContent=d; modalDatos.appendChild(li);
    });
    modal.show();
  }));
})();
</script>
</body>
</html>
