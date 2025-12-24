<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Signup</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <x-admin.success/>
  <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-blue-600">Admin Sign Up</h2>
    
    <form class="flex flex-col gap-4" method='post' action="{{route('admin-signup-submit')}}">
        @csrf
      <!-- Name -->
      <div>
         <label class="block mb-1 font-semibold">Full Name</label>
        <input name="name" type="text" value="{{old('name')}}" placeholder="Enter full name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
<x-admin.validate field="name"/>
      </div>

      <!-- Email -->
      <div>
        <label class="block mb-1 font-semibold">Email</label>
        <input type="email" name='email' placeholder="Enter email" value="{{old('email')}}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
<x-admin.validate field="email"/>

      </div>

      <!-- Password -->
      <div>
        <label class="block mb-1 font-semibold">Password</label>
        <input type="password" name='password' placeholder="Enter password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
<x-admin.validate field="password"/>

      </div>

      <!-- Confirm Password -->
      <div>
        <label class="block mb-1 font-semibold">Confirm Password</label>
        <input type="password" name='password_confirmation' placeholder="Confirm password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- Phone (optional) -->
      <div>
        <label class="block mb-1 font-semibold">Phone</label>
        <input type="tel" name='phone' value="{{old('phone')}}" placeholder="+92 300 1234567" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
<x-admin.validate field="phone" />


      </div>

      <!-- Submit Button -->
      <button class="bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition-colors mt-2">Sign Up</button>
    </form>

    <p class="text-sm text-center mt-4">Already have an account? <a href="{{route('admin-login')}}" class="text-blue-500 hover:underline">Login</a></p>
  </div>

</body>
</html>
