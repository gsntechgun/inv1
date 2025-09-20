
<header class="flex justify-between items-center p-4 bg-white shadow inset-0 no-print ">
<button id="menu-toggle" class="text-gray-500 focus:outline-none md:hidden">
<i class="fas fa-bars text-xl"></i>
</button>
<div class="flex items-center space-x-4">
<div class="relative">

</div>
<div class="flex items-center">
<img 
src="{{ !empty($userProfilePhoto) ? $userProfilePhoto : 'https://ui-avatars.com/api/?name=' . urlencode($userFullname) . '&background=10b981&color=fff' }}"
alt="Profile {{ $userFullname }}"
class="h-8 w-8 rounded-full" id="userProfileHeader"
/>

<span class="ml-2 text-sm font-medium" id="userFullnameHeader">
	{{$userFullname}}
	</span>
</div>
</div>
</header>