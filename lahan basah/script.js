// Progress Bar Scroll
let quizOpened = false; // Menyimpan status kuis (terbuka atau belum)
let progressPercent = 0; // Menyimpan persentase progres untuk mencegah progress bar berkurang

window.addEventListener("scroll", function () {
    const progressBar = document.getElementById("progress-bar");
    const scrollTop = window.scrollY; // Jumlah scroll ke atas
    const scrollHeight = document.body.scrollHeight - window.innerHeight; // Total scrollable height
    const newScrollPercent = (scrollTop / scrollHeight) * 100; // Persentase scroll

    // Menentukan progres maksimal (tidak lebih dari 100%)
    if (newScrollPercent > progressPercent) {
        progressPercent = newScrollPercent;
    }

    // Perbarui lebar progress bar
    progressBar.style.width = progressPercent + "%";

    // Cek apakah pengguna telah mencapai akhir halaman
    const submitBtn = document.getElementById("lanjut-quiz-btn");

    if (scrollTop + window.innerHeight >= document.body.scrollHeight - 10) {
        submitBtn.disabled = false; // Aktifkan tombol Lanjut Kuis
    }
});

// Fungsi untuk menampilkan kuis setelah tombol ditekan
function showQuiz() {
    document.getElementById("kuis").style.display = "block"; // Menampilkan kuis
    document.getElementById("tombol-kuis").style.display = "none"; // Menyembunyikan tombol "Lanjut Kuis"
}

// Fungsi untuk menghitung skor
function calculateScore(event) {
    event.preventDefault(); // Mencegah pengiriman form agar skor dapat dihitung

    const correctAnswers = {
        q1: "Gambut",
        q2: "Pengapuran"
    };

    let score = 0;

    // Mengambil semua jawaban
    const q1Answer = document.querySelector('input[name="q1"]:checked');
    const q2Answer = document.querySelector('input[name="q2"]:checked');

    // Memeriksa jawaban dan memberikan poin
    if (q1Answer && q1Answer.value === correctAnswers.q1) {
        score++;
    }
    if (q2Answer && q2Answer.value === correctAnswers.q2) {
        score++;
    }

    // Menampilkan hasil skor
    document.getElementById("score").textContent = score + " dari 2"; // Menampilkan skor
    document.getElementById("result").style.display = "block"; // Menampilkan hasil
}
