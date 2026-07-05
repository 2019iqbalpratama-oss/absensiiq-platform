@props([
    'items' => [],
])

<nav aria-label="breadcrumb">

    <ol class="breadcrumb float-sm-right">

        @foreach($items as $title => $url)

            @if($loop->last)

                <li class="breadcrumb-item active">

                    {{ $title }}

                </li>

            @else

                <li class="breadcrumb-item">

                    <a href="{{ $url }}">

                        {{ $title }}

                    </a>

                </li>

            @endif

        @endforeach

    </ol>

</nav>