@vite(['resources/css/app.css'])

<body class="container mx-auto">
    <form action="{{ route('storeOcena') }}" method="POST" class="flex flex-col gap-4 mt-10">
        @csrf
        <input required class="border border-gray-200 outline-none p-2 rounded-md" name="ocena" type="number" placeholder="Upisi ocenu" />
        @if($errors->has('ocena'))
            <p class="text-red-500 text-sm">{{ $errors->first('ocena') }}</p>
        @endif
        <input required class="border border-gray-200 outline-none p-2 rounded-md" name="predmet" placeholder="Upisi predmet" />
        @if($errors->has('predmet'))
            <p class="text-red-500 text-sm">{{ $errors->first('predmet') }}</p>
        @endif
        <input required class="border border-gray-200 outline-none p-2 rounded-md" name="profesor" placeholder="Upisi profesora" />
        @if($errors->has('profesor'))
            <p class="text-red-500 text-sm">{{ $errors->first('profesor') }}</p>
        @endif
        <button class="bg-blue-500 p-2 rounded-md text-white" type="submit">Submit</button>
    </form>
</body>
