
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="Discover the UBNHS Library, its history, services, achievements, and learning resources."
    >

    <title>About | UBNHS Library</title>

    <link
        rel="icon"
        type="image/png"
        href="{{ asset('images/school-logo.png') }}"
    >

    {{-- Restore the selected appearance before React loads --}}
    <script>
        try {
            document.documentElement.dataset.theme =
                localStorage.getItem('theme') === 'dark'
                    ? 'dark'
                    : 'light';
        } catch (error) {
            document.documentElement.dataset.theme = 'light';
        }
    </script>

    {{-- React development support --}}
    @viteReactRefresh

    {{-- Shared React entry point --}}
    @vite('resources/js/public-react/main.jsx')
</head>

<body style="margin: 0;">
    <div id="react-root"></div>
</body>
</html>
