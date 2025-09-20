<div id="overlay" class="{{ request()->is('stock-report') ? 'no-print' : '' }} fixed inset-0 bg-black bg-opacity-50 z-10  md:hidden hidden"></div>

<!-- Sidebar -->
<div class="sidebar fixed top-0 left-0 h-screen w-64 bg-emerald-800 text-white py-7 px-2 space-y-6 transform -translate-x-full transition-transform duration-300 ease-in-out md:relative md:translate-x-0 md:z-auto md:h-auto md:w-64 z-20 flex flex-col no-print" id="sidebar">
<!-- Brand -->
<div class="flex items-center space-x-2 px-4">
<i class="fas fa-boxes text-emerald-300 text-2xl"></i>
<span class="text-2xl font-extrabold">InventoriKu</span>
</div>

<!-- Navigation -->
<nav>
<a href="/dashboard"
   class="{{ request()->is('dashboard') ? 'bg-emerald-900 text-white' : 'hover:bg-emerald-700 hover:text-white' }} py-2.5 px-4 rounded transition duration-200 flex items-center space-x-2">
   <i class="fas fa-chart-pie"></i>
   <span>Dashboard</span>
</a>

<a href="/stock-input"
   class="{{ request()->is('stock-input') ? 'bg-emerald-900 text-white' : 'hover:bg-emerald-700 hover:text-white' }} py-2.5 px-4 rounded transition duration-200 flex items-center space-x-2">
   <i class="fas fa-exchange-alt"></i>
   <span>Input Stok</span>
</a>

<a href="/item-category"
   class="{{ request()->is('item-category') ? 'bg-emerald-900 text-white' : 'hover:bg-emerald-700 hover:text-white' }} py-2.5 px-4 rounded transition duration-200 flex items-center space-x-2">
   <i class="fas fa-warehouse"></i>
   <span>Kategori Barang</span>
</a>

<a href="/list-of-items"
   class="{{ request()->is('list-of-items') ? 'bg-emerald-900 text-white' : 'hover:bg-emerald-700 hover:text-white' }} py-2.5 px-4 rounded transition duration-200 flex items-center space-x-2">
   <i class="fas fa-box"></i>
   <span>Daftar Barang</span>
</a>

<a href="/stock-report"
   class="{{ request()->is('stock-report') ? 'bg-emerald-900 text-white' : 'hover:bg-emerald-700 hover:text-white' }} py-2.5 px-4 rounded transition duration-200 flex items-center space-x-2">
   <i class="fas fa-file-alt"></i>
   <span>Laporan Stok</span>
</a>

<a href="/search-for-items"
   class="{{ request()->is('search-for-items') ? 'bg-emerald-900 text-white' : 'hover:bg-emerald-700 hover:text-white' }} py-2.5 px-4 rounded transition duration-200 flex items-center space-x-2">
   <i class="fas fa-search"></i>
   <span>Pencarian Barang</span>
</a>

<a href="/backup-and-restore"
   class="{{ request()->is('backup-and-restore') ? 'bg-emerald-900 text-white' : 'hover:bg-emerald-700 hover:text-white' }} py-2.5 px-4 rounded transition duration-200 flex items-center space-x-2">
   <i class="fas fa-database"></i>
   <span>Cadangan & Pemulihan</span>
</a>

<a href="/account"
   class="{{ request()->is('account') ? 'bg-emerald-900 text-white' : 'hover:bg-emerald-700 hover:text-white' }} py-2.5 px-4 rounded transition duration-200 flex items-center space-x-2">
   <i class="fas fa-user-cog"></i>
   <span>Manajemen Akun</span>
</a>

<button id="logout-btn" class="py-2.5 px-4 rounded transition duration-200 hover:bg-emerald-700 hover:text-white flex items-center space-x-2 w-full">
<i class="fas fa-sign-out-alt"></i>
<span>Logout</span>
</button>

</nav>
</div>
<input type="hidden" id="csrf-token" value="{{ csrf_token() }}">

<script>
$(document).ready(function() {
$('#menu-toggle').click(function() {
$('#sidebar').toggleClass('-translate-x-full translate-x-0');
$('#overlay').toggleClass('hidden block');
});
$('#overlay').click(function() {
$(this).addClass('hidden').removeClass('block');
$('#sidebar').addClass('-translate-x-full').removeClass('translate-x-0');
});
});
$("#logout-btn").click(function(){
	showConfirm('Yakin ingin keluar dari sesi ini?', {
    confirmText: 'Keluar',
    cancelText: 'Batal'
  }).then(()=>{
    $.ajax({
      url: '/logout',
      type: 'POST',
      headers: {
    'X-CSRF-TOKEN': $('#csrf-token').val()
  },
success: function (res) {
if (res.success) {
          window.location.href = "/login";
        } else {
          showToast('error','Logout gagal');
        }
},
error: function (xhr, status, error) {
  showToast('error', 'Logout gagal');
}

   });
  }).catch(() => {
 showToast('warning', 'Logout dibatalkan.');
  });
 

})

</script>