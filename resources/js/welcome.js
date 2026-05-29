document.addEventListener('DOMContentLoaded', function() {
    function tampilkanSalam() {
        const elGreeting = document.getElementById("greeting");
        const elWaktu = document.getElementById("waktu");
        const elRentang = document.getElementById("rentang");

        let sekarang = new Date();
        let jam = sekarang.getHours();
        let teks = "", rentang = "";

        if (jam >= 0 && jam <= 10) { teks = "SELAMAT PAGI"; rentang = "00.01 - 10.59"; }
        else if (jam >= 11 && jam <= 13) { teks = "SELAMAT SIANG"; rentang = "11.00 - 13.59"; }
        else if (jam >= 14 && jam <= 17) { teks = "SELAMAT SORE"; rentang = "14.00 - 17.59"; }
        else { teks = "SELAMAT PETANG"; rentang = "18.00 - 00.00"; }

        elGreeting.innerHTML = teks;
        elWaktu.innerHTML = "Waktu: " + sekarang.toLocaleTimeString('id-ID');
        elRentang.innerHTML = "Rentang Waktu: " + rentang;
    }
    setInterval(tampilkanSalam, 1000);
    tampilkanSalam();
});