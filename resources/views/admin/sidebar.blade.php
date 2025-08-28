@php
  $active = $active ?? null;
@endphp

<aside class="bg-[#2B6AC9] text-white overflow-y-auto">
  <nav aria-label="Primary" class="py-5">
    <ul class="text-lg">
      <li>
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-4 px-6 py-4 hover:bg-[#1B4A8A] {{ $active==='dashboard' ? 'bg-[#1B4A8A] font-semibold relative' : '' }}">
          <i class="far fa-clock text-2xl"></i><span>Dashboard</span>
          @if($active==='dashboard')<span class="ml-auto text-2xl leading-none">»»</span>@endif
        </a>
      </li>
      <li>
        <a href="{{ route('announcements.index') }}"
           class="flex items-center gap-4 px-6 py-4 hover:bg-[#1B4A8A] {{ $active==='announcements' ? 'bg-[#1B4A8A] font-semibold relative' : '' }}">
          <i class="fas fa-bullhorn text-2xl"></i><span>Announcements</span>
          @if($active==='announcements')<span class="ml-auto text-2xl leading-none">»»</span>@endif
        </a>
      </li>
      <li>
        <a href="{{ route('admin.accounts.index') }}"
           class="flex items-center gap-4 px-6 py-4 hover:bg-[#1B4A8A] {{ $active==='accounts' ? 'bg-[#1B4A8A] font-semibold relative' : '' }}">
          <i class="fas fa-user-cog text-2xl"></i><span>Manage Accounts</span>
          @if($active==='accounts')<span class="ml-auto text-2xl leading-none">»»</span>@endif
        </a>
      </li>
      <li>
        <a href="{{ route('admin.workers.index') }}"
           class="flex items-center gap-4 px-6 py-4 hover:bg-[#1B4A8A] {{ $active==='workers' ? 'bg-[#1B4A8A] font-semibold relative' : '' }}">
          <i class="fas fa-user text-2xl"></i><span>Service Workers</span>
          @if($active==='workers')<span class="ml-auto text-2xl leading-none">»»</span>@endif
        </a>
      </li>
      <li>
        <a href="{{ route('service_requests.index') }}"
           class="flex items-center gap-4 px-6 py-4 hover:bg-[#1B4A8A] {{ $active==='service_requests' ? 'bg-[#1B4A8A] font-semibold relative' : '' }}">
          <i class="fas fa-tint text-2xl"></i><span>Service Requests</span>
          @if($active==='service_requests')<span class="ml-auto text-2xl leading-none">»»</span>@endif
        </a>
      </li>
      <li>
        <a href="{{ route('logout') }}"
           class="flex items-center gap-4 px-6 py-4 hover:bg-[#1B4A8A] {{ $active==='logout' ? 'bg-[#1B4A8A] font-semibold relative' : '' }}">
          <i class="fas fa-sign-out-alt text-2xl"></i><span>Logout</span>
          @if($active==='logout')<span class="ml-auto text-2xl leading-none">»»</span>@endif
        </a>
      </li>
    </ul>
  </nav>
</aside>
