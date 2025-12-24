<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
    <x-admin.success/>
    <h2 class="text-2xl font-bold mb-6 text-center text-blue-600">Admin Login</h2>
    
    <form class="flex flex-col gap-4" method="post" action="{{route('admin-login-submit')}}">
      @csrf
      <!-- Email -->
      <div>
        <label class="block mb-1 font-semibold">Email</label>
        <input name="email" type="email" placeholder="Enter email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <x-admin.validate field='email'/>
      </div>

      <!-- Password -->
      <div>
        <label class="block mb-1 font-semibold">Password</label>
        <input name="password" type="password" placeholder="Enter password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <x-admin.validate field='password'/>

      </div>

   

      <!-- Submit Button -->
      <button type="submit" class="bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition-colors mt-2">Login</button>
    </form>

    <p class="text-sm text-center mt-4">Don't have an account? <a href="{{route('admin-signup')}}" class="text-blue-500 hover:underline">Sign Up</a></p>
  </div>

</body>
</html>
