<!-- Top Navbar -->
<nav class="fixed top-0 left-0 right-0 bg-white shadow-md z-50">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex justify-between items-center h-16">

      <!-- Logo / Brand -->
      <div class="text-2xl font-bold text-green-600">
        Dashboard
      </div>

      <!-- Menu Links -->
      <ul class="hidden md:flex space-x-6 font-medium text-gray-700">
        <li><a href="{{route('dashboard')}}" class="hover:text-green-600">Home</a></li>
        <li><a href="{{route('cource')}}" class="hover:text-green-600">Courses</a></li>
        <li><a href="{{route('profile')}}" class="hover:text-green-600">Profile</a></li>

      </ul>

      <!-- Right Side -->
      <div class="flex items-center space-x-4">

        <!-- Logout -->
        <a
          href="{{route('logout')}}"
          class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition"
        >
          Logout
        </a>
      </div>

    </div>
  </div>
</nav>
