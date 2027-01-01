// Drag the masthead, or click its handle or use the arrow keys on it, to set the
// height of the name in px, and keep the font's height axis matched to it.
export default function stretch(head) {
	const grip = head.querySelector('.grip'), name = head.querySelector('h1');
	const gap = () => Math.min(40, Math.max(24, innerWidth * .03));
	const now = () => name.getBoundingClientRect().height - gap();
	const size = () => parseFloat(getComputedStyle(name).fontSize);
	// Shortest and tallest. The font's height axis ends at 7.75 times the font size,
	// and 132 is the resting height on phones, as in _masthead.scss.
	const limits = () => {
		const em = size();
		return [em * .75, Math.min(em * 7.75, Math.max(em * 1.125, 132, innerHeight - 190)), em];
	};
	// The axis counts font units above normal capitals: 2000 to the em, capitals 1500.
	const show = (px, [min, max, em]) => {
		head.style.setProperty('--hght', Math.max(0, px / em * 2000 - 1500).toFixed(1));
		const percent = Math.min(100, Math.max(0, Math.round((px - min) / (max - min) * 100)));
		grip.setAttribute('aria-valuenow', percent);
		grip.setAttribute('aria-valuetext', percent + '%');
	};
	const set = (px, range = limits()) => {
		px = Math.min(range[1], Math.max(range[0], px));
		head.style.setProperty('--rise', px + 'px');
		show(px, range);
	};
	const reset = () => { head.style.removeProperty('--rise'); show(now(), limits()); };
	const fit = () => head.style.getPropertyValue('--rise') ? set(now()) : show(now(), limits());
	let drag, frame, width = innerWidth;

	head.classList.add('live');
	grip.hidden = false;
	fit();

	// Everything is measured once, when the drag starts. After that the height depends
	// only on how far that one finger has moved, so nothing on the page can feed back.
	const draw = () => {
		frame = 0;
		if (drag && drag.moved) set(Math.round(drag.height + drag.to - drag.from), drag.range);
	};
	// Touch drags start on the handle only, so swiping the name still scrolls.
	head.addEventListener('pointerdown', e => {
		const held = grip.contains(e.target);
		if (drag || e.button || (e.pointerType === 'touch' && !held)) return;
		drag = { id: e.pointerId, from: e.clientY, to: e.clientY, height: now(), range: limits(), moved: !held };
		head.setPointerCapture(e.pointerId);
	});
	head.addEventListener('pointermove', e => {
		if (!drag || e.pointerId !== drag.id) return;
		drag.to = e.clientY;
		drag.moved ||= Math.abs(drag.to - drag.from) > 3;
		frame ||= requestAnimationFrame(draw);
	});
	for (const end of ['pointerup', 'pointercancel', 'lostpointercapture']) head.addEventListener(end, e => {
		if (!drag || e.pointerId !== drag.id) return;
		cancelAnimationFrame(frame);
		draw();
		const { moved, height, range: [min, max] } = drag;
		drag = null;
		// A plain click on the handle steps the height, for anyone who can't drag.
		if (!moved && end === 'pointerup') set(height > max - 2 ? min : height + (max - min) / 4);
	});
	// Keeps iOS from bouncing the page during a drag. touch-action alone can miss it.
	grip.addEventListener('touchmove', e => { if (e.cancelable) e.preventDefault(); }, { passive: false });
	// Keeps Safari from selecting the text below during a mouse drag.
	head.addEventListener('mousedown', e => e.preventDefault());
	head.addEventListener('dblclick', reset);
	// Phones change the window's height as the address bar slides, so only a new
	// width, such as a rotated phone, refits the name.
	addEventListener('resize', () => {
		if (innerWidth === width) return;
		width = innerWidth;
		drag = null;
		fit();
	});
	// Up and right increase, as in any slider. VoiceOver's swipe sends these keys too.
	grip.addEventListener('keydown', e => {
		const [min, max] = limits();
		const to = {
			ArrowUp: now() + 24, ArrowRight: now() + 24, PageUp: now() + 96, End: max,
			ArrowDown: now() - 24, ArrowLeft: now() - 24, PageDown: now() - 96, Home: min,
		}[e.key];
		if (to === undefined) return;
		e.preventDefault();
		set(to);
	});
}
