// Drag the masthead, or click its handle or use the arrow keys on it, to set the
// height of the name in px. CSS turns that height into the font's height axis.
export default function stretch(head) {
	const grip = head.querySelector('.grip'), name = head.querySelector('h1');
	const gap = () => Math.min(40, Math.max(24, innerWidth * .03));
	const min = () => parseFloat(getComputedStyle(name).fontSize) * .75;
	const max = () => Math.max(min() * 1.5, innerHeight - 190);
	const now = () => name.offsetHeight - gap();
	const percent = () => Math.min(100, Math.max(0, Math.round((now() - min()) / (max() - min()) * 100)));
	const say = () => {
		grip.setAttribute('aria-valuenow', percent());
		grip.setAttribute('aria-valuetext', percent() + '%');
	};
	const set = px => { head.style.setProperty('--rise', Math.min(max(), Math.max(min(), px)) + 'px'); say(); };
	const reset = () => { head.style.removeProperty('--rise'); say(); };
	let from, moved;

	head.classList.add('live');
	grip.hidden = false;
	say();

	// Touch drags start on the handle only, so swiping the name still scrolls.
	head.addEventListener('pointerdown', e => {
		if (e.button || (e.pointerType === 'touch' && !grip.contains(e.target))) return;
		from = [e.clientY, now()];
		moved = !grip.contains(e.target);
		head.setPointerCapture(e.pointerId);
	});
	head.addEventListener('pointermove', e => {
		if (!from || (!moved && Math.abs(e.clientY - from[0]) < 4)) return;
		moved = true;
		set(from[1] + e.clientY - from[0]);
	});
	// A plain click on the handle steps the height, for anyone who can't drag.
	head.addEventListener('pointerup', () => {
		if (from && !moved) set(percent() > 99 ? min() : now() + (max() - min()) / 4);
		from = null;
	});
	head.addEventListener('pointercancel', () => { from = null; });
	head.addEventListener('dblclick', reset);
	addEventListener('resize', () => head.style.getPropertyValue('--rise') ? set(now()) : say());
	// Up and right increase, as in any slider. VoiceOver's swipe sends these keys too.
	grip.addEventListener('keydown', e => {
		const to = {
			ArrowUp: now() + 24, ArrowRight: now() + 24, PageUp: now() + 96, End: max(),
			ArrowDown: now() - 24, ArrowLeft: now() - 24, PageDown: now() - 96, Home: min(),
		}[e.key];
		if (to === undefined) return;
		e.preventDefault();
		set(to);
	});
}
