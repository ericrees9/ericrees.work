// Drag the masthead, or use the arrow keys on its handle, to set the height of
// the name in px. CSS turns that height into the font's height axis.
export default function stretch(head) {
	const grip = head.querySelector('.grip'), name = head.querySelector('h1');
	const gap = () => Math.min(40, Math.max(24, innerWidth * .03));
	const min = () => parseFloat(getComputedStyle(name).fontSize) * .75;
	const max = () => Math.max(min() * 1.5, innerHeight - 190);
	const now = () => name.offsetHeight - gap();
	const say = () => grip.setAttribute('aria-valuenow', Math.round((now() - min()) / (max() - min()) * 100));
	const set = px => { head.style.setProperty('--rise', Math.min(max(), Math.max(min(), px)) + 'px'); say(); };
	const reset = () => { head.style.removeProperty('--rise'); say(); };
	let from;

	head.classList.add('live');
	grip.hidden = false;
	say();

	// Touch drags start on the handle only, so swiping the name still scrolls.
	head.addEventListener('pointerdown', e => {
		if (e.button || (e.pointerType === 'touch' && !grip.contains(e.target))) return;
		from = [e.clientY, now()];
		head.setPointerCapture(e.pointerId);
	});
	head.addEventListener('pointermove', e => from && set(from[1] + e.clientY - from[0]));
	for (const end of ['pointerup', 'pointercancel']) head.addEventListener(end, () => { from = null; });
	head.addEventListener('dblclick', reset);
	addEventListener('resize', () => head.style.getPropertyValue('--rise') ? set(now()) : say());
	grip.addEventListener('keydown', e => {
		const to = { ArrowDown: now() + 24, ArrowUp: now() - 24, Home: min(), End: max() }[e.key];
		if (to === undefined) return;
		e.preventDefault();
		set(to);
	});
}
