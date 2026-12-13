


document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    // Membuka dan menutup sidebar
    if (toggle && sidebar) {

        toggle.addEventListener('click', function () {

            sidebar.classList.toggle('show');

        });

        // Menutup sidebar ketika area luar diklik
        document.addEventListener('click', function (event) {

            if (
                window.innerWidth < 992 &&
                sidebar.classList.contains('show') &&
                !sidebar.contains(event.target) &&
                !toggle.contains(event.target)
            ) {

                sidebar.classList.remove('show');

            }

        });

    }

});
