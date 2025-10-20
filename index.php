<?php
// Pastikan untuk menambahkan logika PHP yang diperlukan di sini
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Elearning Smk Sirajul Falah</title>
    <link rel="icon" type="image/png" href="image/logo.png" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet" />
    <style>
        /* Efek Fade-In */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fade-in.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="font-roboto bg-gray-100">
    <?php
    // Header Section
    ?>
    <header class="relative">
        <!-- logo mode mobile -->
        <img alt="Background image of SMK SIRAJUL FALAH school building" class="w-full h-screen object-cover" src="<?php echo 'image/sekolah.jpg'; ?>" width="1920" height="1080" />
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center px-4">
            <div class="md:hidden flex flex-col items-center mb-8 transform translate-y-15">
                <img src="<?php echo 'image/logo.png'; ?>" alt="Logo SMK Sirajul Falah Parung" class="w-24 h-24 sm:w-28 sm:h-28 md:w-32 md:h-32 object-contain scale-125">
            </div>
            <h2 class="text-xl md:text-3xl lg:text-4xl font-semibold mt-21 fade-in">Selamat Datang di Elearning</h2>
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold mt-4 fade-in">SMK SIRAJUL FALAH PARUNG</h1>
            <button onclick="scrollToAbout()"
                class="text-white text-xs py-2 px-2 rounded-full mt-6 fade-in border border-white bg-transparent transition duration-300 hover:bg-white hover:text-gray-900">SELENGKAPNYA</button>

        </div>
        <!-- logo mode dekstop -->
        <div class="hidden md:block absolute top-[-20px] left-20 -translate-x-1/2 p-10">
            <div class="flex flex-col items-center">
                <img src="<?php echo 'image/logo.png'; ?>" alt="Logo SMK Sirajul Falah Parung" class="w-20 h-20 object-contain scale-125">
            </div>
        </div>
        <nav class="absolute top-0 right-0 p-4">
            <!-- Tombol Hamburger -->
            <button id="menu-btn" class="text-white text-2xl md:hidden focus:outline-none">
                ☰
            </button>

            <!-- Menu -->
            <ul id="menu" class="hidden flex-col absolute top-12 right-4 bg-gray-800 text-white rounded-lg shadow-lg p-4 space-y-2 
                 md:flex md:flex-row md:space-x-6 md:relative md:bg-transparent md:shadow-none md:items-center md:top-0 md:right-0">
                <li><a class="block px-4 py-2 md:px-0 md:py-0 mt-2 whitespace-nowrap hover:bg-gray-700 rounded md:hover:bg-transparent md:hover:underline cursor-pointer" onclick="scrollToAbout()">Tentang Kami</a></li>
                <li><a class="block px-4 py-2 md:px-0 md:py-0 whitespace-nowrap hover:bg-gray-700 rounded md:hover:bg-transparent md:hover:underline cursor-pointer" onclick="scrollToAbout()">Fitur Unggulan</a></li>
                <li><a class="block px-4 py-2 md:px-0 md:py-0 hover:bg-gray-700 rounded md:hover:bg-transparent md:hover:underline cursor-pointer" onclick="toggleCalendarPopup()">Kalender</a></li>
                <li><a class="block px-4 py-2 md:px-0 md:py-0 hover:bg-gray-700 rounded md:hover:bg-transparent md:hover:underline" href="login.php">Login/Register</a></li>
            </ul>
        </nav>

        <script>
            const menuBtn = document.getElementById('menu-btn');
            const menu = document.getElementById('menu');

            // Toggle menu saat tombol hamburger diklik
            menuBtn.addEventListener('click', (event) => {
                menu.classList.toggle('hidden');
                event.stopPropagation(); // Mencegah event ini diteruskan ke dokumen
            });

            // Menutup menu saat klik di luar menu
            document.addEventListener('click', (event) => {
                if (!menu.contains(event.target) && !menuBtn.contains(event.target)) {
                    menu.classList.add('hidden');
                }
            });
        </script>


    </header>
    <?php
    // About Us Section
    ?>
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 id="tentang-kami" class="text-3xl font-bold text-center text-gray-800 mb-8 fade-in">Tentang Kami</h2>
            <p class="text-gray-600 text-center max-w-2xl mx-auto fade-in">
                SMK SIRAJUL FALAH PARUNG terus berinovasi dalam dunia pendidikan dengan menghadirkan sistem E-Learning yang modern dan interaktif. Melalui platform digital, kami memastikan setiap siswa mendapatkan akses pembelajaran yang fleksibel, efektif, dan sesuai dengan perkembangan teknologi.
            </p>
        </div>
    </section>


    <!-- Pop-up Kalender -->
    <div id="calendarPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-500 ease-in-out">
        <div class="bg-[#1a1f2b] p-6 rounded-2xl shadow-2xl w-96 transform scale-90 transition-transform duration-500 ease-in-out border border-gray-600 text-white">
            <h2 class="text-3xl font-bold text-white mb-4 text-center">Kalender</h2>
            <div class="relative flex flex-col items-center">
                <div class="bg-[#2d3748] text-white py-2 px-4 rounded-t-lg text-center w-full font-bold flex justify-between items-center">
                    <button onclick="prevMonth()" class="text-xl">&#60;</button>
                    <span id="calendarMonth">Februari 2025</span>
                    <button onclick="nextMonth()" class="text-xl">&#62;</button>
                </div>
                <div class="bg-[#1a1f2b] p-4 rounded-b-lg shadow-lg w-full text-center">
                    <table class="w-full text-lg text-white">
                        <thead>
                            <tr>
                                <th>M</th>
                                <th>S</th>
                                <th>S</th>
                                <th>R</th>
                                <th>K</th>
                                <th>J</th>
                                <th>S</th>
                            </tr>
                        </thead>
                        <tbody id="calendarDays">
                            <!-- Hari akan di-generate oleh JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <button onclick="toggleCalendarPopup()" class="mt-5 w-full px-4 py-2 bg-[#2d3748] text-white rounded-lg hover:bg-[#3c475a] transition-all duration-300 transform hover:scale-105">Tutup</button>
        </div>
    </div>

    <script>
        let currentMonth = new Date().getMonth(); // Ambil bulan saat ini
        let currentYear = new Date().getFullYear();
        const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

        function toggleCalendarPopup() {
            const popup = document.getElementById("calendarPopup");
            popup.classList.toggle("hidden");
            setTimeout(() => {
                popup.classList.toggle("opacity-0");
                popup.querySelector("div").classList.toggle("scale-90");
                popup.querySelector("div").classList.toggle("scale-100");
            }, 10);
            generateCalendar();
        }

        function generateCalendar() {
            const daysContainer = document.getElementById("calendarDays");
            const monthLabel = document.getElementById("calendarMonth");
            daysContainer.innerHTML = "";
            monthLabel.textContent = `${monthNames[currentMonth]} ${currentYear}`;

            const firstDay = new Date(currentYear, currentMonth, 1).getDay();
            const totalDays = new Date(currentYear, currentMonth + 1, 0).getDate();

            let days = "<tr>";
            for (let i = 0; i < firstDay; i++) {
                days += "<td></td>";
            }
            for (let i = 1; i <= totalDays; i++) {
                days += `<td class='p-2 hover:bg-gray-600 cursor-pointer rounded-lg'>${i}</td>`;
                if ((i + firstDay) % 7 === 0) days += "</tr><tr>";
            }
            daysContainer.innerHTML = days + "</tr>";
        }

        function prevMonth() {
            if (currentMonth === 0) {
                currentMonth = 11;
                currentYear--;
            } else {
                currentMonth--;
            }
            generateCalendar();
        }

        function nextMonth() {
            if (currentMonth === 11) {
                currentMonth = 0;
                currentYear++;
            } else {
                currentMonth++;
            }
            generateCalendar();
        }

        // Update kalender setiap hari saat halaman dimuat
        function updateCalendarAutomatically() {
            const today = new Date();
            currentMonth = today.getMonth();
            currentYear = today.getFullYear();
            generateCalendar();
        }

        // Panggil fungsi pertama kali agar kalender diperbarui
        updateCalendarAutomatically();
    </script>


    <main class="container mx-auto py-8 px-6">
        <!-- Container Persegi Panjang di Tengah -->
        <div class="bg-white p-6 text-black text-center py-6 px-4 rounded-lg shadow-lg transition-transform duration-300 ease-in-out hover:scale-105 mb-8 max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold">Fitur Unggulan</h1>
            <p class="text-lg mt-2"><i class="fas fa-chevron-down"></i></p>
        </div>

        <!-- Grid Konten -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-auto">
            <!-- Grid Pertama -->
            <div class="bg-white p-6 rounded-lg shadow-lg transition-transform duration-300 ease-in-out hover:scale-105">
                <div class="flex items-center justify-center mb-4">
                    <i class="fas fa-book-open text-blue-600 text-2xl mr-2"></i>
                    <h2 class="text-xl font-bold text-gray-800 text-center">Materi Lengkap</h2>
                </div>
                <p class="text-gray-600 mb-2 text-center">
                    Akses materi pembelajaran yang lengkap dan terstruktur
                </p>
            </div>

            <!-- Grid Kedua (Di Tengah) -->
            <div class="flex justify-center col-span-1 sm:col-span-2 lg:col-span-1">
                <div class="bg-white p-6 rounded-lg shadow-lg transition-transform duration-300 ease-in-out hover:scale-105 w-full max-w-md">
                    <div class="flex items-center justify-center mb-4">
                        <i class="fas fa-chalkboard text-blue-600 text-2xl mr-2"></i>
                        <h2 class="text-xl font-bold text-gray-800 text-center">Vidio Pembelajaran</h2>
                    </div>
                    <p class="text-gray-600 mb-2 text-center">
                        Tonton video interaktif untuk mempermudah pemahaman materi.
                    </p>
                </div>
            </div>

            <!-- Grid Ketiga -->
            <div class="bg-white p-6 rounded-lg shadow-lg transition-transform duration-300 ease-in-out hover:scale-105">
                <div class="flex items-center justify-center mb-4">
                    <i class="fas fa-pencil-alt text-blue-600 text-2xl mr-2"></i>
                    <h2 class="text-xl font-bold text-gray-800 text-center">Tugas Dan Ujian/Kuis</h2>
                </div>
                <p class="text-gray-600 mb-2 text-center">
                    Kerjakan tugas dan ujian/Kuis secara online dengan sistem penilaian otomatis.
                </p>
            </div>
        </div>
        </div>
    </main>


    <?php
    // Footer Section
    ?>
    <footer class="bg-gray-800 text-white py-3 fade-in">
        <div class="container mx-auto px-4 text-center">
        <p style="font-size: 12px;">Copyright @2025 e-learning. SMK Sirajul Falah Parung.</p>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const elements = document.querySelectorAll(".fade-in");
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("active");
                    }
                });
            }, {
                threshold: 0.2
            });

            elements.forEach((el) => observer.observe(el));
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const popup = document.getElementById("calendarPopup");
            let currentDate = new Date();
            let currentMonth = currentDate.getMonth();
            let currentYear = currentDate.getFullYear();
            const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

            function toggleCalendarPopup() {
                popup.classList.toggle("hidden");
                setTimeout(() => {
                    popup.classList.toggle("opacity-0");
                    popup.querySelector("div").classList.toggle("scale-90");
                    popup.querySelector("div").classList.toggle("scale-100");
                }, 10);
                generateCalendar();
            }

            function generateCalendar() {
                const daysContainer = document.getElementById("calendarDays");
                const monthLabel = document.getElementById("calendarMonth");
                daysContainer.innerHTML = "";
                monthLabel.textContent = `${monthNames[currentMonth]} ${currentYear}`;

                const firstDay = new Date(currentYear, currentMonth, 1).getDay();
                const totalDays = new Date(currentYear, currentMonth + 1, 0).getDate();

                let days = "<tr>";
                for (let i = 0; i < firstDay; i++) {
                    days += "<td></td>";
                }
                for (let i = 1; i <= totalDays; i++) {
                    let isToday = (i === currentDate.getDate() && currentMonth === currentDate.getMonth() && currentYear === currentDate.getFullYear());
                    days += `<td class='p-2 hover:bg-gray-600 cursor-pointer rounded-lg ${isToday ? "bg-[#2d3748] text-white rounded-full" : ""}'>${i}</td>`;
                    if ((i + firstDay) % 7 === 0) days += "</tr><tr>";
                }
                daysContainer.innerHTML = days + "</tr>";
            }

            function prevMonth() {
                currentMonth--;
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                generateCalendar();
            }

            function nextMonth() {
                currentMonth++;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
                generateCalendar();
            }

            function autoUpdateCalendar() {
                setInterval(() => {
                    let now = new Date();
                    if (now.getDate() !== currentDate.getDate() || now.getMonth() !== currentMonth || now.getFullYear() !== currentYear) {
                        currentDate = now;
                        currentMonth = now.getMonth();
                        currentYear = now.getFullYear();
                        generateCalendar();
                    }
                }, 60000); // Cek setiap 60 detik
            }

            window.toggleCalendarPopup = toggleCalendarPopup;
            window.prevMonth = prevMonth;
            window.nextMonth = nextMonth;

            generateCalendar();
            autoUpdateCalendar();
        });
    </script>

    <script>
        function scrollToAbout() {
            document.getElementById('tentang-kami').scrollIntoView({
                behavior: 'smooth'
            });
        }
    </script>


</body>

</html>