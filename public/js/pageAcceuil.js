document.addEventListener("DOMContentLoaded", function () {
	console.log("JS chargé")
	const cards = document.querySelectorAll(".carousel-card");
	const track = document.querySelector(".carousel-track");
	const prevButton = document.querySelector(".carousel-button.prev");
	const nextButton = document.querySelector(".carousel-button.next");
	const indicators = document.querySelectorAll(".indicator");

	let currentIndex = 0;
	const totalCards = cards.length;

	function updateClasses() {
		cards.forEach((card, index) => {
			card.classList.remove("is-active", "is-prev", "is-next", "is-far-next");

			if (index === currentIndex) {
				card.classList.add("is-active");
			} else if (index === currentIndex - 1) {
				card.classList.add("is-prev");
			} else if (index === currentIndex + 1) {
				card.classList.add("is-next");
			} else if (index === currentIndex + 2) {
				card.classList.add("is-far-next");
			}
		});

		// ⏩ Translate carousel
		const cardWidth = cards[0].offsetWidth + 50;
		track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;

		indicators.forEach((dot, index) => {
			dot.classList.toggle("active", index === currentIndex);
		});
	}

	nextButton.addEventListener("click", () => {
		if (currentIndex < totalCards - 1) {
			currentIndex++;
			updateClasses();
		}
	});

	prevButton.addEventListener("click", () => {
		if (currentIndex > 0) {
			currentIndex--;
			updateClasses();
		}
	});

	indicators.forEach((dot, index) => {
		dot.addEventListener("click", () => {
			currentIndex = index;
			updateClasses();
		});
	});

	updateClasses();
});
