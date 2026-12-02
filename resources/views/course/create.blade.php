<x-layouts.app>
    <x-navbar />

    <h1>Create Course</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf
        @include('course._form')
        <button type="submit">Create Course</button>
    </form>
</x-layouts.app>