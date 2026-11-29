import './menu.js';

class MapViewport {
	constructor(element) {
		this.element = element;
		this.image = element.querySelector('.map__image');
		this.x = 0;
		this.y = 0;
		this.dragging = false;
		this.pointerId = null;
		this.lastPoint = null;

		this.init();
	}

	getBounds() {
		const frameWidth = this.element.clientWidth;
		const frameHeight = this.element.clientHeight;
		const imageWidth = this.image.offsetWidth;
		const imageHeight = this.image.offsetHeight;

		return {
			x: Math.max(0, (imageWidth - frameWidth) / 2),
			y: Math.max(0, (imageHeight - frameHeight) / 2),
		};
	}

	render() {
		this.image.style.transform = `translate(-50%, -50%) translate(${this.x}px, ${this.y}px)`;
	}

	clamp() {
		const bounds = this.getBounds();
		this.x = Math.min(bounds.x, Math.max(-bounds.x, this.x));
		this.y = Math.min(bounds.y, Math.max(-bounds.y, this.y));
	}

	setPosition(x, y) {
		this.x = x;
		this.y = y;
		this.clamp();
		this.render();
	}

	init() {
		this.element.addEventListener('pointerdown', (event) => {
			if (this.dragging) return;
			if (event.pointerType === 'mouse' && event.button !== 0) return;

			event.preventDefault();
			this.dragging = true;
			this.pointerId = event.pointerId;
			this.lastPoint = { x: event.clientX, y: event.clientY };
			this.element.classList.add('is-dragging');
			this.element.setPointerCapture(event.pointerId);
		});

		this.element.addEventListener('pointermove', (event) => {
			if (!this.dragging || event.pointerId !== this.pointerId) return;

			const deltaX = event.clientX - this.lastPoint.x;
			const deltaY = event.clientY - this.lastPoint.y;
			this.lastPoint = { x: event.clientX, y: event.clientY };
			this.setPosition(this.x + deltaX, this.y + deltaY);
		});

		const stopDragging = (event) => {
			if (this.pointerId !== null && event.pointerId !== this.pointerId) return;

			if (this.pointerId !== null && this.element.hasPointerCapture(this.pointerId)) {
				this.element.releasePointerCapture(this.pointerId);
			}

			this.dragging = false;
			this.pointerId = null;
			this.lastPoint = null;
			this.element.classList.remove('is-dragging');
		};

		this.element.addEventListener('pointerup', stopDragging);
		this.element.addEventListener('pointercancel', stopDragging);
		this.element.addEventListener('lostpointercapture', stopDragging);

		this.element.addEventListener('keydown', (event) => {
			const step = 24;
			const movement = {
				ArrowLeft: [-step, 0],
				ArrowRight: [step, 0],
				ArrowUp: [0, -step],
				ArrowDown: [0, step],
			};

			if (!movement[event.key]) return;
			event.preventDefault();
			const [deltaX, deltaY] = movement[event.key];
			this.setPosition(this.x + deltaX, this.y + deltaY);
		});

		window.addEventListener('resize', () => {
			this.clamp();
			this.render();
		});
	}
}

class General {
	constructor() {
		this.testVariable = 'script working';
		this.init();
	}

	init() {
		// for tests purposes only
		console.log(this.testVariable);
		document.querySelectorAll('.map').forEach((element) => new MapViewport(element));
	}
}

document.addEventListener('DOMContentLoaded', () => {
	new General();
});
