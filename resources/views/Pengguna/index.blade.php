@extends('layout')

@section('content')

<style>
/* ===== Welcome Page Styles ===== */
.welcome-container {
  min-height: 60vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 4rem 1rem;
  background: linear-gradient(135deg, #f7f9fc, #eef6ff);
}

.card {
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(12, 20, 30, 0.08);
  padding: 2rem;
  max-width: 900px;
  width: 100%;
  text-align: center;
  animation: fadeUp .6s ease forwards;
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.title {
  font-size: 2.25rem;
  margin-bottom: 0.25rem;
  color: #0f172a;
}

.subtitle {
  color: #475569;
  margin-bottom: 1.25rem;
}

.button-row {
  display: flex;
  gap: 1rem;
  justify-content: center;
  margin-top: 1.25rem;
  flex-wrap: wrap;
}

.btn {
  min-width: 220px;
  padding: 0.9rem 1.2rem;
  border-radius: 10px;
  border: none;
  cursor: pointer;
  font-weight: 600;
  transition: all .18s ease;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  justify-content: center;
}

.btn:hover {
  transform: translateY(-3px);
}

.btn-android {
  background: linear-gradient(90deg, #A0F0A0, #56C568);
  color: #052e13;
}

.btn-iphone {
  background: linear-gradient(90deg, #dbeafe, #c7e0ff);
  color: #042042;
}

.btn.selected {
  outline: 3px solid rgba(59,130,246,0.25);
}

.choice-summary {
  margin-top: 1rem;
  color: #334155;
}

.small {
  font-size: 0.9rem;
  color: #64748b;
}

/* ===== Continue Button ===== */
.action-continue {
  margin-top: 1.2rem;
  display: inline-block;
  padding: 0.7rem 1.2rem;
  border-radius: 8px;
  background: #3b82f6;
  color: #fff;
  font-weight: 600;
  text-decoration: none;
  transition: .2s;
}

.action-continue:hover {
  background: #2563eb;
}

/* Disabled state */
.action-continue.disabled {
  background: #94a3b8;
  pointer-events: none;
  opacity: 0.6;
}

@media (max-width:600px) {
  .title { font-size: 1.6rem; }
  .btn { min-width: 160px; }
}
</style>

<div class="welcome-container">
  <div class="card" role="main">
    <h1 class="title">Selamat Datang di RentalHp</h1>
    <p class="subtitle">
      Pilih jenis ponsel yang ingin Anda pinjam.
    </p>

    <div class="button-row">
      <button id="btn-android" class="btn btn-android">
        Android
      </button>

      <button id="btn-iphone" class="btn btn-iphone">
        iPhone
      </button>
    </div>

    <div id="choiceInfo" class="choice-summary">
      <div class="small">
        Silakan pilih Android atau iPhone untuk melanjutkan.
      </div>
    </div>

    <a id="continueLink"
       href="#"
       class="action-continue disabled"
       aria-disabled="true">
      Lanjutkan
    </a>
  </div>
</div>

<script>
(function(){
  const androidBtn = document.getElementById('btn-android');
  const iphoneBtn  = document.getElementById('btn-iphone');
  const info       = document.getElementById('choiceInfo');
  const continueLink = document.getElementById('continueLink');

  function select(type) {
    androidBtn.classList.remove('selected');
    iphoneBtn.classList.remove('selected');

    if (type === 'android') {
      androidBtn.classList.add('selected');
      info.innerHTML = `
        Anda memilih <strong>Android</strong><br>
        <span class="small">Harga mulai Rp20.000 / hari</span>
      `;
      continueLink.href = "{{ route('hp.index.android') }}";
    } else {
      iphoneBtn.classList.add('selected');
      info.innerHTML = `
        Anda memilih <strong>iPhone</strong><br>
        <span class="small">Harga mulai Rp50.000 / hari</span>
      `;
      continueLink.href = "{{ route('hp.index.iphone') }}";
    }

    continueLink.classList.remove('disabled');
    continueLink.setAttribute('aria-disabled', 'false');
  }

  androidBtn.addEventListener('click', () => select('android'));
  iphoneBtn.addEventListener('click', () => select('iphone'));
})();
</script>

@endsection
