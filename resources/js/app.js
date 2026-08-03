//
import gsap from "gsap";

document.querySelectorAll(".badge").forEach((badge) => {
    gsap.to(badge, {
        x: "random(-25,25)",
        y: "random(-25,25)",
        duration: 4,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut"
    });
});

document.addEventListener("DOMContentLoaded", function () {
    // Memastikan GSAP tersedia sebelum menjalankan animasi
    if (typeof gsap !== "undefined") {
        gsap.from(".program-card", {
            scrollTrigger: {
                trigger: "#program-grid",
                start: "top 80%", // Animasi mulai saat elemen 80% masuk layar
                toggleActions: "play none none none"
            },
            y: 60,
            opacity: 0,
            duration: 0.8,
            stagger: 0.2, // Efek muncul berurutan antar card
            ease: "power3.out",
            clearProps: "all" // Membersihkan style inline GSAP setelah selesai agar hover CSS tetap lancar
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    if (typeof gsap !== "undefined") {
        // Animasi untuk tombol kembali
        gsap.to(".detail-fade-in", {
            opacity: 1,
            duration: 0.8,
            ease: "power2.out"
        });

        // Animasi gambar meluncur dari bawah
        gsap.fromTo(".detail-slide-up",
            { y: 50, opacity: 0 },
            { y: 0, opacity: 1, duration: 1, ease: "power3.out", delay: 0.2 }
        );

        // Animasi teks konten meluncur dari kanan
        gsap.fromTo(".detail-slide-left",
            { x: 30, opacity: 0 },
            { x: 0, opacity: 1, duration: 1, ease: "power3.out", delay: 0.4 }
        );
    }
});

document.addEventListener("DOMContentLoaded", function () {
    if (typeof gsap !== "undefined") {
        gsap.from(".teacher-card", {
            scrollTrigger: {
                trigger: "#teacher-grid",
                start: "top 85%", // Memicu animasi sedikit lebih awal sebelum card sepenuhnya terlihat
                toggleActions: "play none none none"
            },
            y: 50,
            opacity: 0,
            duration: 0.8,
            stagger: 0.15, // Muncul bergantian dengan jeda 0.15 detik
            ease: "back.out(1.2)", // Memberikan efek memantul (bouncing) yang halus di akhir animasi
            clearProps: "all"
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    if (typeof gsap !== "undefined") {

        // Menganimasi setiap baris fasilitas secara individual
        gsap.utils.toArray('.facility-row').forEach((row, index) => {

            // Menentukan apakah ini urutan genap atau ganjil (berdasarkan index array 0-based)
            let isEven = index % 2 !== 0;
            let imgCol = row.querySelector('.facility-image');
            let textCol = row.querySelector('.facility-text');

            // Animasi Gambar meluncur dari samping
            gsap.from(imgCol, {
                scrollTrigger: {
                    trigger: row,
                    start: "top 80%",
                    toggleActions: "play none none none"
                },
                x: isEven ? 60 : -60, // Genap meluncur dari kanan, Ganjil dari kiri
                opacity: 0,
                duration: 1,
                ease: "power3.out",
                clearProps: "all"
            });

            // Animasi Teks meluncur dari arah berlawanan
            gsap.from(textCol, {
                scrollTrigger: {
                    trigger: row,
                    start: "top 80%",
                    toggleActions: "play none none none"
                },
                x: isEven ? -60 : 60,
                opacity: 0,
                duration: 1,
                delay: 0.2, // Teks muncul sedikit setelah gambar
                ease: "power3.out",
                clearProps: "all"
            });
        });

    }
});

document.addEventListener("DOMContentLoaded", function () {
    if (typeof gsap !== "undefined") {
        // Animasi kemunculan kartu kegiatan secara 3D Scale/Fade
        gsap.from(".activity-card", {
            scrollTrigger: {
                trigger: "#activity-grid",
                start: "top 80%",
                toggleActions: "play none none none"
            },
            scale: 0.9,
            y: 40,
            opacity: 0,
            duration: 0.8,
            stagger: 0.2,
            ease: "power2.out",
            clearProps: "all"
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    if (typeof gsap !== "undefined") {
        gsap.from(".dashboard-fade", {
            opacity: 0,
            y: -20,
            duration: 0.8,
            stagger: 0.15,
            ease: "power2.out"
        });

        gsap.from(".dashboard-slide-up", {
            opacity: 0,
            y: 40,
            duration: 1,
            delay: 0.3,
            ease: "power3.out"
        });
    }
});

function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('preview-placeholder');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            preview.classList.add('block');
            placeholder.classList.add('hidden');
            placeholder.classList.remove('flex');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Animasi GSAP
document.addEventListener("DOMContentLoaded", function () {
    if (typeof gsap !== "undefined") {
        gsap.from(".form-fade-in", {
            opacity: 0,
            y: -10,
            duration: 0.6,
            ease: "power2.out"
        });

        gsap.from(".form-slide-up", {
            opacity: 0,
            y: 30,
            duration: 0.8,
            delay: 0.2,
            ease: "power3.out"
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    if (typeof gsap !== "undefined") {
        gsap.from(".blog-card", {
            scrollTrigger: {
                trigger: "#blog-grid",
                start: "top 80%",
                toggleActions: "play none none none"
            },
            y: 60,
            opacity: 0,
            rotationX: -15, // Memberikan sedikit efek lipatan 3D saat kartu muncul
            transformPerspective: 1000,
            duration: 1,
            stagger: 0.2,
            ease: "power3.out",
            clearProps: "all"
        });
    }
});
document.addEventListener("DOMContentLoaded", function () {
    if (typeof gsap !== "undefined") {

        // Animasi Tombol Kembali
        gsap.to(".detail-fade-in", {
            opacity: 1,
            duration: 0.8,
            ease: "power2.out"
        });

        // Animasi Hero Image (Muncul & Sedikit Zoom)
        gsap.fromTo(".facility-hero",
            { opacity: 0, y: 40, scale: 0.98 },
            { opacity: 1, y: 0, scale: 1, duration: 1.2, ease: "power3.out", delay: 0.1 }
        );

        // Animasi Teks Judul di Dalam Hero (Meluncur dari bawah)
        gsap.from(".facility-title-slide > *", {
            y: 30,
            opacity: 0,
            duration: 1,
            stagger: 0.2,
            ease: "power3.out",
            delay: 0.6
        });

        // Animasi Konten Utama (Muncul dari bawah)
        gsap.fromTo(".facility-content",
            { opacity: 0, y: 50 },
            { opacity: 1, y: 0, duration: 1, ease: "power3.out", delay: 0.8 }
        );
    }
});