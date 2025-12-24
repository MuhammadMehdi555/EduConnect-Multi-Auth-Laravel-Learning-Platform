<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Courses</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">
@include('navbar.navbar')
  <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Available Courses</h1>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- COURSE CARD 1 -->
     @foreach($cources as $cource)
    <div class="bg-white rounded-xl shadow p-6 flex flex-col justify-between">
      <div>
        <h2 class="text-xl font-semibold mb-2">{{$cource->title}}</h2>
        <p class="text-gray-700 mb-4">{{$cource->description}}</p>
      </div>
      <a href="{{route('cource-add',$cource->id)}}" class="mt-auto inline-block text-white px-4 py-2 rounded-lg  text-center">
        @if(Auth::guard('student')->user()->cource->contains($cource->id))
  <button class="mt-auto bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
    Leave this course
  </button>        @else
        <button class="mt-auto bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Enroll
        in this course</button>
        @endif    
    </a>
    </div>
 @endforeach

    


  </div>

</body>
</html>
