document.addEventListener("DOMContentLoaded", function () {
  const track = document.querySelector(".stackTrack");
  const slides = document.querySelectorAll(".stackItem");
  const prevBtn = document.querySelector(".stackBtn.left");
  const nextBtn = document.querySelector(".stackBtn.right");
  const dots = document.querySelectorAll(".stackDots .dot");

  let currentIndex = 0;

  function updateSlider() {
    track.style.transform = `translateX(-${currentIndex * 100}%)`;

    dots.forEach((dot, index) => {
      dot.classList.toggle("active", index === currentIndex);
    });
  }

  nextBtn.addEventListener("click", () => {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlider();
  });

  prevBtn.addEventListener("click", () => {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    updateSlider();
  });

  dots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
      currentIndex = index;
      updateSlider();
    });
  });

  setInterval(() => {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlider();
  }, 4000);
});

