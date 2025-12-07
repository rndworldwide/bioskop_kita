// script.js — Booking page seat manager (fixed & complete)

document.addEventListener('DOMContentLoaded', function () {
  const seatMap      = document.getElementById('seatMap');
  const filmInput    = document.getElementById('filmSelect');
  const kursiInput   = document.getElementById('kursiTerpilih');
  const jumlahInput  = document.getElementById('jumlahTiket');
  const confirmBtn   = document.getElementById('confirmBtn');

  const REFRESH_INTERVAL_MS = 10000;
  const ROWS          = ['A', 'B', 'C', 'D', 'E'];
  const SEATS_PER_ROW = 8;

  let currentBooked   = [];
  let userSelected    = [];
  let lastLoadedFilm  = '';

  // ========== Helper Functions ==========
  function normalizeSeat(s) {
    return String(s || '').trim().toUpperCase();
  }

  function arrayHas(arr, v) {
    return arr.indexOf(v) !== -1;
  }

  function setConfirmEnabled(enabled) {
    if (!confirmBtn) return;
    if (enabled) {
      confirmBtn.removeAttribute('disabled');
      confirmBtn.classList.remove('disabled');
      confirmBtn.style.background = '#ffcb05';
      confirmBtn.style.cursor = 'pointer';
    } else {
      confirmBtn.setAttribute('disabled', 'disabled');
      confirmBtn.classList.add('disabled');
      confirmBtn.style.background = '#666';
      confirmBtn.style.cursor = 'not-allowed';
    }
  }

  // ========== Render Seat Map ==========
  function renderSeats(bookedSeats = []) {
    const booked = (Array.isArray(bookedSeats) ? bookedSeats : (bookedSeats.taken || [])).map(normalizeSeat);
    currentBooked = booked;

    if (!seatMap) return;
    seatMap.innerHTML = '';

    ROWS.forEach(row => {
      const rowDiv = document.createElement('div');
      rowDiv.className = 'row';

      for (let i = 1; i <= SEATS_PER_ROW; i++) {
        const code = `${row}${i}`;
        const seatEl = document.createElement('div');
        seatEl.className = 'seat';
        seatEl.textContent = code;
        seatEl.dataset.seat = code;

        if (arrayHas(currentBooked, code)) {
          seatEl.classList.add('booked');
          seatEl.title = 'Sudah dibooking';
        } else {
          if (arrayHas(userSelected, code)) {
            seatEl.classList.add('selected');
          }
          seatEl.addEventListener('click', () => handleSeatClick(seatEl));
        }
        rowDiv.appendChild(seatEl);
      }
      seatMap.appendChild(rowDiv);
    });

    updateSelectionState();
  }

  // ========== Handle Seat Click ==========
  function handleSeatClick(seatEl) {
    if (!seatEl) return;
    const code = normalizeSeat(seatEl.dataset.seat || seatEl.textContent);

    if (arrayHas(currentBooked, code)) {
      alert('❌ Kursi ini sudah dibooking, silakan pilih kursi lain.');
      const idx = userSelected.indexOf(code);
      if (idx !== -1) {
        userSelected.splice(idx, 1);
        updateSelectionState();
      }
      return;
    }

    if (seatEl.classList.contains('selected')) {
      seatEl.classList.remove('selected');
      const idx = userSelected.indexOf(code);
      if (idx !== -1) userSelected.splice(idx, 1);
    } else {
      seatEl.classList.add('selected');
      if (!arrayHas(userSelected, code)) userSelected.push(code);
    }

    updateSelectionState();
  }

  // ========== Update Selection State ==========
  function updateSelectionState() {
    userSelected = userSelected.map(normalizeSeat).filter(Boolean);

    if (kursiInput) kursiInput.value = userSelected.join(', ');
    if (jumlahInput) jumlahInput.value = userSelected.length;

    const enable = (userSelected.length > 0) && (kursiInput && kursiInput.value.trim() !== '');
    setConfirmEnabled(enable);
  }

  // ========== Load Booked Seats from Server ==========
  async function loadBookedSeatsForFilm(film) {
    if (!film) {
      renderSeats([]);
      return;
    }
    lastLoadedFilm = film;

    try {
      // Sesuaikan path dengan struktur folder: /bioskop_kita/actions/getbookedseat.php
      const base = '/bioskop_kita/actions/getbookedseat.php';
      const url  = base + '?film=' + encodeURIComponent(film);
      const res  = await fetch(url, { cache: 'no-store' });

      if (!res.ok) throw new Error('HTTP ' + res.status);

      const data = await res.json();
      let taken = [];

      if (Array.isArray(data)) {
        taken = data;
      } else if (data && Array.isArray(data.taken)) {
        taken = data.taken;
      } else if (data && Array.isArray(data.data)) {
        taken = data.data;
      } else {
        for (const k in data) {
          if (Array.isArray(data[k])) {
            taken = data[k];
            break;
          }
        }
      }

      const normalizedTaken = taken.map(normalizeSeat);
      const newlyBooked = userSelected.filter(s => normalizedTaken.indexOf(s) !== -1);

      if (newlyBooked.length > 0) {
        userSelected = userSelected.filter(s => normalizedTaken.indexOf(s) === -1);
        alert('⚠️ Beberapa kursi yang Anda pilih telah diambil oleh orang lain: ' + newlyBooked.join(', ') + '. Silakan pilih kursi lain.');
      }

      renderSeats(normalizedTaken);
    } catch (err) {
      console.error('Gagal memuat kursi:', err);
      if (seatMap) {
        seatMap.innerHTML = '<p style="color:red; text-align:center;">Gagal memuat kursi untuk film ini.</p>';
      }
    }
  }

  // ========== Get Film from Input or URL ==========
  function getInitialFilmValue() {
    let film = '';
    if (filmInput && filmInput.value && filmInput.value.trim() !== '') {
      film = filmInput.value.trim();
    }
    if (!film) {
      const params = new URLSearchParams(window.location.search);
      if (params.has('film')) {
        film = params.get('film');
      }
    }
    return film;
  }

  // ========== Event Listeners ==========
  if (filmInput) {
    filmInput.addEventListener('change', function () {
      const f = filmInput.value.trim();
      userSelected = [];
      loadBookedSeatsForFilm(f);
    });
  }

  // ========== Initialize ==========
  const initialFilm = getInitialFilmValue();
  if (initialFilm) {
    loadBookedSeatsForFilm(initialFilm);
  } else {
    renderSeats([]);
  }

  // Auto-refresh setiap 10 detik
  setInterval(() => {
    const filmToCheck = lastLoadedFilm || getInitialFilmValue();
    if (filmToCheck) loadBookedSeatsForFilm(filmToCheck);
  }, REFRESH_INTERVAL_MS);

  // Update state saat input berubah
  document.addEventListener('input', function (e) {
    if (!e.target) return;
    if (['jumlahTiket', 'kursiTerpilih', 'nama', 'namaInput'].indexOf(e.target.id) !== -1) {
      updateSelectionState();
    }
  });

  // Pastikan tombol submit
  if (confirmBtn && confirmBtn.getAttribute('type') !== 'submit') {
    try {
      confirmBtn.setAttribute('type', 'submit');
    } catch (e) {}
  }

  updateSelectionState();
});
