let currentIndex = 0;

function selectSlide(index) {
    const thumbs = document.querySelectorAll('.thumb-item');
    const mainImage = document.getElementById('mainSinkImage');

    if (!thumbs.length || !mainImage) return;
    if (index < 0 || index >= thumbs.length) return;

    currentIndex = index;

    mainImage.style.opacity = '0.3';
    setTimeout(() => {
        mainImage.src = thumbs[currentIndex].getAttribute('data-full');
        mainImage.alt = thumbs[currentIndex].alt;
        mainImage.style.opacity = '1';
    }, 150);

    thumbs.forEach((thumb, i) => {
        thumb.classList.toggle('active', i === currentIndex);
    });
}

function changeSlide(direction) {
    const thumbs = document.querySelectorAll('.thumb-item');
    if (!thumbs.length) return;

    let newIndex = currentIndex + direction;
    if (newIndex >= thumbs.length) newIndex = 0;
    if (newIndex < 0) newIndex = thumbs.length - 1;
    selectSlide(newIndex);
}
