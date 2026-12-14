
/* ==============================
   NAVBAR
============================== */

document.addEventListener('DOMContentLoaded', function () {

    const navbar = document.getElementById('mainNavbar');
    const indicator = document.querySelector('.nav-indicator');
    const links = document.querySelectorAll('.nav-link');

    if (!navbar || !indicator || !links.length) return;

    function moveIndicator(link) {
        indicator.style.width = link.offsetWidth + 'px';
        indicator.style.transform = `translateX(${link.offsetLeft}px)`;
    }

    links.forEach(link => {

        link.addEventListener('click', function () {

            links.forEach(item => item.classList.remove('active'));
            link.classList.add('active');

            moveIndicator(link);

        });

    });

    const activeLink = document.querySelector('.nav-link.active');

    if (activeLink) moveIndicator(activeLink);

    window.addEventListener('resize', function () {
        const active = document.querySelector('.nav-link.active');
        if (active) moveIndicator(active);
    });

});

/* ==============================
   PROJECT DETAIL MODAL
============================== */

window.openProject = function () {

    const modal = document.getElementById('projectModal');

    if (!modal) return;

    modal.classList.add('show');
    document.body.style.overflow = 'hidden';

};


window.closeProject = function () {

    const modal = document.getElementById('projectModal');

    if (!modal) return;

    modal.classList.remove('show');
    document.body.style.overflow = '';

};


// Tutup modal dengan klik area luar
document.addEventListener('click', function (event) {

    if (event.target.id === 'projectModal') {
        window.closeProject();
    }

});


// Tutup modal dengan tombol Escape
document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {
        window.closeProject();
    }

});


/* ==============================
   DOCUMENTATION CAROUSEL
============================== */

const documentationPhotos = [
    {
        image: 'images/documentation-1.jpeg',
        caption: 'Kunjungan Awal Pembina PKL'
    },
    {
        image: 'images/documentation-2.jpeg',
        caption: 'Kebersamaan Bersama Tim JMP'
    },
    {
        image: 'images/documentation-3.jpeg',
        caption: 'Evaluasi Pelaksanaan PKL'
    },
];

let currentPhoto = 0;

function showDocumentationPhoto(index) {

    const image = document.getElementById('documentationImage');
    const caption = document.getElementById('documentationCaption');
    const counter = document.getElementById('photoCounter');

    if (!image || !caption || !counter) return;

    currentPhoto = (index + documentationPhotos.length) % documentationPhotos.length;

    image.src = '/' + documentationPhotos[currentPhoto].image;
    caption.textContent = documentationPhotos[currentPhoto].caption;

    counter.textContent =
        `${String(currentPhoto + 1).padStart(2, '0')} / ${String(documentationPhotos.length).padStart(2, '0')}`;
}

document.getElementById('prevPhoto')?.addEventListener('click', function () {
    showDocumentationPhoto(currentPhoto - 1);
});

document.getElementById('nextPhoto')?.addEventListener('click', function () {
    showDocumentationPhoto(currentPhoto + 1);
});

showDocumentationPhoto(0);


/* ==============================
   PROJECT PHOTO CAROUSEL
============================== */

document.querySelectorAll('.project-carousel').forEach(carousel => {

    const images = JSON.parse(carousel.dataset.images);

    const image = carousel.querySelector('img');
    const counter = carousel.querySelector('.project-carousel-counter');
    const prev = carousel.querySelector('.prev');
    const next = carousel.querySelector('.next');

    if (!images.length || !image || !counter || !prev || !next) return;

    let currentIndex = 0;

    function showPhoto(index) {

        currentIndex = (index + images.length) % images.length;

        image.src = images[currentIndex];

        counter.textContent =
            `${String(currentIndex + 1).padStart(2, '0')} / ${String(images.length).padStart(2, '0')}`;
    }

    prev.addEventListener('click', function () {
        showPhoto(currentIndex - 1);
    });

    next.addEventListener('click', function () {
        showPhoto(currentIndex + 1);
    });

    showPhoto(0);

});


/* ==============================
   PROCESS PHOTO CAROUSEL
============================== */

document.querySelectorAll('.modal-process-carousel').forEach(carousel => {

    const images = JSON.parse(carousel.dataset.images);

    const leftImage = carousel.querySelector('.left-photo');
    const mainImage = carousel.querySelector('.main-photo');
    const rightImage = carousel.querySelector('.right-photo');

    const prevButton = carousel.querySelector('.process-prev');
    const nextButton = carousel.querySelector('.process-next');

    const counter = carousel.querySelector('.process-counter');
    const dotsContainer = carousel.querySelector('.process-dots');

    if (
        !images.length ||
        !leftImage ||
        !mainImage ||
        !rightImage ||
        !prevButton ||
        !nextButton ||
        !counter ||
        !dotsContainer
    ) return;

    let currentIndex = 0;

    // Membuat indikator titik
    images.forEach((image, index) => {

        const dot = document.createElement('button');

        dot.type = 'button';
        dot.classList.add('process-dot');
        dot.setAttribute('aria-label', `Lihat foto ${index + 1}`);

        dot.addEventListener('click', function () {
            showProcessPhoto(index);
        });

        dotsContainer.appendChild(dot);

    });

    const dots = dotsContainer.querySelectorAll('.process-dot');

    // Menampilkan foto
    function showProcessPhoto(index) {

        currentIndex = (index + images.length) % images.length;

        const previousIndex = (currentIndex - 1 + images.length) % images.length;
        const nextIndex = (currentIndex + 1) % images.length;

        leftImage.src = images[previousIndex];
        mainImage.src = images[currentIndex];
        rightImage.src = images[nextIndex];

        counter.textContent =
            `${String(currentIndex + 1).padStart(2, '0')} / ${String(images.length).padStart(2, '0')}`;

        dots.forEach((dot, dotIndex) => {
            dot.classList.toggle('active', dotIndex === currentIndex);
        });

        leftImage.style.visibility = images.length > 1 ? 'visible' : 'hidden';
        rightImage.style.visibility = images.length > 1 ? 'visible' : 'hidden';

    }

    // Tombol navigasi
    prevButton.addEventListener('click', function () {
        showProcessPhoto(currentIndex - 1);
    });

    nextButton.addEventListener('click', function () {
        showProcessPhoto(currentIndex + 1);
    });

    // Foto pertama
    showProcessPhoto(0);

});
