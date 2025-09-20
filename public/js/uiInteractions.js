function showToast(type, message) {
    if (!document.getElementById('toast-container')) {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed top-5 right-5 z-50 flex flex-col gap-3'; 
        document.body.appendChild(container);
    }

    const icons = {
        success: {
            icon: `<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/></svg>`,
            color: 'text-green-500 bg-green-100 '
        },
        danger: {
            icon: `<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z"/></svg>`,
            color: 'text-red-500 bg-red-100 '
        },
        warning: {
            icon: `<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 15a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1-4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0v5Z"/></svg>`,
            color: 'text-orange-500 bg-orange-100 '
        }
    };

    // Fallback jika type tidak ditemukan
    const iconData = icons[type] || icons['danger'];

    const toast = $(`
        <div class="flex items-center w-full max-w-xs p-4 text-gray-500 bg-white rounded-lg shadow-sm border border-gray-200 " role="alert">
            <div class="inline-flex items-center justify-center shrink-0 w-8 h-8 ${iconData.color} rounded-lg">
                ${iconData.icon}
                <span class="sr-only">${type} icon</span>
            </div>
            <div class="ms-3 text-sm font-normal">${message}</div>
            <button type="button" class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 " aria-label="Close">
                <span class="sr-only">Close</span>
                <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
            </button>
        </div>
    `);

    $('#toast-container').append(toast);

    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.fadeOut(300, function() {
            $(this).remove();
        });
    }, 3000);

    // Manual close
    toast.find('button').on('click', function() {
        toast.fadeOut(200, function() {
            $(this).remove();
        });
    });
}
function showConfirm(message = "Are you sure?", options = {}) {
  return new Promise((resolve, reject) => {
    const confirmText = options.confirmText || "Yes, I'm sure";
    const cancelText = options.cancelText || "No, cancel";

    let modal = document.getElementById("deleteModal");

    if (!modal) {
      // Tambahkan modal baru
      $('body').append(`
        <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center">
          <!-- Overlay -->
          <div class="absolute inset-0 bg-black bg-opacity-50"></div>

          <!-- Modal content -->
          <div class="relative z-10 p-6 w-full mx-4 max-w-md bg-white rounded-lg shadow  text-center">
            <button type="button" class="close-btn absolute top-3 right-3 text-gray-400 hover:text-gray-900 ">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
              </svg>
            </button>
            <svg class="mx-auto mb-3.5 w-12 h-12 text-gray-400 " fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            <p class="modal-message mb-4 text-gray-500 ">${message}</p>
            <div class="flex justify-center gap-4 mt-5">
              <button class="cancel-btn px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 ">
                ${cancelText}
              </button>
              <button class="confirm-btn px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 ">
                ${confirmText}
              </button>
            </div>
          </div>
        </div>
      `);

      modal = document.getElementById("deleteModal");
    } else {
      // Update isi jika sudah ada modal sebelumnya
      $(modal).find(".modal-message").text(message);
      $(modal).find(".confirm-btn").text(confirmText);
      $(modal).find(".cancel-btn").text(cancelText);
    }

    // Tampilkan modal
    $(modal).removeClass("hidden").addClass("flex");

    const cleanup = () => {
      $(modal).addClass("hidden").removeClass("flex");
    };

    // Konfirmasi
    $(modal).find(".confirm-btn").off("click").on("click", () => {
      cleanup();
      resolve(true);
    });

    // Batal / tutup
    $(modal).find(".cancel-btn, .close-btn").off("click").on("click", () => {
      cleanup();
      reject(false);
    });

    // Klik di luar modal juga tutup (optional)
    $(modal).off("click").on("click", function (e) {
      if (e.target === modal) {
        cleanup();
        reject(false);
      }
    });
  });
}

function validateLength(selector, min, max) {
  const el = document.querySelector(selector);

  if (!el) {
    console.warn('Element not found:', selector);
    return;
  }

  if (!(el instanceof HTMLInputElement || el instanceof HTMLTextAreaElement)) {
    throw new Error("Only input or textarea elements are supported.");
  }

  // Cek apakah sudah dibungkus dan ada counter
  if (el.dataset.lengthValidated === "true") {
    // Update counter langsung saja
    const counter = el.parentNode.querySelector('.char-counter');
    if (counter) {
      const value = el.value.slice(0, max);
      el.value = value;
      counter.textContent = `${value.length}/${max}`;
    }
    return;
  }

  // Buat wrapper div untuk positioning
  const wrapper = document.createElement('div');
  wrapper.style.position = 'relative';
  wrapper.style.display = 'inline-block';
  wrapper.style.width = el.offsetWidth ? el.offsetWidth + 'px' : '100%';

  // Sisipkan wrapper ke DOM
  el.parentNode.insertBefore(wrapper, el);
  wrapper.appendChild(el);

  // Tambahkan padding kanan agar teks tidak menabrak counter
  el.style.boxSizing = 'border-box';
  el.style.paddingRight = '50px';
  el.style.width = '100%';

  // Buat elemen counter
  const counter = document.createElement('div');
  counter.className = 'char-counter';
  counter.style.position = 'absolute';
  counter.style.bottom = '4px';
  counter.style.right = '8px';
  counter.style.fontSize = '0.8em';
  counter.style.color = '#888';
  counter.style.pointerEvents = 'none';
  counter.style.fontFamily = 'sans-serif';

  wrapper.appendChild(counter);

  // Fungsi update
  function updateCounter() {
    let value = el.value;

    // Kalau kelebihan, potong
    if (value.length > max) {
      value = value.slice(0, max);
      el.value = value;
    }

    counter.textContent = `${value.length}/${max}`;
  }

  // Pasang listener
  el.addEventListener('input', updateCounter);
  el.addEventListener('focus', updateCounter);
  el.addEventListener('blur', updateCounter);

  // Tandai bahwa input sudah di-setup
  el.dataset.lengthValidated = "true";

  // Set awal
  updateCounter();
}

function capitalizeFirstLetter(text) {
  return text.charAt(0).toUpperCase() + text.slice(1);
}

function dateFormat(dateStr) {
  if (!dateStr) return '';

  const isoMatch = dateStr.match(/^(\d{4})-(\d{2})-(\d{2})[T ]/);
  if (isoMatch) {
    const [_, year, month, day] = isoMatch;
    return formatDateParts(day, month, year);
  }

  const normalized = dateStr.replace(/[\/\.]/g, '-');
  const parts = normalized.split('-');
  let day, month, year;

  if (parts.length !== 3) return dateStr;

  if (parts[0].length === 4) {
    year = parts[0];
    month = parts[1];
    day = parts[2];
  } else {
    day = parts[0];
    month = parts[1];
    year = parts[2];
  }

  return formatDateParts(day, month, year);
}

function formatDateParts(day, month, year) {
  const bulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
  const monthIndex = parseInt(month, 10) - 1;
  if (monthIndex < 0 || monthIndex > 11) return `${day}-${month}-${year}`;
  return `${parseInt(day, 10)} ${bulan[monthIndex]} ${year}`;
}