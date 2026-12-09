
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
        content="Explore the UBNHS Library, featured books, learning spaces, library calendar, and services."
    >

    <title>Home | UBNHS Library</title>

    <link
        rel="icon"
        type="image/png"
        href="{{ asset('images/school-logo.png') }}"
    >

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

    @viteReactRefresh
    @vite('resources/js/public-react/main.jsx')
</head>

<body style="margin: 0;">
    <div id="react-root"></div>
</body>
</html>
