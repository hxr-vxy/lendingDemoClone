@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | Lending Demo</title>
    </head>
    <body>
        <header>
            <div>
                <span>Lending Demo</span>

                <nav aria-label="Main navigation">
                    <a href="{{ route('debtors.index') }}"
                        @if (request()->routeIs('debtors.*')) aria-current="page" @endif>
                        Debtors
                    </a>
                    <a href="{{ route('loans.index') }}"
                        @if (request()->routeIs('loans.*')) aria-current="page" @endif>
                        Loans
                    </a>
                    <a href="{{ route('daily-collection.index') }}"
                        @if (request()->routeIs('daily-collection.*')) aria-current="page" @endif>
                        Daily Collection
                    </a>
                </nav>
            </div>
        </header>

        <main>
            {{ $slot }}
        </main>
    </body>
</html>
