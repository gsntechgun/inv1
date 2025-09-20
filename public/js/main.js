function focusInput(selector){
setTimeout(()=>{
$(selector).focus();
},20)
}
 function loadCategories(message,selector,act='selected disabled') {
    $.ajax({
      url: '/categories',
      method: 'GET',
      success: function(data) {
        const select = $(selector);
        select.empty();
        select.append(`<option ${act}>${message}</option>`);
        data.forEach(function(cat) {
          select.append(`<option value="${cat.name}">${cat.name}</option>`);
        });
      },
      error: function() {
      showToast("danger",'Gagal mengambil data kategori');
      }
    });
  }

 function loadItems(message,selector,act='selected disabled') {
    $.ajax({
      url: '/items',
      method: 'GET',
      success: function(data) {
        const select = $(selector);
        select.empty();
        select.append(`<option ${act}>${message}</option>`);
        data.data.forEach(function(itm) {
          select.append(`<option data-name="${itm.name}" data-id="${itm.id}" data-code="${itm.code}" data-price="${itm.price}" data-stock="${itm.current_stock}" value="${itm.name} - ${itm.code}">${itm.name} - ${itm.code}</option>`);
        });
      },
      error: function() {
      showToast("danger",'Gagal mengambil data kategori');
      }
    });
  }
  
function previewImg(selectorInput, selectorContainer, selectorThumbnail) {
  const input = document.querySelector(selectorInput);
  const previewContainer = document.querySelector(selectorContainer);
  const previewThumbnail = document.querySelector(selectorThumbnail);
  const errorMessage = document.getElementById('upload-error');


  const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
  const maxSize = 5 * 1024 * 1024; // 5MB

  input.addEventListener('change', function () {
    const file = input.files[0];

    if (!file) {
      previewThumbnail.classList.add('hidden');
      errorMessage.classList.add('hidden');
      return;
    }

    if (!allowedTypes.includes(file.type)) {
      errorMessage.textContent = "File harus berupa JPG, JPEG, PNG, atau WEBP.";
      errorMessage.classList.remove('hidden');
      previewThumbnail.classList.add('hidden');
      return;
    }

    if (file.size > maxSize) {
      errorMessage.textContent = "Ukuran file maksimal 5MB.";
      errorMessage.classList.remove('hidden');
      previewThumbnail.classList.add('hidden');
      return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
      previewThumbnail.src = e.target.result;
      previewThumbnail.classList.remove('hidden');
      errorMessage.classList.add('hidden');
    };
    reader.readAsDataURL(file);
  });
}

function count(data){
$('#count').text(data.length);
}

 function messageActTable(selector,data,message){
  $(selector).html("");
  if(data.length ===0){
$(selector).html(`<p class="text-center my-2">${message}</p>`);  
  }else{
$(selector).html('');  	
  }
  }
  
 /* function initPagination({
  data = [],
  itemsPerPage = 10,
  tableSelector = 'table tbody',
  paginationSelector = '#pagination-container',
  renderRow = () => ''
}) {
  let currentPage = 1;

  function renderTablePage() {
    const start = (currentPage - 1) * itemsPerPage;
    const paginatedData = data.slice(start, start + itemsPerPage);
    const html = paginatedData.map((item, index) => renderRow(item, start + index)).join('');
    $(tableSelector).html(html);
    renderPaginationButtons();
  }

  function renderPaginationButtons() {
    const totalPages = Math.ceil(data.length / itemsPerPage);
    let html = '';

    for (let i = 1; i <= totalPages; i++) {
      html += `<button class="px-3 py-1 mx-1 rounded-md page-btn ${i === currentPage ? 'bg-emerald-600 text-white' : 'bg-white border'}" data-page="${i}">${i}</button>`;
    }

    $(paginationSelector).html(html);
  }

  $(document).off('click', '.page-btn').on('click', '.page-btn', function () {
    currentPage = parseInt($(this).data('page'));
    renderTablePage();
  });

  renderTablePage();
  // Return for external control if needed
  return {
    updateData(newData) {
      data = newData;
      currentPage = 1;
      renderTablePage();
    },
    goToPage(page) {
      currentPage = page;
      renderTablePage();
    }
  };
}*/


function escapeHtml(text) {
  if (typeof text !== 'string') return text;
  return text
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function initPagination({
  data = [],
  itemsPerPage = 10,
  tableSelector = 'table tbody',
  paginationSelector = '#pagination-container',
  renderRow = () => ''
}) {
  let currentPage = 1;

  function renderTablePage() {
    const start = (currentPage - 1) * itemsPerPage;
    const paginatedData = data.slice(start, start + itemsPerPage);
    const html = paginatedData.map((item, index) => renderRow(item, start + index)).join('');
    $(tableSelector).html(html);
    renderPaginationButtons();
  }

  function renderPaginationButtons() {
    const totalPages = Math.ceil(data.length / itemsPerPage);
    let html = '';

    for (let i = 1; i <= totalPages; i++) {
      html += `<button class="px-3 py-1 mx-1 rounded-md page-btn ${i === currentPage ? 'bg-emerald-600 text-white' : 'bg-white border'}" data-page="${i}">${i}</button>`;
    }

    $(paginationSelector).html(html);
  }

  $(document).off('click', '.page-btn').on('click', '.page-btn', function () {
    currentPage = parseInt($(this).data('page'));
    renderTablePage();
  });

  renderTablePage();

  return {
    updateData(newData) {
      data = newData;
      currentPage = 1;
      renderTablePage();
    },
    goToPage(page) {
      currentPage = page;
      renderTablePage();
    }
  };
}

// Contoh pemakaian:
const paginationInstance = initPagination({
  data: items,
  itemsPerPage: 10,
  tableSelector: '#my-table tbody',
  paginationSelector: '#pagination-container',
  renderRow: (item, index) => `
    <tr>
      <td>${index + 1}</td>
      <td>${escapeHtml(item.name)}</td>
      <td>${escapeHtml(item.description)}</td>
    </tr>
  `
});




function toIDR(intNumber) {
  if (typeof intNumber !== 'number') {
    throw new TypeError('Parameter harus berupa angka');
  }

  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(intNumber);
}
